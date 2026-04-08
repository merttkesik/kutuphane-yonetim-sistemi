<?php
require_once 'models/Log.php';
require_once 'models/Author.php';

class AuthorsController {
    private $authorModel;
    private $logModel;
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->logModel = new Log($pdo);
        $this->authorModel = new Author($pdo);
    }

    public function index() {
        $authors = $this->authorModel->getAll();
        $pageTitle = "Yazarlar";
        
        require 'views/layouts/header.php';
        require 'views/layouts/sidebar.php';
        require 'views/authors/index.php';
        require 'views/layouts/footer.php';
    }

    public function create() {
        if (IS_AJAX && $_SERVER['REQUEST_METHOD'] === 'GET') {
            $author = null;
            require 'views/authors/form.php';
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CsrfHelper::validate($_POST['csrf_token'] ?? '')) {
                die("Geçersiz veya süresi dolmuş form isteği (CSRF). Lütfen sayfayı yenileyip tekrar deneyin.");
            }
            $_POST = InputHelper::sanitizePost($_POST);

            $firstName = trim($_POST['first_name'] ?? '');
            $lastName = trim($_POST['last_name'] ?? '');
            $bio = trim($_POST['bio'] ?? '');
            
            if (!empty($firstName)) {
                $this->authorModel->create($firstName, $lastName, $bio);
                $message = "Yazar başarıyla eklendi.";
                if (isset($this->logModel)) {
                    $logDetail = sprintf("'%s %s' adlı yazar sisteme eklendi. [İşlemi Yapan: %s]", $firstName, $lastName, $_SESSION['user_name'] ?? 'Sistem');
                    $this->logModel->add($_SESSION['user_id'] ?? 0, 'Yazar İşlemi', $logDetail);
                }
                
                if (IS_AJAX) {
                    $newId = $this->pdo->lastInsertId();
                    $author = $this->authorModel->getById($newId);
                    $html_row = $this->renderAuthorRow($author);
                    jsonResponse('success', $message, null, [
                        'html_row' => $html_row,
                        'is_new' => true
                    ]);
                }
                
                $_SESSION['success'] = $message;
                header("Location: " . BASE_URL . "authors");
                exit;
            } else {
                $error = "Yazar adı boş olamaz.";
                if (IS_AJAX) { jsonResponse('error', $error); }
                $_SESSION['error'] = $error;
            }
        }
        
        $pageTitle = "Yeni Yazar Ekle";
        $author = null;
        require 'views/layouts/header.php';
        require 'views/layouts/sidebar.php';
        require 'views/authors/form.php';
        require 'views/layouts/footer.php';
    }

    public function edit() {
        $encrypted_id = $_GET['id'] ?? '';
        $id = EncryptionHelper::decryptId($encrypted_id);
        if (!$id) { $_SESSION['error'] = "Geçersiz veya bozuk kimlik bilgisi."; header("Location: " . BASE_URL); exit; }
        $author = $this->authorModel->getById($id);
        
        if (!$author) {
            $_SESSION['error'] = "Yazar bulunamadı.";
            header("Location: " . BASE_URL . "authors");
            exit;
        }

        if (IS_AJAX && $_SERVER['REQUEST_METHOD'] === 'GET') {
            require 'views/authors/form.php';
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CsrfHelper::validate($_POST['csrf_token'] ?? '')) {
                die("Geçersiz veya süresi dolmuş form isteği (CSRF). Lütfen sayfayı yenileyip tekrar deneyin.");
            }
            $_POST = InputHelper::sanitizePost($_POST);

            $firstName = trim($_POST['first_name'] ?? '');
            $lastName = trim($_POST['last_name'] ?? '');
            $bio = trim($_POST['bio'] ?? '');
            
            if (!empty($firstName)) {
                $this->authorModel->update($id, $firstName, $lastName, $bio);
                $message = "Yazar başarıyla güncellendi.";
                if (isset($this->logModel)) {
                    $old_info = sprintf("Eski: Ad: %s %s, Biyo: %s", $author['first_name'] ?? '', $author['last_name'] ?? '', $author['bio']);
                    $new_info = sprintf("Yeni: Ad: %s %s, Biyo: %s", $firstName, $lastName, $bio);
                    $logDetail = sprintf("Yazar güncellendi. %s -> %s [İşlemi Yapan: %s]", $old_info, $new_info, $_SESSION['user_name'] ?? 'Sistem');
                    $this->logModel->add($_SESSION['user_id'] ?? 0, 'Yazar Güncelleme', $logDetail);
                }    
                
                if (IS_AJAX) {
                    $author = $this->authorModel->getById($id);
                    $html_row = $this->renderAuthorRow($author);
                    jsonResponse('success', $message, null, [
                        'html_row' => $html_row,
                        'row_id' => 'author-row-' . $id
                    ]);
                }
                
                $_SESSION['success'] = $message;
                header("Location: " . BASE_URL . "authors");
                exit;
            } else {
                $error = "Yazar adı boş olamaz.";
                if (IS_AJAX) { jsonResponse('error', $error); }
                $_SESSION['error'] = $error;
            }
        }

        $pageTitle = "Yazar Düzenle";
        require 'views/layouts/header.php';
        require 'views/layouts/sidebar.php';
        require 'views/authors/form.php';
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
            if (IS_AJAX) { jsonResponse('error', "Bu işlem için yetkiniz bulunmuyor."); }
            $_SESSION['error'] = "Bu işlem için yetkiniz bulunmuyor.";
            header("Location: " . BASE_URL . "authors");
            exit;
        }
        $encrypted_id = $_GET['id'] ?? '';
        $id = EncryptionHelper::decryptId($encrypted_id);
        if (!$id) { $_SESSION['error'] = "Geçersiz veya bozuk kimlik bilgisi."; header("Location: " . BASE_URL); exit; }
        
        $author = $this->authorModel->getById($id);
        
        if ($this->authorModel->delete($id)) {
            $message = "Yazar başarıyla silindi.";
            if ($author && isset($this->logModel)) {
                $logDetail = sprintf("'%s %s' adlı yazar sistemden silindi. [İşlemi Yapan: %s]", $author['first_name'], $author['last_name'], $_SESSION['user_name'] ?? 'Sistem');
                $this->logModel->add($_SESSION['user_id'] ?? 0, 'Yazar İşlemi', $logDetail);
            }
            if (IS_AJAX) { jsonResponse('success', $message); }
            $_SESSION['success'] = $message;
        } else {
            $error = "Yazar silinemedi. Bu yazara ait kayıtlı kitaplar bulunmaktadır.";
            if (IS_AJAX) { jsonResponse('error', $error); }
            $_SESSION['error'] = $error;
        }
        header("Location: " . BASE_URL . "authors");
        exit;
    }

    private function renderAuthorRow($aut)
    {
        $id = EncryptionHelper::encryptId($aut['id']);
        $editUrl = BASE_URL . "authors/edit/" . $id;
        $deleteUrl = BASE_URL . "authors/delete/" . $id;
        
        $html = '<tr id="author-row-' . $aut['id'] . '">';
        $html .= '<td class="ps-4"><span class="fw-bold text-dark fs-6">' . InputHelper::sanitizeChar($aut['first_name']) . '</span></td>';
        $html .= '<td><span class="fw-bold text-dark fs-6">' . InputHelper::sanitizeChar($aut['last_name']) . '</span></td>';
        $html .= '<td><span class="text-muted small">' . (empty($aut['bio']) ? '<em class="opacity-50">Belirtilmemiş</em>' : InputHelper::sanitizeChar($aut['bio'])) . '</span></td>';
        $html .= '<td class="text-end pe-4"><div class="d-flex justify-content-end gap-1">';
        $html .= '<a href="' . $editUrl . '" class="btn btn-sm btn-light border-0 text-primary hover-bg-primary-subtle rounded-pill px-3 ajax-modal" data-modal-title="Yazar Düzenle" data-bs-toggle="tooltip" title="Düzenle"><i class="bi bi-pencil-square fs-6"></i></a>';
        if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin') {
            $html .= '<a href="' . $deleteUrl . '" class="btn btn-sm btn-light border-0 text-danger hover-bg-danger-subtle rounded-pill px-3 ajax-delete" data-bs-toggle="tooltip" title="Sil"><i class="bi bi-trash fs-6"></i></a>';
        }
        $html .= '</div></td></tr>';
        
        return $html;
    }
}
?>