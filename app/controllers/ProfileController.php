<?php
require_once 'models/Log.php';
require_once 'models/User.php';

class ProfileController {
    private $userModel;
    private $logModel;

    public function __construct($pdo) {
        if (!SessionHelper::get('user_id') || SessionHelper::get('user_type') !== 'staff') {
            header("Location: " . BASE_URL . "auth/login");
            exit;
        }
        $this->userModel = new User($pdo);
        $this->logModel = new Log($pdo);
    }

    public function index() {
        $userId = SessionHelper::get('user_id');
        $user = $this->userModel->getById($userId);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';

            if (!CsrfHelper::validate($_POST['csrf_token'] ?? '')) {
                $errorMsg = "Geçersiz veya süresi dolmuş form isteği (CSRF). Lütfen sayfayı yenileyip tekrar deneyin.";
                if (IS_AJAX) { jsonResponse('error', $errorMsg); }
                die($errorMsg);
            }
            $_POST = InputHelper::sanitizePost($_POST, ['password']);

            $email = trim($_POST['email'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $password = $_POST['password'] ?? '';
            $firstName = trim($_POST['first_name'] ?? $user['first_name']);
            $lastName = trim($_POST['last_name'] ?? $user['last_name']);
            $identityNumber = trim($_POST['identity_number'] ?? $user['identity_number']);
            $staffNumber = trim($_POST['staff_number'] ?? $user['staff_number']);
            $birthDate = $_POST['birth_date'] ?? $user['birth_date'];
            $role = $_POST['role'] ?? $user['role'];

            if (!empty($email)) {
                if ($this->userModel->emailExists($email, $userId)) {
                    $error = "Bu e-posta adresi zaten kullanılıyor.";
                } else {
                    $this->userModel->update(
                        $userId,
                        $identityNumber,
                        $firstName,
                        $lastName,
                        $email,
                        $phone,
                        $birthDate,
                        $password,
                        $role,
                        $staffNumber
                    );
                    
                    $msg = "İletişim ve güvenlik bilgileriniz başarıyla güncellendi.";
                    $logDetail = sprintf("Kişisel iletişim/güvenlik bilgilerini güncelledi. [İşlemi Yapan: %s]", $_SESSION['user_name'] ?? 'Kullanıcı');
                    $this->logModel->add($userId, 'Hesap İşlemi', $logDetail);

                    if (IS_AJAX) {
                        jsonResponse('success', $msg, BASE_URL . "profile");
                    }

                    SessionHelper::set('success', $msg);
                    header("Location: " . BASE_URL . "profile");
                    exit;
                }
            } else {
                $error = "E-posta alanı boş bırakılamaz.";
            }

            if (IS_AJAX && isset($error)) {
                jsonResponse('error', $error);
            } else if (isset($error)) {
                SessionHelper::set('error', $error);
            }
        }
        
        $pageTitle = "Profilim / Kütüphane Kartı";
        require 'views/layouts/header.php';
        require 'views/layouts/sidebar.php';
        require 'views/profile/index.php';
        require 'views/layouts/footer.php';
    }

    public function apply_membership() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';

            if (!CsrfHelper::validate($_POST['csrf_token'] ?? '')) {
                $errorMsg = "Geçersiz veya süresi dolmuş form isteği (CSRF).";
                if ($isAjax) {
                    echo json_encode(['status' => 'error', 'message' => $errorMsg]);
                    exit;
                }
                die($errorMsg);
            }
            $_POST = InputHelper::sanitizePost($_POST);
            $userId = SessionHelper::get('user_id');
            $user = $this->userModel->getById($userId);

            if ($user && ($user['membership_status'] == 0 || $user['membership_status'] == 3)) {
                $this->userModel->updateMembershipStatus($userId, 1);
                $logDetail = sprintf("Kitap alma yetkisi (Üyelik) için sisteme yeni başvuru yapıldı. [İşlemi Yapan: %s]", $_SESSION['user_name'] ?? 'Kullanıcı');
                $this->logModel->add($userId, 'Üyelik İşlemi', $logDetail);
                
                $msg = "Başvurunuz alındı. Yönetici onayından sonra bilgilendirileceksiniz.";
                if ($isAjax) {
                    echo json_encode(['status' => 'success', 'message' => $msg, 'redirect' => BASE_URL . "profile"]);
                    exit;
                }
                SessionHelper::set('success', $msg);
            }
        }
        header("Location: " . BASE_URL . "profile");
        exit;
    }

    public function force_password_change() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';

            if (!CsrfHelper::validate($_POST['csrf_token'] ?? '')) {
                $errorMsg = "Geçersiz veya süresi dolmuş form isteği (CSRF).";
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
                $error = "Tüm alanları doldurunuz.";
            } elseif ($password !== $password_confirm) {
                $error = "Şifreler eşleşmiyor.";
            } elseif (strlen($password) < 6) {
                $error = "Şifreniz en az 6 karakter olmalıdır.";
            } else {
                $userId = SessionHelper::get('user_id');
                $this->userModel->updatePasswordAndFirstLogin($userId, $password);
                
                $logDetail = sprintf("Personel, sisteme ilk giriş şifresini başarıyla değiştirdi. [İşlemi Yapan: %s]", $_SESSION['user_name'] ?? 'Kullanıcı');
                $this->logModel->add($userId, 'Hesap İşlemi', $logDetail);
                
                $msg = "Şifreniz başarıyla oluşturuldu. Sisteme hoş geldiniz.";
                if ($isAjax) {
                    echo json_encode(['status' => 'success', 'message' => $msg, 'redirect' => BASE_URL . "dashboard"]);
                    exit;
                }
                SessionHelper::set('success', $msg);
                header("Location: " . BASE_URL . "dashboard");
                exit;
            }

            if ($isAjax && isset($error)) {
                echo json_encode(['status' => 'error', 'message' => $error]);
                exit;
            }
        }

        $pageTitle = "Güvenlik: Şifre Belirleme";
        $actionUrl = BASE_URL . "profile/force_password_change";
        $message = "Hesabınızın güvenliği için başlangıç şifrenizi değiştirmeniz gerekmektedir.";
        require 'views/auth/force_password_change.php';
    }
}
?>