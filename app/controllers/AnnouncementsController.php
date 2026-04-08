<?php
require_once 'models/Log.php';
require_once 'models/Announcement.php';

class AnnouncementsController {
    private $announcementModel;
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->logModel = new Log($pdo);
        $this->announcementModel = new Announcement($pdo);
    }

    public function index() {
        $announcements = $this->announcementModel->getAll();
        $pageTitle = "Duyurular";
        require 'views/layouts/header.php';
        require 'views/layouts/sidebar.php';
        require 'views/announcements/index.php';
        require 'views/layouts/footer.php';
    }

    public function create() {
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
            $_POST = InputHelper::sanitizePost($_POST);

            $title = trim($_POST['title'] ?? '');
            $content = trim($_POST['content'] ?? '');
            
            if (!empty($title) && !empty($content)) {
                $this->announcementModel->create($title, $content, $_SESSION['user_id']);
                $msg = "Duyuru başarıyla yayınlandı.";
                if (isset($this->logModel)) {
                    $logDetail = sprintf("'%s' başlıklı duyuru yayınlandı. [İşlemi Yapan: %s]", $title, $_SESSION['user_name'] ?? 'Sistem');
                    $this->logModel->add($_SESSION['user_id'] ?? 0, 'Duyuru İşlemi', $logDetail);
                }

                if ($isAjax) {
                    jsonResponse('success', $msg, BASE_URL . "announcements");
                    exit;
                }
                $_SESSION['success'] = $msg;
                header("Location: " . BASE_URL . "announcements");
                exit;
            } else {
                $error = "Başlık ve içerik alanları zorunludur.";
                if ($isAjax) {
                    echo json_encode(['status' => 'error', 'message' => $error]);
                    exit;
                }
                $_SESSION['error'] = $error;
            }
        }
        
        $pageTitle = "Yeni Duyuru Ekle";
        $announcement = null;
        require 'views/layouts/header.php';
        require 'views/layouts/sidebar.php';
        require 'views/announcements/form.php';
        require 'views/layouts/footer.php';
    }

    public function edit() {
        $encrypted_id = $_GET['id'] ?? '';
        $id = EncryptionHelper::decryptId($encrypted_id);
        if (!$id) { $_SESSION['error'] = "Geçersiz veya bozuk kimlik bilgisi."; header("Location: " . BASE_URL); exit; }
        $announcement = $this->announcementModel->getById($id);
        
        if (!$announcement) {
            $_SESSION['error'] = "Duyuru bulunamadı.";
            header("Location: " . BASE_URL . "announcements");
            exit;
        }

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
            $_POST = InputHelper::sanitizePost($_POST);

            $title = trim($_POST['title'] ?? '');
            $content = trim($_POST['content'] ?? '');
            
            if (!empty($title) && !empty($content)) {
                $this->announcementModel->update($id, $title, $content);
                $msg = "Duyuru başarıyla güncellendi.";
                if (isset($this->logModel)) {
                    $old_info = sprintf("Eski: Başlık: %s, İçerik: %s", $announcement['title'], $announcement['content']);
                    $new_info = sprintf("Yeni: Başlık: %s, İçerik: %s", $title, $content);
                    $logDetail = sprintf("Duyuru güncellendi. %s -> %s [İşlemi Yapan: %s]", $old_info, $new_info, $_SESSION['user_name'] ?? 'Sistem');
                    $this->logModel->add($_SESSION['user_id'] ?? 0, 'Duyuru Güncelleme', $logDetail);
                }

                if ($isAjax) {
                    $updated = $this->announcementModel->getById($id);
                    $html_row = $this->renderAnnouncementRow($updated);
                    jsonResponse('success', $msg, null, [
                        'html_row' => $html_row,
                        'row_id' => 'announcement-row-' . $id
                    ]);
                    exit;
                }
                $_SESSION['success'] = $msg;
                header("Location: " . BASE_URL . "announcements");
                exit;
            } else {
                $error = "Başlık ve içerik alanları zorunludur.";
                if ($isAjax) {
                    echo json_encode(['status' => 'error', 'message' => $error]);
                    exit;
                }
                $_SESSION['error'] = $error;
            }
        }

        $pageTitle = "Duyuru Düzenle";
        require 'views/layouts/header.php';
        require 'views/layouts/sidebar.php';
        require 'views/announcements/form.php';
        require 'views/layouts/footer.php';
    }

    public function delete() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            die("Bu işlem için POST yöntemi gereklidir.");
        }

        if (!CsrfHelper::validate($_POST['csrf_token'] ?? '')) {
            die("Geçersiz CSRF token.");
        }

        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
            $_SESSION['error'] = "Bu işlem için yetkiniz bulunmuyor.";
            header("Location: " . BASE_URL . "announcements");
            exit;
        }
        $encrypted_id = $_GET['id'] ?? '';
        $id = EncryptionHelper::decryptId($encrypted_id);
        if (!$id) { $_SESSION['error'] = "Geçersiz veya bozuk kimlik bilgisi."; header("Location: " . BASE_URL); exit; }
        
        $announcement = $this->announcementModel->getById($id);
        
        if ($this->announcementModel->delete($id)) {
            $msg = "Duyuru başarıyla silindi.";
            if ($announcement && isset($this->logModel)) {
                $logDetail = sprintf("'%s' başlıklı duyuru silindi. [İşlemi Yapan: %s]", $announcement['title'], $_SESSION['user_name'] ?? 'Sistem');
                $this->logModel->add($_SESSION['user_id'] ?? 0, 'Duyuru İşlemi', $logDetail);
            }
            if (IS_AJAX) {
                jsonResponse('success', $msg);
            }
            $_SESSION['success'] = $msg;
        } else {
            $error = "Duyuru silinemedi.";
            if (IS_AJAX) {
                jsonResponse('error', $error);
            }
            $_SESSION['error'] = $error;
        }
        header("Location: " . BASE_URL . "announcements");
        exit;
    }

    private function renderAnnouncementRow($a)
    {
        $id = EncryptionHelper::encryptId($a['id']);
        $editUrl = BASE_URL . "announcements/edit/" . $id;
        $deleteUrl = BASE_URL . "announcements/delete/" . $id;
        
        $html = '<tr id="announcement-row-' . $a['id'] . '">';
        $html .= '<td class="ps-4"><span class="fw-bold text-dark fs-6">' . InputHelper::sanitizeChar($a['title']) . '</span></td>';
        $html .= '<td><span class="text-muted small text-truncate d-block" style="max-width: 300px;" title="' . InputHelper::sanitizeChar($a['content']) . '">' . InputHelper::sanitizeChar($a['content']) . '</span></td>';
        $html .= '<td><div class="d-flex flex-column">';
        $html .= '<span class="text-dark fw-medium small">' . InputHelper::sanitizeChar($a['user_name']) . '</span>';
        if (!empty($a['user_staff_number'])) {
            $html .= '<small class="text-muted font-monospace opacity-75" style="font-size: 0.7rem; letter-spacing: 0.5px;">' . InputHelper::sanitizeChar($a['user_staff_number']) . '</small>';
        }
        $html .= '</div></td>';
        $html .= '<td><span class="text-secondary small fw-medium">' . date('d.m.Y H:i', strtotime($a['created_at'])) . '</span></td>';
        $html .= '<td class="text-end pe-4"><div class="d-flex justify-content-end gap-1">';
        $html .= '<a href="' . $editUrl . '" class="btn btn-sm btn-light border-0 text-primary hover-bg-primary-subtle rounded-pill px-3" data-bs-toggle="tooltip" title="Düzenle"><i class="bi bi-pencil-square fs-6"></i></a>';
        if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin') {
            $html .= '<a href="' . $deleteUrl . '" class="btn btn-sm btn-light border-0 text-danger hover-bg-danger-subtle rounded-pill px-3 ajax-delete" data-bs-toggle="tooltip" title="Sil"><i class="bi bi-trash fs-6"></i></a>';
        }
        $html .= '</div></td></tr>';
        
        return $html;
    }
}
?>