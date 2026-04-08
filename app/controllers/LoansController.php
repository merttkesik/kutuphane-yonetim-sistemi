<?php
require_once 'models/Log.php';
require_once 'models/Loan.php';
require_once 'models/Book.php';
require_once 'models/Member.php';
require_once 'models/Penalty.php';

class LoansController {
    private $loanModel;
    private $bookModel;
    private $memberModel;
    private $penaltyModel;
    private $logModel;
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->logModel = new Log($pdo);
        $this->loanModel = new Loan($pdo);
        $this->bookModel = new Book($pdo);
        $this->memberModel = new Member($pdo);
        $this->penaltyModel = new Penalty($pdo);
    }

    public function index() {
        $loans = $this->loanModel->getAll();
        
        $activeCount = 0;
        $overdueCount = 0;
        $today = date('Y-m-d');
        foreach ($loans as $l) { 
            if ($l['status'] == 'active') {
                $activeCount++; 
                if ($l['due_date'] < $today) {
                    $overdueCount++;
                }
            }
        }
        $pageTitle = "Ödünç İşlemleri";
        require 'views/layouts/header.php';
        require 'views/layouts/sidebar.php';
        require 'views/loans/index.php';
        require 'views/layouts/footer.php';
    }

    public function create() {
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest' && $_SERVER['REQUEST_METHOD'] === 'GET') {
            $loan = null;
            $members = $this->memberModel->getAll();
            $books = $this->bookModel->getAll();
            require 'views/loans/form.php';
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CsrfHelper::validate($_POST['csrf_token'] ?? '')) {
                die("Geçersiz veya süresi dolmuş form isteği (CSRF). Lütfen sayfayı yenileyip tekrar deneyin.");
            }
            $_POST = InputHelper::sanitizePost($_POST);

            $book_id = EncryptionHelper::decryptId($_POST['book_id'] ?? '');
            $member_id = EncryptionHelper::decryptId($_POST['member_id'] ?? '');
            $loan_date = date('Y-m-d');
            $days = $_POST['days'] ?? 15;
            $due_date = date('Y-m-d', strtotime("+$days days"));
            $user_id = $_SESSION['user_id'] ?? 1;

            if (!empty($book_id) && !empty($member_id)) {
                if ($this->penaltyModel->hasUnpaidPenalty($member_id)) {
                    $error = "Bu üyenin ödenmemiş cezası bulunduğu için yeni kitap ödünç alamaz.";
                    if (IS_AJAX) { jsonResponse('error', $error); }
                    $_SESSION['error'] = $error;
                } else if ($this->loanModel->hasAnyActiveLoan($member_id)) {
                    $error = "Bu üyenin üzerinde henüz iade etmediği kitap/kitaplar var. Lütfen önce onları teslim ediniz.";
                    if (IS_AJAX) { jsonResponse('error', $error); }
                    $_SESSION['error'] = $error;
                } else {
                    $bookIdInt = intval($book_id);
                    $memberIdInt = intval($member_id);
                    $newId = $this->loanModel->create($bookIdInt, $memberIdInt, $user_id, $loan_date, $due_date);

                    if ($newId) {
                        $message = "Kitap başarıyla ödünç verildi.";
                        
                        $loanMember = $this->memberModel->getById($memberIdInt);
                        $loanBook = $this->bookModel->getById($bookIdInt);
                        
                        if (isset($this->logModel) && $loanMember && $loanBook) {
                            $logDetail = sprintf("'%s' adlı kitap (ISBN: %s), '%s %s (%s)' adlı üyeye ödünç verildi. [İşlemi Yapan: %s]", 
                                $loanBook['title'], 
                                $loanBook['isbn'], 
                                $loanMember['first_name'], 
                                $loanMember['last_name'], 
                                $loanMember['member_number'],
                                $_SESSION['user_name'] ?? 'Sistem'
                            );
                            $this->logModel->add($_SESSION['user_id'] ?? 0, 'Ödünç İşlemi', $logDetail);
                        }

                        if (IS_AJAX) {
                            $loan = $this->loanModel->getById($newId);
                            if ($loan) {
                                $html_row = $this->renderLoanRow($loan);
                                jsonResponse('success', $message, null, [
                                    'html_row' => $html_row,
                                    'is_new' => true
                                ]);
                            } else {
                                jsonResponse('error', "Kayıt eklendi ancak veriler tam olarak alınamadı. Lütfen sayfayı yenileyiniz.");
                            }
                        }

                        $_SESSION['success'] = $message;
                        header("Location: " . BASE_URL . "loans");
                        exit;
                    } else {
                        $error = "İşlem başarısız. Kitap stokta olmayabilir veya veritabanı hatası oluştu.";
                        if (IS_AJAX) { jsonResponse('error', $error); }
                        $_SESSION['error'] = $error;
                    }
                }
            } else {
                $error = "Kitap ve üye seçilmelidir.";
                if (IS_AJAX) { jsonResponse('error', $error); }
                $_SESSION['error'] = $error;
            }
        }
        
        $allBooks = $this->bookModel->getAll();
        $books = array_filter($allBooks, function($b) { return $b['stock'] > 0; });
        $members = $this->memberModel->getAll();

        $pageTitle = "Kitap Ödünç Ver";
        require 'views/layouts/header.php';
        require 'views/layouts/sidebar.php';
        require 'views/loans/form.php';
        require 'views/layouts/footer.php';
    }

    public function return_book() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            die("Bu işlem için POST yöntemi gereklidir.");
        }

        if (!CsrfHelper::validate($_POST['csrf_token'] ?? '')) {
            die("Geçersiz CSRF token.");
        }

        $encrypted_id = $_GET['id'] ?? '';
        $id = EncryptionHelper::decryptId($encrypted_id);
        if (!$id) { $_SESSION['error'] = "Geçersiz veya bozuk kimlik bilgisi."; header("Location: " . BASE_URL . "loans"); exit; }
        $loan = $this->loanModel->getById($id);
        
        $isOverdue = $loan && ($loan['status'] === 'active' && strtotime('today') > strtotime($loan['due_date']));
        
        if ($this->loanModel->returnBook($id)) {
            $message = $isOverdue 
                ? "Kitap iade alındı ancak gecikmeli teslim edildiği için okuyucuya sistem tarafından otomatik para cezası yansıtıldı. Lütfen 'Cezalar' menüsünden tahsilatı kontrol ediniz."
                : "Kitap başarıyla iade alındı.";
            
            if (isset($this->logModel) && $loan) {
                $loanBook = $this->bookModel->getById($loan['book_id']);
                $loanMember = $this->memberModel->getById($loan['member_id']);
                $bookIdentifier = $loanBook ? $loanBook['isbn'] : $loan['book_id'];
                $memberName = $loanMember ? ($loanMember['first_name'] . ' ' . $loanMember['last_name']) : ($loan['member_name'] ?? 'Bilinmeyen Üye');
                $memberNo = $loan['member_number'] ?? ($loanMember['member_number'] ?? '-');
                $memberIdentifier = sprintf("%s (%s)", $memberName, $memberNo);
                
                $logDetail = sprintf("'%s' adlı kitap (ISBN: %s), '%s' adlı üye tarafından iade edildi. [İşlemi Yapan: %s]", 
                    $loan['book_title'], 
                    $bookIdentifier, 
                    $memberIdentifier, 
                    $_SESSION['user_name'] ?? 'Sistem'
                );
                $this->logModel->add($_SESSION['user_id'] ?? 0, 'İade İşlemi', $logDetail);
            }

            if (IS_AJAX) {
                $updatedLoan = $this->loanModel->getById($id);
                $html_row = $this->renderLoanRow($updatedLoan);
                jsonResponse('success', $message, null, [
                    'html_row' => $html_row,
                    'row_id' => 'loan-row-' . $id
                ]);
            }
            if ($isOverdue) {
                $_SESSION['warning'] = $message;
            } else {
                $_SESSION['success'] = $message;
            }
        } else {
            $error = "İade işlemi gerçekleştirilemedi.";
            if (IS_AJAX) { jsonResponse('error', $error); }
            $_SESSION['error'] = $error;
        }
        header("Location: " . BASE_URL . "loans");
        exit;
    }

    private function renderLoanRow($loan)
    {
        $today = date('Y-m-d');
        $isOverdue = ($loan['status'] === 'active' && $loan['due_date'] < $today);
        $returnUrl = BASE_URL . "loans/return_book/" . EncryptionHelper::encryptId($loan['id']);
        
        $html = '<tr id="loan-row-' . $loan['id'] . '" class="' . ($isOverdue ? 'table-danger' : '') . '">';
        
        $html .= '<td class="ps-4"><span class="fw-bold fs-6 ' . ($isOverdue ? 'text-danger' : 'text-dark') . '">' . InputHelper::sanitizeChar($loan['book_title']) . '</span></td>';
        
        $html .= '<td class="text-dark fw-medium"><div class="d-flex flex-column">';
        $html .= '<span class="text-dark small">' . InputHelper::sanitizeChar($loan['member_name']) . '</span>';
        $html .= '<small class="text-muted font-monospace opacity-75 mt-1" style="font-size: 0.7rem; letter-spacing: 0.5px;">' . InputHelper::sanitizeChar($loan['member_number'] ?? '-') . '</small>';
        $html .= '</div></td>';
        
        $html .= '<td><div class="d-flex flex-column">';
        $html .= '<span class="text-dark small">' . InputHelper::sanitizeChar($loan['user_name']) . '</span>';
        if (!empty($loan['user_staff_number'])) {
            $html .= '<small class="text-muted font-monospace opacity-75 mt-1" style="font-size: 0.7rem; letter-spacing: 0.5px;">' . InputHelper::sanitizeChar($loan['user_staff_number']) . '</small>';
        }
        $html .= '</div></td>';
        
        $html .= '<td><div class="d-flex flex-column">';
        $html .= '<span class="text-dark small" title="Veriliş Tarihi">' . date('d.m.Y', strtotime($loan['loan_date'])) . '</span>';
        if ($loan['status'] === 'returned') {
            $html .= '<span class="text-success small mt-1 fw-bold" title="İade Edilen Tarih"><i class="bi bi-calendar-check me-1"></i>' . date('d.m.Y', strtotime($loan['return_date'])) . '</span>';
        } else {
            $html .= '<span class="text-muted small mt-1 ' . ($isOverdue ? 'text-danger fw-bold' : '') . '" title="Son Teslim Tarihi">' . date('d.m.Y', strtotime($loan['due_date'])) . '</span>';
        }
        $html .= '</div></td>';
        
        $html .= '<td>';
        if ($loan['status'] === 'active') {
            if ($isOverdue) {
                $html .= '<span class="badge rounded-pill bg-danger text-white border border-danger px-3 py-2 fw-medium"><i class="bi bi-exclamation-triangle-fill me-1"></i> Gecikmiş</span>';
            } else {
                $html .= '<span class="badge rounded-pill bg-warning-subtle text-warning border border-warning-subtle px-3 py-2 fw-medium"><i class="bi bi-clock-history me-1"></i> Okumada</span>';
            }
        } else {
            $html .= '<span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-2 fw-medium"><i class="bi bi-check2-circle-fill me-1"></i> İade Alındı</span>';
            if ($loan['status'] === 'returned' && $loan['return_date'] && strtotime($loan['return_date']) > strtotime($loan['due_date'])) {
                $html .= '<br><small class="text-danger opacity-75 ms-1" style="font-size: 0.65rem;">(Gecikmeli İade)</small>';
            }
        }
        $html .= '</td>';
        
        $html .= '<td class="text-end pe-4"><div class="d-flex justify-content-end gap-1">';
        if ($loan['status'] === 'active') {
            $html .= '<a href="' . $returnUrl . '" class="btn btn-sm btn-light border-0 text-success hover-bg-success-subtle rounded-pill px-3 ajax-confirm" data-confirm-title="İade Onayı" data-confirm-text="Bu kitabı iade almak istediğinize emin misiniz?" data-confirm-button="Evet, iade al!" data-bs-toggle="tooltip" title="İade Al"><i class="bi bi-check2-square fs-6"></i></a>';
        } else {
            $html .= '<button class="btn btn-sm btn-light border-0 text-secondary rounded-pill px-3" disabled title="Tamamlandı"><i class="bi bi-check2-all fs-6"></i></button>';
        }
        $html .= '</div></td></tr>';
        
        return $html;
    }
}
?>