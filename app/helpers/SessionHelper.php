<?php
class SessionHelper extends SessionHandler
{
    private static $instance = null;
    private static $pdo = null;

    public static function init($pdo = null)
    {
        if (self::$instance === null) {
            self::$instance = new self();
            self::$pdo = $pdo;
            session_set_save_handler(self::$instance, true);

            ini_set('session.use_only_cookies', 1);
            ini_set('session.use_strict_mode', 1);

            $lifetime = 30 * 24 * 60 * 60; // 30 gün
            ini_set('session.gc_maxlifetime', $lifetime);
            ini_set('session.cookie_lifetime', $lifetime);

            $params = [
                'lifetime' => $lifetime,
                'path' => '/',
                'domain' => '',
                'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
                'httponly' => true,
                'samesite' => 'Lax'
            ];

            session_set_cookie_params($params);

            if (session_status() === PHP_SESSION_NONE) {
                @session_start();
            }

            setcookie(session_name(), session_id(), [
                'expires' => time() + $lifetime,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite']
            ]);

            self::sync();
        }
    }

    private static function sync()
    {
        if (self::$pdo === null || !isset($_SESSION['user_id']) || !isset($_SESSION['user_type'])) {
            return;
        }

        $userId = $_SESSION['user_id'];
        $userType = $_SESSION['user_type'];

        try {
            if ($userType === 'staff') {
                $stmt = self::$pdo->prepare("SELECT first_name, last_name, role FROM users WHERE id = ?");
                $stmt->execute([$userId]);
                $user = $stmt->fetch();
                if ($user) {
                    $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
                    $_SESSION['user_role'] = $user['role'];
                }
                else {
                    self::logout();
                }
            }
            else if ($userType === 'member') {
                $stmt = self::$pdo->prepare("SELECT first_name, last_name FROM members WHERE id = ?");
                $stmt->execute([$userId]);
                $member = $stmt->fetch();
                if ($member) {
                    $_SESSION['user_name'] = $member['first_name'] . ' ' . $member['last_name'];
                }
                else {
                    self::logout();
                }
            }
        }
        catch (PDOException $e) {
        }
    }

    public function read($id): string
    {
        $data = parent::read($id);
        if (empty($data))
            return "";

        $decrypted = EncryptionHelper::decryptId($data);
        return $decrypted === false ? "" : $decrypted;
    }

    public function write($id, $data): bool
    {
        if (empty($data))
            return parent::write($id, $data);

        $encrypted = EncryptionHelper::encryptId($data);
        return parent::write($id, $encrypted);
    }

    public static function set($key, $value)
    {
        if (session_status() === PHP_SESSION_NONE)
            self::init();
        $_SESSION[$key] = $value;
    }

    public static function get($key, $default = null)
    {
        if (session_status() === PHP_SESSION_NONE)
            self::init();
        return $_SESSION[$key] ?? $default;
    }

    public static function remove($key)
    {
        if (session_status() === PHP_SESSION_NONE)
            self::init();
        if (isset($_SESSION[$key])) {
            unset($_SESSION[$key]);
        }
    }

    public static function logout()
    {
        if (session_status() === PHP_SESSION_NONE)
            self::init();
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        @session_destroy();
    }
}
?>