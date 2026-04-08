<?php
require_once 'models/Log.php';
require_once 'models/User.php';
require_once 'models/Member.php';

class AuthController
{
    private $userModel;
    private $memberModel;
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
        $this->logModel = new Log($pdo);
        $this->userModel = new User($pdo);
        $this->memberModel = new Member($pdo);
    }

    public function login()
    {
        if (SessionHelper::get('user_id')) {
            header("Location: " . BASE_URL . "dashboard");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';

            if (!CsrfHelper::validate($_POST['csrf_token'] ?? '')) {
                $errorMsg = "Geçersiz veya süresi dolmuş form isteği (CSRF). Lütfen sayfayı yenileyip tekrar deneyin.";
                if (IS_AJAX) { jsonResponse('error', $errorMsg); }
                die($errorMsg);
            }

            $clean_post = InputHelper::sanitizePost($_POST, ['password']);
            $email = trim($clean_post['email'] ?? '');
            $password = $clean_post['password'] ?? '';

            $ip = $_SERVER['REMOTE_ADDR'];
            $bf_check = BruteForceHelper::check($this->pdo, $email, $ip);

            if ($bf_check['status'] === 'blocked') {
                $error = $bf_check['message'];
            }
            else if (empty($email) || empty($password)) {
                $error = "Lütfen tüm alanları doldurun!";
            }
            else {
                $user = $this->userModel->login($email, $password);

                if ($user) {
                    BruteForceHelper::resetFailedAttempts($this->pdo, $email, $ip);
                    CsrfHelper::rotateToken();
                    SessionHelper::set('user_id', $user['id']);
                    SessionHelper::set('user_name', $user['first_name'] . ' ' . $user['last_name']);
                    SessionHelper::set('user_role', $user['role']);
                    SessionHelper::set('user_type', 'staff');

                    $redirect = BASE_URL . "dashboard";
                    if (isset($user['first_login']) && $user['first_login'] == 1) {
                        $redirect = BASE_URL . "profile/force_password_change";
                    }

                    if ($isAjax) {
                        echo json_encode(['status' => 'success', 'message' => '', 'redirect' => $redirect]);
                        exit;
                    }
                    header("Location: " . $redirect);
                    exit;
                }

                $member = $this->memberModel->login($email, $password);
                if ($member) {
                    BruteForceHelper::resetFailedAttempts($this->pdo, $email, $ip);
                    CsrfHelper::rotateToken();
                    SessionHelper::set('user_id', $member['id']);
                    SessionHelper::set('user_name', $member['first_name'] . ' ' . $member['last_name']);
                    SessionHelper::set('user_type', 'member');

                    $redirect = BASE_URL . "member_dashboard";
                    if (isset($member['first_login']) && $member['first_login'] == 1) {
                        $redirect = BASE_URL . "member_profile/force_password_change";
                    }

                    if (IS_AJAX) {
                        jsonResponse('success', '', $redirect);
                    }
                    header("Location: " . $redirect);
                    exit;
                }

                BruteForceHelper::recordFailedAttempt($this->pdo, $email, $ip);
                $error = "E-posta veya şifre hatalı!";
            }

            if (IS_AJAX && isset($error)) {
                jsonResponse('error', $error);
            }
        }

        $pageTitle = "Giriş Yap";
        require 'views/auth/login.php';
    }

    public function logout()
    {
        SessionHelper::logout();
        header("Location: " . BASE_URL . "auth/login");
        exit;
    }
}
?>