<?php
require_once 'models/Log.php';
require_once 'models/Setting.php';

class SettingsController {
    private $settingModel;
    private $logModel;
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->logModel = new Log($pdo);
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
            $_SESSION['error'] = "Erişim yetkiniz yok.";
            header("Location: " . BASE_URL . "dashboard");
            exit;
        }
        $this->settingModel = new Setting($pdo);
    }

    public function index() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';

            if (!CsrfHelper::validate($_POST['csrf_token'] ?? '')) {
                $errorMsg = "Geçersiz veya süresi dolmuş form isteği (CSRF). Lütfen sayfayı yenileyip tekrar deneyin.";
                if (IS_AJAX) { jsonResponse('error', $errorMsg); }
                die($errorMsg);
            }
            $_POST = InputHelper::sanitizePost($_POST);

            $library_name = trim($_POST['library_name'] ?? '');
            $daily_penalty = trim($_POST['daily_penalty_amount'] ?? '0');
            
            if (!empty($library_name)) {
                $this->settingModel->update('library_name', $library_name);
                $this->settingModel->update('daily_penalty_amount', $daily_penalty);
                $msg = "Sistem ayarları başarıyla güncellendi.";
                
                if (isset($this->logModel)) {
                    $logDetail = sprintf("Genel sistem ayarları güncellendi (Kütüphane Adı: '%s'). [İşlemi Yapan: %s]", $library_name, $_SESSION['user_name'] ?? 'Sistem');
                    $this->logModel->add($_SESSION['user_id'] ?? 0, 'Sistem Ayarı', $logDetail);
                }

                if (IS_AJAX) {
                    jsonResponse('success', $msg, BASE_URL . "settings");
                }
                $_SESSION['success'] = $msg;
            } else {
                $error = "Kütüphane adı boş olamaz.";
                if (IS_AJAX) {
                    jsonResponse('error', $error);
                }
                $_SESSION['error'] = $error;
            }
            header("Location: " . BASE_URL . "settings");
            exit;
        }

        $settings = $this->settingModel->getAll();
        $pageTitle = "Sistem Ayarları";
        require 'views/layouts/header.php';
        require 'views/layouts/sidebar.php';
        require 'views/settings/index.php';
        require 'views/layouts/footer.php';
    }
}
?>