<?php
require_once 'models/Log.php';
require_once 'models/Book.php';
require_once 'models/Category.php';
require_once 'models/Author.php';
require_once 'models/Loan.php';

class BooksController
{
    private $bookModel;
    private $categoryModel;
    private $authorModel;
    private $loanModel;
    private $logModel;
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
        $this->logModel = new Log($pdo);
        $this->bookModel = new Book($pdo);
        $this->categoryModel = new Category($pdo);
        $this->authorModel = new Author($pdo);
        $this->loanModel = new Loan($pdo);
    }

    public function index()
    {
        $books = $this->bookModel->getAll();

        foreach ($books as &$b) {
            $b['active_loans'] = $this->loanModel->getActiveLoanCountForBook($b['id']);
        }
        unset($b);

        $filter = $_GET['filter'] ?? '';
        if ($filter === 'out_of_stock') {
            $books = array_filter($books, function ($b) {
                return $b['stock'] == 0;
            });
        }

        $pageTitle = "Kitaplar";

        require 'views/layouts/header.php';
        require 'views/layouts/sidebar.php';
        require 'views/books/index.php';
        require 'views/layouts/footer.php';
    }

    public function create()
    {
        if (IS_AJAX && $_SERVER['REQUEST_METHOD'] === 'GET') {
            $book = null;
            $categories = $this->categoryModel->getAll();
            $authors = $this->authorModel->getAll();
            require 'views/books/form.php';
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CsrfHelper::validate($_POST['csrf_token'] ?? '')) {
                die("Geçersiz veya süresi dolmuş form isteği (CSRF). Lütfen sayfayı yenileyip tekrar deneyin.");
            }
            $_POST = InputHelper::sanitizePost($_POST);

            $title = trim($_POST['title'] ?? '');
            $category_id = EncryptionHelper::decryptId($_POST['category_id'] ?? '');
            $author_id = EncryptionHelper::decryptId($_POST['author_id'] ?? '');
            $isbn = trim($_POST['isbn'] ?? '');
            $publish_year = $_POST['publish_year'] ?? null;
            $stock = $_POST['stock'] ?? 1;

            if (!empty($title) && !empty($category_id) && !empty($author_id) && !empty($isbn) && !empty($publish_year) && $stock !== '') {
                if ($this->bookModel->isbnExists($isbn)) {
                    $error = "Bu ISBN numarasına sahip bir kitap zaten mevcut.";
                    if (IS_AJAX) { jsonResponse('error', $error); }
                    $_SESSION['error'] = $error;
                }
                else {
                    $this->bookModel->create($title, $category_id, $author_id, $isbn, $publish_year, $stock);
                    $newId = $this->pdo->lastInsertId();
                    $message = "Kitap başarıyla eklendi.";
                    if (isset($this->logModel)) {
                        $logDetail = sprintf("'%s' adlı kitap (ISBN: %s) sisteme eklendi. [İşlemi Yapan: %s]", $title, $isbn, $_SESSION['user_name'] ?? 'Sistem');
                        $this->logModel->add($_SESSION['user_id'] ?? 0, 'Kitap İşlemi', $logDetail);
                    }

                    if (IS_AJAX) {
                        $book = $this->bookModel->getById($newId);
                        $book['active_loans'] = $this->loanModel->getActiveLoanCountForBook($newId);
                        $html_row = $this->renderBookRow($book);
                        jsonResponse('success', $message, null, [
                            'html_row' => $html_row,
                            'is_new' => true
                        ]);
                    }

                    $_SESSION['success'] = $message;
                    header("Location: " . BASE_URL . "books");
                    exit;
                }
            }
            else {
                $error = "Tüm alanların doldurulması zorunludur.";
                if (IS_AJAX) { jsonResponse('error', $error); }
                $_SESSION['error'] = $error;
            }
        }

        $categories = $this->categoryModel->getAll();
        $authors = $this->authorModel->getAll();

        $pageTitle = "Yeni Kitap Ekle";
        $book = null;
        require 'views/layouts/header.php';
        require 'views/layouts/sidebar.php';
        require 'views/books/form.php';
        require 'views/layouts/footer.php';
    }

    public function edit()
    {
        $encrypted_id = $_GET['id'] ?? '';
        $id = EncryptionHelper::decryptId($encrypted_id);
        if (!$id) {
            $_SESSION['error'] = "Geçersiz veya bozuk kimlik bilgisi.";
            header("Location: " . BASE_URL);
            exit;
        }
        $book = $this->bookModel->getById($id);

        if (!$book) {
            $_SESSION['error'] = "Kitap bulunamadı.";
            header("Location: " . BASE_URL . "books");
            exit;
        }

        if (IS_AJAX && $_SERVER['REQUEST_METHOD'] === 'GET') {
            $categories = $this->categoryModel->getAll();
            $authors = $this->authorModel->getAll();
            require 'views/books/form.php';
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CsrfHelper::validate($_POST['csrf_token'] ?? '')) {
                die("Geçersiz veya süresi dolmuş form isteği (CSRF). Lütfen sayfayı yenileyip tekrar deneyin.");
            }
            $_POST = InputHelper::sanitizePost($_POST);

            $title = trim($_POST['title'] ?? '');
            $category_id = EncryptionHelper::decryptId($_POST['category_id'] ?? '');
            $author_id = EncryptionHelper::decryptId($_POST['author_id'] ?? '');
            $isbn = trim($_POST['isbn'] ?? '');
            $publish_year = $_POST['publish_year'] ?? null;
            $stock = $_POST['stock'] ?? 1;

            if (!empty($title) && !empty($category_id) && !empty($author_id) && !empty($isbn) && !empty($publish_year) && $stock !== '') {
                if ($this->bookModel->isbnExists($isbn, $id)) {
                    $error = "Bu ISBN numarasına sahip başka bir kitap zaten mevcut.";
                    if (IS_AJAX) { jsonResponse('error', $error); }
                    $_SESSION['error'] = $error;
                }
                else {
                    $this->bookModel->update($id, $title, $category_id, $author_id, $isbn, $publish_year, $stock);
                    $message = "Kitap başarıyla güncellendi.";
                    if (isset($this->logModel)) {
                        $logDetail = sprintf("'%s' adlı kitabın bilgileri güncellendi. [İşlemi Yapan: %s]", $book['title'] ?? 'Kitap', $_SESSION['user_name'] ?? 'Sistem');
                        $this->logModel->add($_SESSION['user_id'] ?? 0, 'Kitap Güncelleme', $logDetail);
                    }

                    if (IS_AJAX) {
                        $book = $this->bookModel->getById($id);
                        $book['active_loans'] = $this->loanModel->getActiveLoanCountForBook($id);
                        $html_row = $this->renderBookRow($book);
                        jsonResponse('success', $message, null, [
                            'html_row' => $html_row,
                            'row_id' => 'book-row-' . $id
                        ]);
                    }

                    $_SESSION['success'] = $message;
                    header("Location: " . BASE_URL . "books");
                    exit;
                }
            }
            else {
                $error = "Tüm alanların doldurulması zorunludur.";
                if (IS_AJAX) { jsonResponse('error', $error); }
                $_SESSION['error'] = $error;
            }
        }

        $categories = $this->categoryModel->getAll();
        $authors = $this->authorModel->getAll();

        $pageTitle = "Kitap Düzenle";
        require 'views/layouts/header.php';
        require 'views/layouts/sidebar.php';
        require 'views/books/form.php';
        require 'views/layouts/footer.php';
    }

    public function delete()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            die("Bu işlem için POST yöntemi gereklidir.");
        }

        if (!CsrfHelper::validate($_POST['csrf_token'] ?? '')) {
            die("Geçersiz CSRF token.");
        }

        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
            $_SESSION['error'] = "Bu işlem için yetkiniz bulunmuyor.";
            header("Location: " . BASE_URL . "books");
            exit;
        }
        $encrypted_id = $_GET['id'] ?? '';
        $id = EncryptionHelper::decryptId($encrypted_id);
        if (!$id) {
            $_SESSION['error'] = "Geçersiz veya bozuk kimlik bilgisi.";
            header("Location: " . BASE_URL);
            exit;
        }

        $book = $this->bookModel->getById($id);

        if ($this->bookModel->delete($id)) {
            $message = "Kitap başarıyla silindi.";
            if ($book && isset($this->logModel)) {
                $logDetail = sprintf("'%s' adlı kitap (ISBN: %s) sistemden silindi. [İşlemi Yapan: %s]", $book['title'], $book['isbn'], $_SESSION['user_name'] ?? 'Sistem');
                $this->logModel->add($_SESSION['user_id'] ?? 0, 'Kitap İşlemi', $logDetail);
            }
            if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
                echo json_encode(['status' => 'success', 'message' => $message]);
                exit;
            }
            $_SESSION['success'] = $message;
        }
        else {
            if (IS_AJAX) { jsonResponse('error', "Kitap silinemedi. Aktif ödünç işlemi olabilir."); }
            $_SESSION['error'] = "Kitap silinemedi. Aktif ödünç işlemi olabilir.";
        }
        header("Location: " . BASE_URL . "books");
        exit;
    }

    public function history()
    {
        $encrypted_id = $_GET['id'] ?? '';
        $id = EncryptionHelper::decryptId($encrypted_id);
        if (!$id) {
            $_SESSION['error'] = "Geçersiz veya bozuk kimlik bilgisi.";
            header("Location: " . BASE_URL . "books");
            exit;
        }

        $book = $this->bookModel->getById($id);
        if (!$book) {
            $_SESSION['error'] = "Kitap bulunamadı.";
            header("Location: " . BASE_URL . "books");
            exit;
        }

        $loans = $this->loanModel->getByBookId($id);

        $pageTitle = "Kitap Geçmişi: " . htmlspecialchars($book['title']);
        require 'views/layouts/header.php';
        require 'views/layouts/sidebar.php';
        require 'views/books/history.php';
        require 'views/layouts/footer.php';
    }

    private function renderBookRow($book)
    {
        $id = EncryptionHelper::encryptId($book['id']);
        $editUrl = BASE_URL . "books/edit/" . $id;
        $deleteUrl = BASE_URL . "books/delete/" . $id;
        $historyUrl = BASE_URL . "books/history/" . $id;
        
        $html = '<tr id="book-row-' . $book['id'] . '">';
        
        $html .= '<td class="ps-4"><div class="d-flex flex-column">';
        $html .= '<span class="fw-bold text-dark fs-6 mb-0">' . InputHelper::sanitizeChar($book['title']) . '</span>';
        if (!empty($book['isbn'])) {
            $html .= '<small class="text-muted font-monospace opacity-75" style="font-size: 0.7rem; letter-spacing: 0.5px;">' . InputHelper::sanitizeChar($book['isbn']) . '</small>';
        }
        $html .= '</div></td>';
        
        $html .= '<td><div class="d-flex flex-column">';
        $html .= '<span class="text-dark small"><i class="bi bi-person me-1 opacity-50"></i>' . InputHelper::sanitizeChar($book['author_name'] ?? 'Bilinmiyor') . '</span>';
        $html .= '<span class="text-muted small mt-1"><i class="bi bi-tag me-1 opacity-50"></i>' . InputHelper::sanitizeChar($book['category_name'] ?? 'Belirtilmemiş') . '</span>';
        $html .= '</div></td>';
        
        $html .= '<td><span class="text-secondary small fw-medium">' . InputHelper::sanitizeChar($book['publish_year']) . '</span></td>';
        
        $html .= '<td>';
        if ($book['stock'] > 0) {
            $html .= '<span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-2 fw-medium"><i class="bi bi-box-seam me-1"></i> ' . $book['stock'] . ' Adet</span>';
        } else {
            if (isset($book['active_loans']) && $book['active_loans'] > 0) {
                $html .= '<span class="badge rounded-pill bg-warning-subtle text-warning border border-warning-subtle px-3 py-2 fw-medium" title="Tamamı okumada"><i class="bi bi-arrow-left-right me-1"></i> ' . $book['active_loans'] . ' Adet Okumada</span>';
            } else {
                $html .= '<span class="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle px-3 py-2 fw-medium"><i class="bi bi-x-circle me-1"></i> Tükendi</span>';
            }
        }
        $html .= '</td>';
        
        $html .= '<td class="text-end pe-4"><div class="d-flex justify-content-end gap-1">';
        $html .= '<a href="' . $historyUrl . '" class="btn btn-sm btn-light border-0 text-info hover-bg-info-subtle rounded-pill px-3" data-bs-toggle="tooltip" title="Geçmişi Gör"><i class="bi bi-clock-history fs-6"></i></a>';
        $html .= '<a href="' . $editUrl . '" class="btn btn-sm btn-light border-0 text-primary hover-bg-primary-subtle rounded-pill px-3 ajax-modal" data-modal-title="Kitap Düzenle" data-bs-toggle="tooltip" title="Düzenle/Stok Ekle"><i class="bi bi-pencil-square fs-6"></i></a>';
        if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin') {
            $html .= '<a href="' . $deleteUrl . '" class="btn btn-sm btn-light border-0 text-danger hover-bg-danger-subtle rounded-pill px-3 ajax-delete" data-bs-toggle="tooltip" title="Sil"><i class="bi bi-trash fs-6"></i></a>';
        }
        $html .= '</div></td></tr>';
        
        return $html;
    }
}
?>