<?php
require_once 'models/Log.php';
require_once 'models/Penalty.php';
require_once 'models/Member.php';
require_once 'models/Book.php';
require_once 'models/Penalty.php';

class PenaltiesController {
    private $penaltyModel;
    private $memberModel;
    private $bookModel;
    private $logModel;
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->logModel = new Log($pdo);
        $this->penaltyModel = new Penalty($pdo);
        $this->memberModel = new Member($pdo);
        $this->bookModel = new Book($pdo);
    }

    public function index() {
        $penalties = $this->penaltyModel->getAll();
        $pageTitle = "Cezalar ve Tahsilat";
        require 'views/layouts/header.php';
        require 'views/layouts/sidebar.php';
        require 'views/penalties/index.php';
        require 'views/layouts/footer.php';
    }

    public function pay() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            die("Bu işlem için POST yöntemi gereklidir.");
        }

        if (!CsrfHelper::validate($_POST['csrf_token'] ?? '')) {
            die("Geçersiz CSRF token.");
        }

        $encrypted_id = $_GET['id'] ?? '';
        $id = EncryptionHelper::decryptId($encrypted_id);
        
        if (!$id) {
            $_SESSION['error'] = "Geçersiz veya bozuk kimlik bilgisi.";
            header("Location: " . BASE_URL . "penalties");
            exit;
        }

        if ($this->penaltyModel->markAsPaid($id)) {
            $message = "Ceza başarıyla tahsil edildi.";
            $penalty = $this->penaltyModel->getById($id);
            if (isset($this->logModel) && $penalty) {
                $penaltyMember = $this->memberModel->getById($penalty['member_id']);
                $penaltyBook = $this->bookModel->getById($penalty['book_id']);
                
                $memberName = $penaltyMember ? ($penaltyMember['first_name'] . ' ' . $penaltyMember['last_name']) : ($penalty['member_name'] ?? 'Bilinmeyen Üye');
                $memberNo = $penalty['member_number'] ?? ($penaltyMember['member_number'] ?? '-');
                $memberIdentifier = sprintf("%s (%s)", $memberName, $memberNo);
                $bookIdentifier = $penaltyBook ? $penaltyBook['isbn'] : ($penalty['book_title'] ?? $penalty['book_id']);

                $logDetail = sprintf("'%s' adlı üyenin ödenmemiş cezası tahsil edildi (Kitap: '%s', ISBN: %s, Tutar: %s ₺). [İşlemi Yapan: %s]", 
                    $memberIdentifier, 
                    $penalty['book_title'], 
                    $bookIdentifier, 
                    number_format($penalty['amount'], 2),
                    $_SESSION['user_name'] ?? 'Sistem'
                );
                $this->logModel->add($_SESSION['user_id'] ?? 0, 'Ceza İşlemi', $logDetail);
            }
            if (IS_AJAX) {
                $penalty = $this->penaltyModel->getById($id);
                $html_row = $this->renderPenaltyRow($penalty);
                jsonResponse('success', $message, null, [
                    'html_row' => $html_row,
                    'row_id' => 'penalty-row-' . $id
                ]);
            }
            $_SESSION['success'] = $message;
        } else {
            $error = "İşlem başarısız.";
            if (IS_AJAX) { jsonResponse('error', "İşlem başarısız."); }
            $_SESSION['error'] = $error;
        }
        header("Location: " . BASE_URL . "penalties");
        exit;
    }

    private function renderPenaltyRow($p)
    {
        $id = EncryptionHelper::encryptId($p['id']);
        $payUrl = BASE_URL . "penalties/pay/" . $id;
        
        $html = '<tr id="penalty-row-' . $p['id'] . '">';
        
        $html .= '<td class="ps-4"><span class="fw-bold text-dark fs-6">' . InputHelper::sanitizeChar($p['book_title']) . '</span></td>';
        
        $html .= '<td><div class="d-flex flex-column">';
        $html .= '<span class="text-dark small">' . InputHelper::sanitizeChar($p['member_name']) . '</span>';
        $html .= '<small class="text-muted font-monospace opacity-75 mt-1" style="font-size: 0.7rem; letter-spacing: 0.5px;">' . InputHelper::sanitizeChar($p['member_number'] ?? '-') . '</small>';
        $html .= '</div></td>';
        
        $html .= '<td class="text-end text-danger fw-bold fs-5">' . number_format($p['amount'], 2) . ' ₺</td>';
        
        $html .= '<td><span class="text-secondary small fw-medium">' . date('d.m.Y H:i', strtotime($p['created_at'])) . '</span></td>';
        
        $html .= '<td>';
        if ($p['is_paid']) {
            $html .= '<span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-2 fw-medium"><i class="bi bi-check-circle-fill me-1"></i> Ödendi</span>';
        } else {
            $html .= '<span class="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle px-3 py-2 fw-medium"><i class="bi bi-exclamation-circle-fill me-1"></i> Ödenmedi</span>';
        }
        $html .= '</td>';
        
        $html .= '<td class="text-end pe-4"><div class="d-flex justify-content-end gap-1">';
        if (!$p['is_paid']) {
            $html .= '<a href="' . $payUrl . '" class="btn btn-sm btn-light border-0 text-success hover-bg-success-subtle rounded-pill px-3 ajax-confirm" data-confirm-title="Tahsilat Onayı" data-confirm-text="Bu cezayı tahsil etmek istediğinize emin misiniz?" data-confirm-button="Evet, tahsil et!" data-bs-toggle="tooltip" title="Tahsil Et"><i class="bi bi-cash fs-6"></i></a>';
        } else {
            $html .= '<button class="btn btn-sm btn-light border-0 text-secondary rounded-pill px-3" disabled title="Tamamlandı"><i class="bi bi-check2-all fs-6"></i></button>';
        }
        $html .= '</div></td></tr>';
        
        return $html;
    }
}
?>