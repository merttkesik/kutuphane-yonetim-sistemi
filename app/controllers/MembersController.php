<?php
require_once 'models/Log.php';
require_once 'models/Member.php';
require_once 'models/Loan.php';
require_once 'models/Penalty.php';

class MembersController
{
    private $memberModel;
    private $logModel;
    private $loanModel;
    private $penaltyModel;
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
        $this->logModel = new Log($pdo);
        $this->memberModel = new Member($pdo);
        $this->loanModel = new Loan($pdo);
        $this->penaltyModel = new Penalty($pdo);
    }

    public function index()
    {
        $members = $this->memberModel->getAll();
        $pageTitle = "Üyeler";
        require 'views/layouts/header.php';
        require 'views/layouts/sidebar.php';
        require 'views/members/index.php';
        require 'views/layouts/footer.php';
    }

    public function create()
    {
        if (IS_AJAX && $_SERVER['REQUEST_METHOD'] === 'GET') {
            $member = null;
            require 'views/members/form.php';
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CsrfHelper::validate($_POST['csrf_token'] ?? '')) {
                die("Geçersiz veya süresi dolmuş form isteği (CSRF). Lütfen sayfayı yenileyip tekrar deneyin.");
            }
            $_POST = InputHelper::sanitizePost($_POST, ['password']);

            $identity_number = trim($_POST['identity_number'] ?? '');
            $first_name = trim($_POST['first_name'] ?? '');
            $last_name = trim($_POST['last_name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $birth_date = trim($_POST['birth_date'] ?? '');
            
            do {
                $member_number = (string)mt_rand(10000000, 99999999);
            } while ($this->memberModel->memberNumberExists($member_number));

            $password = $identity_number;

            if (!empty($identity_number) && !empty($first_name) && !empty($last_name) && !empty($email) && !empty($phone) && !empty($birth_date)) {
                if ($this->memberModel->emailExists($email)) {
                    $error = "Bu e-posta adresi zaten kullanılıyor.";
                    if (IS_AJAX) { jsonResponse('error', $error); }
                    $_SESSION['error'] = $error;
                }
                else if ($this->memberModel->identityExists($identity_number)) {
                    $error = "Bu kimlik numarası zaten sistemde kayıtlı.";
                    if (IS_AJAX) { jsonResponse('error', $error); }
                    $_SESSION['error'] = $error;
                }
                else {
                    $this->memberModel->create($identity_number, $first_name, $last_name, $email, $phone, $birth_date, $member_number, $password);
                    $newId = $this->pdo->lastInsertId();
                    $message = "Üye başarıyla eklendi. Üye No: " . $member_number;
                    
                    if (isset($this->logModel)) {
                        $logDetail = sprintf("'%s %s (%s)' adlı okuyucu sisteme eklendi. [İşlemi Yapan: %s]", $first_name, $last_name, $member_number, $_SESSION['user_name'] ?? 'Sistem');
                        $this->logModel->add($_SESSION['user_id'] ?? 0, 'Üye İşlemi', $logDetail);
                    }

                    if (IS_AJAX) {
                        $member = $this->memberModel->getById($newId);
                        $html_row = $this->renderMemberRow($member);
                        jsonResponse('success', $message, null, [
                            'html_row' => $html_row,
                            'is_new' => true
                        ]);
                    }

                    $_SESSION['success'] = $message;
                    header("Location: " . BASE_URL . "members");
                    exit;
                }
            }
            else {
                $error = "Tüm alanların doldurulması zorunludur.";
                if (IS_AJAX) { jsonResponse('error', $error); }
                $_SESSION['error'] = $error;
            }
        }

        $pageTitle = "Yeni Üye Ekle";
        $member = null;
        require 'views/layouts/header.php';
        require 'views/layouts/sidebar.php';
        require 'views/members/form.php';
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
        $member = $this->memberModel->getById($id);

        if (!$member) {
            $_SESSION['error'] = "Üye bulunamadı.";
            header("Location: " . BASE_URL . "members");
            exit;
        }

        if (IS_AJAX && $_SERVER['REQUEST_METHOD'] === 'GET') {
            require 'views/members/form.php';
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CsrfHelper::validate($_POST['csrf_token'] ?? '')) {
                die("Geçersiz veya süresi dolmuş form isteği (CSRF). Lütfen sayfayı yenileyip tekrar deneyin.");
            }
            $_POST = InputHelper::sanitizePost($_POST, ['password']);

            $identity_number = trim($_POST['identity_number'] ?? '');
            $first_name = trim($_POST['first_name'] ?? '');
            $last_name = trim($_POST['last_name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $birth_date = trim($_POST['birth_date'] ?? '');
            $member_number = $member['member_number'];

            if (!empty($identity_number) && !empty($first_name) && !empty($last_name) && !empty($email) && !empty($phone) && !empty($birth_date)) {
                if ($this->memberModel->emailExists($email, $id)) {
                    $error = "Bu e-posta adresi zaten kullanılıyor.";
                    if (IS_AJAX) { jsonResponse('error', $error); }
                    $_SESSION['error'] = $error;
                }
                else if ($this->memberModel->identityExists($identity_number, $id)) {
                    $error = "Bu kimlik numarası zaten başka bir üyeye ait.";
                    if (IS_AJAX) { jsonResponse('error', $error); }
                    $_SESSION['error'] = $error;
                }
                else {
                    $this->memberModel->update($id, $identity_number, $first_name, $last_name, $email, $phone, $birth_date, $member_number);
                    $message = "Üye başarıyla güncellendi.";
                    if (isset($this->logModel)) {
                        $logDetail = sprintf("'%s %s (%s)' adlı okuyucunun bilgileri güncellendi. [İşlemi Yapan: %s]", $member['first_name'] ?? '', $member['last_name'] ?? '', $member_number, $_SESSION['user_name'] ?? 'Sistem');
                        $this->logModel->add($_SESSION['user_id'] ?? 0, 'Üye Güncelleme', $logDetail);
                    }

                    if (IS_AJAX) {
                        $member = $this->memberModel->getById($id);
                        $html_row = $this->renderMemberRow($member);
                        jsonResponse('success', $message, null, [
                            'html_row' => $html_row,
                            'row_id' => 'member-row-' . $id
                        ]);
                    }

                    $_SESSION['success'] = $message;
                    header("Location: " . BASE_URL . "members");
                    exit;
                }
            }
            else {
                $error = "Tüm alanların doldurulması zorunludur.";
                if (IS_AJAX) { jsonResponse('error', $error); }
                $_SESSION['error'] = $error;
            }
        }

        $pageTitle = "Üye Düzenle";
        require 'views/layouts/header.php';
        require 'views/layouts/sidebar.php';
        require 'views/members/form.php';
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
            header("Location: " . BASE_URL . "members");
            exit;
        }
        $encrypted_id = $_GET['id'] ?? '';
        $id = EncryptionHelper::decryptId($encrypted_id);
        if (!$id) {
            $_SESSION['error'] = "Geçersiz veya bozuk kimlik bilgisi.";
            header("Location: " . BASE_URL);
            exit;
        }

        $member = $this->memberModel->getById($id);

        if ($this->memberModel->delete($id)) {
            $message = "Üye başarıyla silindi.";
            if (isset($this->logModel) && $member) {
                $logDetail = sprintf("'%s %s (%s)' adlı okuyucu sistemden silindi. [İşlemi Yapan: %s]", $member['first_name'], $member['last_name'], $member['member_number'], $_SESSION['user_name'] ?? 'Sistem');
                $this->logModel->add($_SESSION['user_id'] ?? 0, 'Üye İşlemi', $logDetail);
            }
            if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
                echo json_encode(['status' => 'success', 'message' => $message]);
                exit;
            }
            $_SESSION['success'] = $message;
        }
        else {
            if (IS_AJAX) { jsonResponse('error', "Üye silinemedi. Üyenin teslim etmediği (aktif) ödünç işlemi bulunuyor."); }
            $_SESSION['error'] = "Üye silinemedi. Üyenin teslim etmediği (aktif) ödünç işlemi bulunuyor.";
        }
        header("Location: " . BASE_URL . "members");
        exit;
    }

    public function history()
    {
        $encrypted_id = $_GET['id'] ?? '';
        $id = EncryptionHelper::decryptId($encrypted_id);
        if (!$id) {
            $_SESSION['error'] = "Geçersiz veya bozuk kimlik bilgisi.";
            header("Location: " . BASE_URL . "members");
            exit;
        }

        $member = $this->memberModel->getById($id);
        if (!$member) {
            $_SESSION['error'] = "Üye bulunamadı.";
            header("Location: " . BASE_URL . "members");
            exit;
        }

        $loans = $this->loanModel->getByMemberId($id);
        $penalties = $this->penaltyModel->getByMemberId($id);

        $totalUnpaidPenalty = 0;
        foreach ($penalties as $p) {
            if (!$p['is_paid']) {
                $totalUnpaidPenalty += $p['amount'];
            }
        }

        $pageTitle = "Üye Geçmişi: " . htmlspecialchars($member['first_name'] . ' ' . $member['last_name']);
        require 'views/layouts/header.php';
        require 'views/layouts/sidebar.php';
        require 'views/members/history.php';
        require 'views/layouts/footer.php';
    }

    private function renderMemberRow($member)
    {
        $id = EncryptionHelper::encryptId($member['id']);
        $editUrl = BASE_URL . "members/edit/" . $id;
        $deleteUrl = BASE_URL . "members/delete/" . $id;
        $historyUrl = BASE_URL . "members/history/" . $id;
        
        $html = '<tr id="member-row-' . $member['id'] . '">';
        
        $html .= '<td class="ps-4"><div class="d-flex flex-column">';
        $html .= '<span class="fw-bold text-dark fs-6 mb-0">' . InputHelper::sanitizeChar($member['first_name'] . ' ' . $member['last_name']) . '</span>';
        $html .= '<small class="text-muted font-monospace" style="font-size: 0.75rem; letter-spacing: 0.5px;">' . InputHelper::sanitizeChar($member['member_number']) . '</small>';
        $html .= '</div></td>';
        
        $html .= '<td><div class="d-flex flex-column">';
        $html .= '<span class="text-dark small"><i class="bi bi-envelope me-1 opacity-50"></i>' . InputHelper::sanitizeChar($member['email']) . '</span>';
        if (!empty($member['phone'])) {
            $html .= '<span class="text-muted small mt-1"><i class="bi bi-telephone me-1 opacity-50"></i>' . InputHelper::sanitizeChar($member['phone']) . '</span>';
        }
        $html .= '</div></td>';
        
        $html .= '<td><span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-2 fw-medium"><i class="bi bi-check-circle-fill me-1"></i> Aktif</span></td>';
        
        $html .= '<td><span class="text-secondary small fw-medium">' . date('d.m.Y', strtotime($member['created_at'])) . '</span></td>';
        
        $html .= '<td class="text-end pe-4"><div class="d-flex justify-content-end gap-1">';
        $html .= '<a href="' . $historyUrl . '" class="btn btn-sm btn-light border-0 text-info hover-bg-info-subtle rounded-pill px-3" data-bs-toggle="tooltip" title="İşlem Geçmişi"><i class="bi bi-clock-history fs-6"></i></a>';
        $html .= '<a href="' . $editUrl . '" class="btn btn-sm btn-light border-0 text-primary hover-bg-primary-subtle rounded-pill px-3 ajax-modal" data-modal-title="Üye Düzenle" data-bs-toggle="tooltip" title="Düzenle"><i class="bi bi-pencil-square fs-6"></i></a>';
        if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin') {
            $html .= '<a href="' . $deleteUrl . '" class="btn btn-sm btn-light border-0 text-danger hover-bg-danger-subtle rounded-pill px-3 ajax-delete" data-bs-toggle="tooltip" title="Sil"><i class="bi bi-trash fs-6"></i></a>';
        }
        $html .= '</div></td></tr>';
        
        return $html;
    }
}
?>