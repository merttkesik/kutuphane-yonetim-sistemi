<?php
require_once 'models/Log.php';
require_once 'models/User.php';

class UsersController {
    private $userModel;
    private $logModel;
    private $loanModel;
    private $memberModel;
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->logModel = new Log($pdo);
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
            $_SESSION['error'] = "Bu sayfaya erişim yetkiniz yok.";
            header("Location: " . BASE_URL . "dashboard");
            exit;
        }
        $this->userModel = new User($pdo);
        require_once 'models/Loan.php';
        $this->loanModel = new Loan($pdo);
        require_once 'models/Member.php';
        $this->memberModel = new Member($pdo);
    }

    public function index() {
        $users = $this->userModel->getAll();
        
        $pageTitle = "Çalışan Listesi";
        require 'views/layouts/header.php';
        require 'views/layouts/sidebar.php';
        require 'views/users/index.php';
        require 'views/layouts/footer.php';
    }

    public function create() {
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest' && $_SERVER['REQUEST_METHOD'] === 'GET') {
            $user = null;
            require 'views/users/form.php';
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CsrfHelper::validate($_POST['csrf_token'] ?? '')) {
                die("Geçersiz veya süresi dolmuş form isteği (CSRF). Lütfen sayfayı yenileyip tekrar deneyin.");
            }
            $_POST = InputHelper::sanitizePost($_POST, ['password']);
            $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';

            $first_name = trim($_POST['first_name'] ?? '');
            $last_name = trim($_POST['last_name'] ?? '');
            $name = $first_name . ' ' . $last_name;
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $identity_number = trim($_POST['identity_number'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $birth_date = trim($_POST['birth_date'] ?? '');
            $role = $_POST['role'] ?? 'staff';
            
            if (!empty($first_name) && !empty($last_name) && !empty($email) && !empty($identity_number)) {
                if ($this->userModel->emailExists($email)) {
                    $error = "Bu e-posta adresi zaten kullanılıyor.";
                    if ($isAjax) { echo json_encode(['status' => 'error', 'message' => $error]); exit; }
                    $_SESSION['error'] = $error;
                } else {
                   $staff_number = $this->userModel->generateStaffNumber();
                   if ($this->userModel->create($identity_number, $first_name, $last_name, $email, $phone, $birth_date, $password, $role, $staff_number)) {
                    $message = "Çalışan başarıyla eklendi.";
                    if (isset($this->logModel)) {
                        $logDetail = sprintf("'%s %s' sisteme personel olarak eklendi. [İşlemi Yapan: %s]", $first_name, $last_name, $_SESSION['user_name'] ?? 'Sistem');
                        $this->logModel->add($_SESSION['user_id'] ?? 0, 'Personel İşlemi', $logDetail);
                    }
                    if (IS_AJAX) {
                        $user = $this->userModel->getById($this->pdo->lastInsertId());
                        $html_row = $this->renderUserRow($user);
                        jsonResponse('success', $message, null, [
                            'html_row' => $html_row,
                            'is_new' => true
                        ]);
                    }
                    $_SESSION['success'] = $message;
                    header("Location: " . BASE_URL . "users");
                    exit;
                   }
                }
            } else {
                $error = "Ad, Soyad, TC No ve e-posta zorunludur.";
                if (IS_AJAX) { jsonResponse('error', $error); }
                $_SESSION['error'] = $error;
            }
        }
        
        $pageTitle = "Yeni Personel Ekle";
        $user = null;
        require 'views/layouts/header.php';
        require 'views/layouts/sidebar.php';
        require 'views/users/form.php';
        require 'views/layouts/footer.php';
    }

    public function edit() {
        $encrypted_id = $_GET['id'] ?? '';
        $id = EncryptionHelper::decryptId($encrypted_id);
        if (!$id) { $_SESSION['error'] = "Geçersiz veya bozuk kimlik bilgisi."; header("Location: " . BASE_URL); exit; }
        $user = $this->userModel->getById($id);
        
        if (!$user) {
            $_SESSION['error'] = "Çalışan bulunamadı.";
            header("Location: " . BASE_URL . "users");
            exit;
        }

        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest' && $_SERVER['REQUEST_METHOD'] === 'GET') {
            require 'views/users/form.php';
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CsrfHelper::validate($_POST['csrf_token'] ?? '')) {
                die("Geçersiz veya süresi dolmuş form isteği (CSRF). Lütfen sayfayı yenileyip tekrar deneyin.");
            }
            $_POST = InputHelper::sanitizePost($_POST, ['password']);
            $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';

            $first_name = trim($_POST['first_name'] ?? '');
            $last_name = trim($_POST['last_name'] ?? '');
            $name = $first_name . ' ' . $last_name;
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? ''; 
            $identity_number = trim($_POST['identity_number'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $birth_date = trim($_POST['birth_date'] ?? ''); 
            $role = $_POST['role'] ?? 'staff';
            
            if (!empty($first_name) && !empty($last_name) && !empty($email)) {
                if ($this->userModel->emailExists($email, $id)) {
                    $error = "Bu e-posta adresi zaten kullanılıyor.";
                    if (IS_AJAX) { jsonResponse('error', $error); }
                    $_SESSION['error'] = $error;
                } else {
                   if ($this->userModel->update($id, $identity_number, $first_name, $last_name, $email, $phone, $birth_date, $password, $role)) {
                    $message = "Personel bilgileri başarıyla güncellendi.";
                    if (isset($this->logModel)) {
                        $old_info = sprintf("Eski: Kimlik: %s, Ad: %s %s, E-posta: %s, Tel: %s, D.Tarihi: %s, Rol: %s",
                            $user['identity_number'], $user['first_name'], $user['last_name'], $user['email'], $user['phone'], $user['birth_date'], $user['role'] ?? 'staff'
                        );
                        $new_info = sprintf("Yeni: Kimlik: %s, Ad: %s %s, E-posta: %s, Tel: %s, D.Tarihi: %s, Rol: %s",
                            $identity_number, $first_name, $last_name, $email, $phone, $birth_date, $role
                        );
                        $logDetail = sprintf("'%s %s' adlı personelin bilgileri güncellendi. %s -> %s [İşlemi Yapan: %s]", $user['first_name'], $user['last_name'], $old_info, $new_info, $_SESSION['user_name'] ?? 'Sistem');
                        $this->logModel->add($_SESSION['user_id'] ?? 0, 'Personel Güncelleme', $logDetail);
                    }    
                    
                    if ($id == $_SESSION['user_id']) {
                        $_SESSION['user_name'] = $first_name . ' ' . $last_name;
                        $_SESSION['user_role'] = $role;
                    }

                    if (IS_AJAX) {
                        $user = $this->userModel->getById($id);
                        $html_row = $this->renderUserRow($user);
                        jsonResponse('success', $message, null, [
                            'html_row' => $html_row,
                            'row_id' => 'user-row-' . $id
                        ]);
                    }
                    $_SESSION['success'] = $message;
                    header("Location: " . BASE_URL . "users");
                    exit;
                   }
                }
            } else {
                $error = "Ad, Soyad ve E-posta alanları zorunludur.";
                if (IS_AJAX) { jsonResponse('error', $error); }
                $_SESSION['error'] = $error;
            }
        }

        $pageTitle = "Çalışan Düzenle";
        require 'views/layouts/header.php';
        require 'views/layouts/sidebar.php';
        require 'views/users/form.php';
        require 'views/layouts/footer.php';
    }

    public function delete() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { die("POST gereklidir."); }
        if (!CsrfHelper::validate($_POST['csrf_token'] ?? '')) { die("Geçersiz CSRF."); }

        $encrypted_id = $_GET['id'] ?? '';
        $id = EncryptionHelper::decryptId($encrypted_id);
        $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
        if (!$id) {
            if (IS_AJAX) { jsonResponse('error', 'Geçersiz veya bozuk kimlik bilgisi.'); }
            $_SESSION['error'] = "Geçersiz veya bozuk kimlik bilgisi."; header("Location: " . BASE_URL); exit;
        }
        
        $user = $this->userModel->getById($id);
        
        if ($this->userModel->delete($id)) {
            if (isset($this->logModel) && $user) {
                $logDetail = sprintf("'%s %s' adlı personelin kaydı silindi. [İşlemi Yapan: %s]", $user['first_name'], $user['last_name'], $_SESSION['user_name'] ?? 'Sistem');
                $this->logModel->add($_SESSION['user_id'] ?? 0, 'Personel İşlemi', $logDetail);
            }
            if (IS_AJAX) { jsonResponse('success', 'Çalışan kaydı başarıyla silindi.'); }
            $_SESSION['success'] = "Çalışan kaydı başarıyla silindi.";
        } else {
            if (IS_AJAX) { jsonResponse('error', 'Kendi hesabınızı silemezsiniz veya bu hesaba bağlı bazı kayıtlar olabilir.'); }
            $_SESSION['error'] = "Kendi hesabınızı silemezsiniz veya bu hesaba bağlı bazı kayıtlar olabilir.";
        }
        header("Location: " . BASE_URL . "users");
        exit;
    }

    public function history() {
        $encrypted_id = $_GET['id'] ?? '';
        $id = EncryptionHelper::decryptId($encrypted_id);
        if (!$id) { $_SESSION['error'] = "Geçersiz veya bozuk kimlik bilgisi."; header("Location: " . BASE_URL . "users"); exit; }
        
        $user = $this->userModel->getById($id);
        if (!$user) {
            $_SESSION['error'] = "Çalışan bulunamadı.";
            header("Location: " . BASE_URL . "users");
            exit;
        }

        $logs = $this->logModel->getByUserId($id);
        $loans_handled = $this->loanModel->getByUserId($id);

        $pageTitle = "Personel Geçmişi: " . htmlspecialchars($user['first_name'] . ' ' . $user['last_name']);
        require 'views/layouts/header.php';
        require 'views/layouts/sidebar.php';
        require 'views/users/history.php';
        require 'views/layouts/footer.php';
    }

    public function approve_membership() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { die("POST gereklidir."); }
        if (!CsrfHelper::validate($_POST['csrf_token'] ?? '')) { die("Geçersiz CSRF."); }

        $encrypted_id = $_GET['id'] ?? '';
        $id = EncryptionHelper::decryptId($encrypted_id);
        $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
        if (!$id) {
            if (IS_AJAX) { jsonResponse('error', 'Geçersiz kimlik bilgisi.'); }
            $_SESSION['error'] = "Geçersiz kimlik bilgisi."; header("Location: " . BASE_URL . "users"); exit;
        }
        
        $user = $this->userModel->getById($id);
        if ($user && $user['membership_status'] == 1) {
            $member_number = $user['staff_number'];
            $warning = "";

            $existing_member = null;
            if (!empty($member_number)) {
                $stmt = $this->pdo->prepare("SELECT * FROM members WHERE member_number = ?");
                $stmt->execute([$member_number]);
                $existing_member = $stmt->fetch();
            }

            if (!$existing_member && !empty($user['identity_number'])) {
                $existing_member = $this->memberModel->getByIdentityNumber($user['identity_number']);
            }

            if ($existing_member) {
                if ($existing_member['email'] !== $user['email']) {
                    $this->pdo->prepare("UPDATE members SET email = ? WHERE id = ?")->execute([$user['email'], $existing_member['id']]);
                    $warning = " (E-posta güncellendi: " . $existing_member['email'] . " -> " . $user['email'] . ")";
                }
            } else {
                if ($this->memberModel->emailExists($user['email'])) {
                    if (IS_AJAX) { jsonResponse('error', "Bu e-posta adresiyle zaten farklı bir kütüphane üyesi mevcut. Personel onaylanamadı."); }
                    $_SESSION['error'] = "Bu e-posta adresiyle ('" . $user['email'] . "') zaten farklı bir kütüphane üyesi mevcut. Personel onaylanamadı.";
                    header("Location: " . BASE_URL . "users");
                    exit;
                }

                $this->memberModel->create(
                    $user['identity_number'] ?? null,
                    $user['first_name'],
                    $user['last_name'],
                    $user['email'],
                    $user['phone'] ?? null,
                    $user['birth_date'] ?? null,
                    $member_number,
                    $user['identity_number']
                );
            }

            $this->userModel->updateMembershipStatus($id, 2);
            $logDetail = sprintf("'%s %s (%s)' adlı personelin üyelik başvurusu onaylandı.%s [İşlemi Yapan: %s]", $user['first_name'], $user['last_name'], $member_number, $warning, $_SESSION['user_name'] ?? 'Sistem');
            $this->logModel->add($_SESSION['user_id'], 'Üyelik İşlemi', $logDetail);
            $msg = "Personelin üyelik başvurusu onaylandı ve kitap alma yetkisi tanımlandı." . $warning;
            if (IS_AJAX) {
                $user = $this->userModel->getById($id);
                $html_row = $this->renderUserRow($user);
                jsonResponse('success', $msg, null, [
                    'html_row' => $html_row,
                    'row_id' => 'user-row-' . $id
                ]);
            }
            $_SESSION['success'] = $msg;
        }
        header("Location: " . BASE_URL . "users");
        exit;
    }

    public function reject_membership() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { die("POST gereklidir."); }
        if (!CsrfHelper::validate($_POST['csrf_token'] ?? '')) { die("Geçersiz CSRF."); }

        $encrypted_id = $_GET['id'] ?? '';
        $id = EncryptionHelper::decryptId($encrypted_id);
        $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
        if (!$id) {
            if (IS_AJAX) { jsonResponse('error', 'Geçersiz kimlik bilgisi.'); }
            $_SESSION['error'] = "Geçersiz kimlik bilgisi."; header("Location: " . BASE_URL . "users"); exit;
        }
        
        $user = $this->userModel->getById($id);
        if ($user && $user['membership_status'] == 1) {
            $this->userModel->updateMembershipStatus($id, 3);
            $logDetail = sprintf("'%s %s' adlı personelin üyelik başvurusu reddedildi. [İşlemi Yapan: %s]", $user['first_name'], $user['last_name'], $_SESSION['user_name'] ?? 'Sistem');
            $this->logModel->add($_SESSION['user_id'], 'Üyelik İşlemi', $logDetail);
            $msg = "Başvuru reddedildi.";
            if (IS_AJAX) {
                $user = $this->userModel->getById($id);
                $html_row = $this->renderUserRow($user);
                jsonResponse('success', $msg, null, [
                    'html_row' => $html_row,
                    'row_id' => 'user-row-' . $id
                ]);
            }
            $_SESSION['success'] = $msg;
        }
        header("Location: " . BASE_URL . "users");
        exit;
    }

    public function revoke_membership() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { die("POST gereklidir."); }
        if (!CsrfHelper::validate($_POST['csrf_token'] ?? '')) { die("Geçersiz CSRF."); }

        $encrypted_id = $_GET['id'] ?? '';
        $id = EncryptionHelper::decryptId($encrypted_id);
        $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
        if (!$id) {
            if (IS_AJAX) { jsonResponse('error', 'Geçersiz kimlik bilgisi.'); }
            $_SESSION['error'] = "Geçersiz kimlik bilgisi."; header("Location: " . BASE_URL . "users"); exit;
        }
        
        $user = $this->userModel->getById($id);
        
        if ($user && $user['membership_status'] == 2) {
            $can_reset = true;
            
            if (!empty($user['identity_number'])) {
                $member = $this->memberModel->getByIdentityNumber($user['identity_number']);
                if ($member) {
                    if (!$this->memberModel->delete($member['id'])) {
                        if (IS_AJAX) { jsonResponse('error', 'İptal edilemedi! Bu personelin kütüphaneye iade etmediği aktif bir ödünç kitabı bulunuyor.'); }
                        $_SESSION['error'] = "İptal edilemedi! Bu personelin kütüphaneye iade etmediği aktif bir ödünç kitabı bulunuyor.";
                        $can_reset = false;
                    }
                }
            }
            
            if ($can_reset) {
                $this->userModel->updateMembershipStatus($id, 0);
                $logDetail = sprintf("'%s %s' adlı personelin kitap alma yetkisi (üyeliği) iptal edildi. [İşlemi Yapan: %s]", $user['first_name'], $user['last_name'], $_SESSION['user_name'] ?? 'Sistem');
                $this->logModel->add($_SESSION['user_id'], 'Üyelik İşlemi', $logDetail);
                $msg = "Personelin kitap alma yetkisi başarıyla iptal edildi.";
                if (IS_AJAX) {
                    $user = $this->userModel->getById($id);
                    $html_row = $this->renderUserRow($user);
                    jsonResponse('success', $msg, null, [
                        'html_row' => $html_row,
                        'row_id' => 'user-row-' . $id
                    ]);
                }
                $_SESSION['success'] = $msg;
            }
        } else {
            if (IS_AJAX) { jsonResponse('error', 'Yetki iptali için uygun bir kayıt bulunamadı.'); }
            $_SESSION['error'] = "Yetki iptali için uygun bir kayıt bulunamadı.";
        }

        header("Location: " . BASE_URL . "users");
        exit;
    }

    private function renderUserRow($u)
    {
        $id = EncryptionHelper::encryptId($u['id']);
        $editUrl = BASE_URL . "users/edit/" . $id;
        $deleteUrl = BASE_URL . "users/delete/" . $id;
        $historyUrl = BASE_URL . "users/history/" . $id;
        $approveUrl = BASE_URL . "users/approve_membership/" . $id;
        $rejectUrl = BASE_URL . "users/reject_membership/" . $id;
        $revokeUrl = BASE_URL . "users/revoke_membership/" . $id;
        
        $fullName = InputHelper::sanitizeChar($u['first_name'] . ' ' . $u['last_name']);
        
        $html = '<tr id="user-row-' . $u['id'] . '">';
        
        $html .= '<td class="ps-4"><div class="d-flex flex-column">';
        $html .= '<span class="fw-bold text-dark fs-6 mb-0">' . $fullName . '</span>';
        $html .= '<div class="d-flex flex-column mt-1">';
        if (!empty($u['staff_number'])) {
            $html .= '<small class="text-muted font-monospace opacity-75" style="font-size: 0.7rem; letter-spacing: 0.5px;">' . InputHelper::sanitizeChar($u['staff_number']) . '</small>';
        }
        if (!empty($u['identity_number'])) {
            $html .= '<small class="text-muted opacity-50" style="font-size: 0.65rem;">TC: ' . InputHelper::sanitizeChar($u['identity_number']) . '</small>';
        }
        $html .= '</div>';
        
        if ($u['membership_status'] == 1) {
            $html .= '<div class="mt-2"><span class="badge rounded-pill bg-warning-subtle text-warning border border-warning-subtle px-2 py-1 fw-medium" style="font-size: 0.7rem;"><i class="bi bi-person-fill-exclamation me-1"></i> Üyelik Bekliyor</span></div>';
        } elseif ($u['membership_status'] == 2) {
            $html .= '<div class="mt-2"><span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-2 py-1 fw-medium" style="font-size: 0.7rem;"><i class="bi bi-patch-check-fill me-1"></i> Kitap Alabilir</span></div>';
        }
        $html .= '</div></td>';
        
        $html .= '<td><div class="d-flex flex-column">';
        $html .= '<span class="text-dark small"><i class="bi bi-envelope me-1 opacity-50"></i>' . InputHelper::sanitizeChar($u['email']) . '</span>';
        if (!empty($u['phone'])) {
            $html .= '<span class="text-muted small mt-1"><i class="bi bi-telephone me-1 opacity-50"></i>' . InputHelper::sanitizeChar($u['phone']) . '</span>';
        }
        $html .= '</div></td>';
        
        $html .= '<td>';
        if ($u['role'] === 'admin') {
            $html .= '<span class="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle px-3 py-2 fw-medium"><i class="bi bi-shield-lock me-1"></i> Yönetici</span>';
        } else {
            $html .= '<span class="badge rounded-pill bg-info-subtle text-info border border-info-subtle px-3 py-2 fw-medium"><i class="bi bi-person-gear me-1"></i> Personel</span>';
        }
        $html .= '</td>';
        
        $html .= '<td><span class="text-secondary small fw-medium">' . date('d.m.Y', strtotime($u['created_at'])) . '</span></td>';
        
        $html .= '<td class="text-end pe-4"><div class="d-flex justify-content-end gap-1">';
        
        if ($u['membership_status'] == 1) {
            $html .= '<a href="' . $approveUrl . '" class="btn btn-sm btn-light border-0 text-success hover-bg-success-subtle rounded-pill px-3 ajax-confirm" data-confirm-title="Üyelik Onayı" data-confirm-text="Bu personelin üyelik başvurusunu onaylamak istediğinize emin misiniz?" data-confirm-button="Evet, onayla!" data-bs-toggle="tooltip" title="Üyeliği Onayla"><i class="bi bi-check-lg fs-6"></i></a>';
            $html .= '<a href="' . $rejectUrl . '" class="btn btn-sm btn-light border-0 text-danger hover-bg-danger-subtle rounded-pill px-3 ajax-confirm" data-confirm-title="Başvuru Reddi" data-confirm-text="Bu personelin üyelik başvurusunu reddetmek istediğinize emin misiniz?" data-confirm-button="Evet, reddet!" data-confirm-icon="warning" data-bs-toggle="tooltip" title="Başvuruyu Reddet"><i class="bi bi-x-lg fs-6"></i></a>';
        } elseif ($u['membership_status'] == 2) {
            $html .= '<a href="' . $revokeUrl . '" class="btn btn-sm btn-light border-0 text-warning hover-bg-warning-subtle rounded-pill px-3 ajax-confirm" data-confirm-title="Yetki İptali" data-confirm-text="Bu personelin kitap alma yetkisini iptal etmek istediğinize emin misiniz?" data-confirm-button="Evet, iptal et!" data-confirm-icon="warning" data-bs-toggle="tooltip" title="Yetkiyi İptal Et (Üyeliği Sil)"><i class="bi bi-person-x fs-6"></i></a>';
        }
        
        $html .= '<a href="' . $historyUrl . '" class="btn btn-sm btn-light border-0 text-info hover-bg-info-subtle rounded-pill px-3" data-bs-toggle="tooltip" title="Geçmişi Gör"><i class="bi bi-clock-history fs-6"></i></a>';
        $html .= '<a href="' . $editUrl . '" class="btn btn-sm btn-light border-0 text-primary hover-bg-primary-subtle rounded-pill px-3 ajax-modal" data-modal-title="Çalışan Düzenle" data-bs-toggle="tooltip" title="Düzenle"><i class="bi bi-pencil-square fs-6"></i></a>';
        
        if ($u['id'] != $_SESSION['user_id']) {
            $html .= '<a href="' . $deleteUrl . '" class="btn btn-sm btn-light border-0 text-danger hover-bg-danger-subtle rounded-pill px-3 ajax-delete" data-bs-toggle="tooltip" title="Sil"><i class="bi bi-trash fs-6"></i></a>';
        } else {
            $html .= '<button class="btn btn-sm btn-light border-0 text-secondary rounded-pill px-3" disabled title="Kendinizi silemezsiniz"><i class="bi bi-shield-x fs-6"></i></button>';
        }
        
        $html .= '</div></td></tr>';
        
        return $html;
    }
}
?>