<?php
class EncryptionHelper {
    private static $cipher_method = 'aes-256-cbc';

    private static function getKey() {
        return defined('ENCRYPTION_KEY') ? ENCRYPTION_KEY : 'KutuphaneAppSecretKey_2026!#';
    }

    public static function encryptId($id) {
        $iv_length = openssl_cipher_iv_length(self::$cipher_method);
        $iv = openssl_random_pseudo_bytes($iv_length);
        $encrypted = openssl_encrypt((string)$id, self::$cipher_method, self::getKey(), 0, $iv);
        
        $encoded = base64_encode($iv . $encrypted);
        return str_replace(['+', '/', '='], ['-', '_', ''], $encoded);
    }

    public static function decryptId($encrypted_id) {
        if (empty($encrypted_id)) return false; 
        $b64 = str_replace(['-', '_'], ['+', '/'], $encrypted_id);
        $mod4 = strlen($b64) % 4;

        if ($mod4) {
            $b64 .= substr('====', $mod4);
        }
        
        $decoded = base64_decode($b64, true);
        if ($decoded === false) {
            return false;
        }

        $iv_length = openssl_cipher_iv_length(self::$cipher_method);
        $iv = substr($decoded, 0, $iv_length);
        $encrypted_text = substr($decoded, $iv_length);

        if (strlen($iv) !== $iv_length) {
            return false;
        }

        return openssl_decrypt($encrypted_text, self::$cipher_method, self::getKey(), 0, $iv);
    }
}
?>