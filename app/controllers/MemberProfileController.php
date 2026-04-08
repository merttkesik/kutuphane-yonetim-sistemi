<?php
require_once 'models/Log.php';
require_once 'models/Member.php';

class MemberProfileController
{
    private $pdo;
    private $memberModel;
    private $logModel;

    public function __construct($pdo)
    {
        $this->logModel = new Log($pdo);
        if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'member') {
            header("Location: " . BASE_URL . "auth/login");
            exit;
        }
        $this->pdo = $pdo;
        $this->memberModel = new Member($pdo);
    }

    public function index()
    {
        $member_id = $_SESSION['user_id'];
        $member = $this->memberModel->getById($member_id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
            $error = "Profil bilgilerinizi düzenleme yetkiniz bulunmamaktadır. Lütfen kütüphane görevlisine başvurun.";

            if ($isAjax) {
                echo json_encode(['status' => 'error', 'message' => $error]);
                exit;
            }
            $_SESSION['error'] = $error;
            header("Location: " . BASE_URL . "member_profile");
            exit;
        }

        $pageTitle = "Kişisel Bilgiler & Ayarlar";
        require 'views/layouts/header.php';
        require 'views/layouts/member_sidebar.php';
        require 'views/member_profile/index.php';
        require 'views/layouts/footer.php';
    }

    public function force_password_change()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';

            if (!CsrfHelper::validate($_POST['csrf_token'] ?? '')) {
                $errorMsg = "Geçersiz veya süresi dolmuş form isteği (CSRF). Lütfen sayfayı yenileyip tekrar deneyin.";
                if ($isAjax) {
                    echo json_encode(['status' => 'error', 'message' => $errorMsg]);
                    exit;
                }
                die($errorMsg);
            }
            $_POST = InputHelper::sanitizePost($_POST, ['password', 'password_confirm']);
            $password = $_POST['password'] ?? '';
            $password_confirm = $_POST['password_confirm'] ?? '';

            if (empty($password) || empty($password_confirm)) {
                $error = "Lütfen tüm alanları doldurun.";
            }
            else if ($password !== $password_confirm) {
                $error = "Şifreler eşleşmiyor.";
            }
            else if (strlen($password) < 6) {
                $error = "Şifre en az 6 karakter olmalıdır.";
            }
            else {
                $this->memberModel->updatePasswordAndFirstLogin($_SESSION['user_id'], $password);
                $msg = "Şifreniz başarıyla oluşturuldu. Şimdi paneli kullanabilirsiniz.";

                if ($isAjax) {
                    echo json_encode(['status' => 'success', 'message' => $msg, 'redirect' => BASE_URL . "member_dashboard"]);
                    exit;
                }

                $_SESSION['success'] = $msg;
                header("Location: " . BASE_URL . "member_dashboard");
                exit;
            }

            if ($isAjax && isset($error)) {
                echo json_encode(['status' => 'error', 'message' => $error]);
                exit;
            }
            else if (isset($error)) {
                $_SESSION['error'] = $error;
            }
        }

        $pageTitle = "Güvenlik Adımı - Şifre Belirleyin";
        $actionUrl = BASE_URL . "member_profile/force_password_change";
        require 'views/auth/force_password_change.php';
    }
}
?>