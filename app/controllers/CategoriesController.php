<?php
require_once 'models/Log.php';
require_once 'models/Category.php';

class CategoriesController {
    private $categoryModel;
    private $logModel;
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->logModel = new Log($pdo);
        $this->categoryModel = new Category($pdo);
    }

    public function index() {
        $categories = $this->categoryModel->getAll();
        $pageTitle = "Kategoriler";
        
        require 'views/layouts/header.php';
        require 'views/layouts/sidebar.php';
        require 'views/categories/index.php';
        require 'views/layouts/footer.php';
    }

    public function create() {
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest' && $_SERVER['REQUEST_METHOD'] === 'GET') {
            $category = null;
            require 'views/categories/form.php';
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CsrfHelper::validate($_POST['csrf_token'] ?? '')) {
                die("Geçersiz veya süresi dolmuş form isteği (CSRF). Lütfen sayfayı yenileyip tekrar deneyin.");
            }
            $_POST = InputHelper::sanitizePost($_POST);
            $name = trim($_POST['name'] ?? '');
            if (!empty($name)) {
                $this->categoryModel->create($name);
                $newId = $this->pdo->lastInsertId();
                $message = "Kategori başarıyla eklendi.";
                if (isset($this->logModel)) {
                    $logDetail = sprintf("'%s' adlı kategori başarıyla eklendi. [İşlemi Yapan: %s]", $name, $_SESSION['user_name'] ?? 'Sistem');
                    $this->logModel->add($_SESSION['user_id'] ?? 0, 'Kategori İşlemi', $logDetail);
                }

                if (IS_AJAX) {
                    $category = $this->categoryModel->getById($newId);
                    $html_row = $this->renderCategoryRow($category);
                    jsonResponse('success', $message, null, [
                        'html_row' => $html_row,
                        'is_new' => true
                    ]);
                }

                $_SESSION['success'] = $message;
                header("Location: " . BASE_URL . "categories");
                exit;
            } else {
                $error = "Kategori adı boş olamaz.";
                if (IS_AJAX) {
                    jsonResponse('error', $error);
                }
                $_SESSION['error'] = $error;
            }
        }
        
        $pageTitle = "Yeni Kategori Ekle";
        $category = null;
        require 'views/layouts/header.php';
        require 'views/layouts/sidebar.php';
        require 'views/categories/form.php';
        require 'views/layouts/footer.php';
    }

    public function edit() {
        $encrypted_id = $_GET['id'] ?? '';
        $id = EncryptionHelper::decryptId($encrypted_id);
        if (!$id) { $_SESSION['error'] = "Geçersiz veya bozuk kimlik bilgisi."; header("Location: " . BASE_URL); exit; }
        $category = $this->categoryModel->getById($id);
        
        if (!$category) {
            $_SESSION['error'] = "Kategori bulunamadı.";
            header("Location: " . BASE_URL . "categories");
            exit;
        }

        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest' && $_SERVER['REQUEST_METHOD'] === 'GET') {
            require 'views/categories/form.php';
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CsrfHelper::validate($_POST['csrf_token'] ?? '')) {
                die("Geçersiz veya süresi dolmuş form isteği (CSRF). Lütfen sayfayı yenileyip tekrar deneyin.");
            }
            $_POST = InputHelper::sanitizePost($_POST);

            $name = trim($_POST['name'] ?? '');
            if (!empty($name)) {
                $this->categoryModel->update($id, $name);
                $message = "Kategori başarıyla güncellendi.";
                if (isset($this->logModel)) {
                    $old_info = sprintf("Eski Ad: %s", $category['name']);
                    $new_info = sprintf("Yeni Ad: %s", $name);
                    $logDetail = sprintf("Kategori güncellendi. %s -> %s [İşlemi Yapan: %s]", $old_info, $new_info, $_SESSION['user_name'] ?? 'Sistem');
                    $this->logModel->add($_SESSION['user_id'] ?? 0, 'Kategori Güncelleme', $logDetail);
                }

                if (IS_AJAX) {
                    $category = $this->categoryModel->getById($id);
                    $html_row = $this->renderCategoryRow($category);
                    jsonResponse('success', $message, null, [
                        'html_row' => $html_row,
                        'row_id' => 'category-row-' . $id
                    ]);
                }

                $_SESSION['success'] = $message;
                header("Location: " . BASE_URL . "categories");
                exit;
            } else {
                $error = "Kategori adı boş olamaz.";
                if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
                    echo json_encode(['status' => 'error', 'message' => $error]);
                    exit;
                }
                $_SESSION['error'] = $error;
            }
        }

        $pageTitle = "Kategori Düzenle";
        require 'views/layouts/header.php';
        require 'views/layouts/sidebar.php';
        require 'views/categories/form.php';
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
            header("Location: " . BASE_URL . "categories");
            exit;
        }
        $encrypted_id = $_GET['id'] ?? '';
        $id = EncryptionHelper::decryptId($encrypted_id);
        if (!$id) { $_SESSION['error'] = "Geçersiz veya bozuk kimlik bilgisi."; header("Location: " . BASE_URL); exit; }
        
        $category = $this->categoryModel->getById($id);
        
        if ($this->categoryModel->delete($id)) {
            $message = "Kategori başarıyla silindi.";
            if ($category && isset($this->logModel)) {
                $logDetail = sprintf("'%s' adlı kategori silindi. [İşlemi Yapan: %s]", $category['name'], $_SESSION['user_name'] ?? 'Sistem');
                $this->logModel->add($_SESSION['user_id'] ?? 0, 'Kategori İşlemi', $logDetail);
            }

            if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
                echo json_encode(['status' => 'success', 'message' => $message]);
                exit;
            }
            $_SESSION['success'] = $message;
        } else {
            $error = "Kategori silinemedi. Bu kategoriye ait kayıtlı kitaplar bulunmaktadır.";
            if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
                echo json_encode(['status' => 'error', 'message' => $error]);
                exit;
            }
            $_SESSION['error'] = $error;
        }
        header("Location: " . BASE_URL . "categories");
        exit;
    }

    private function renderCategoryRow($cat)
    {
        $id = EncryptionHelper::encryptId($cat['id']);
        $editUrl = BASE_URL . "categories/edit/" . $id;
        $deleteUrl = BASE_URL . "categories/delete/" . $id;
        
        $html = '<tr id="category-row-' . $cat['id'] . '">';
        $html .= '<td class="ps-4"><span class="fw-bold text-dark fs-6">' . InputHelper::sanitizeChar($cat['name']) . '</span></td>';
        $html .= '<td class="text-end pe-4"><div class="d-flex justify-content-end gap-1">';
        $html .= '<a href="' . $editUrl . '" class="btn btn-sm btn-light border-0 text-primary hover-bg-primary-subtle rounded-pill px-3 ajax-modal" data-modal-title="Kategori Düzenle" data-bs-toggle="tooltip" title="Düzenle"><i class="bi bi-pencil-square fs-6"></i></a>';
        if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin') {
            $html .= '<a href="' . $deleteUrl . '" class="btn btn-sm btn-light border-0 text-danger hover-bg-danger-subtle rounded-pill px-3 ajax-delete" data-bs-toggle="tooltip" title="Sil"><i class="bi bi-trash fs-6"></i></a>';
        }
        $html .= '</div></td></tr>';
        
        return $html;
    }
}
?>