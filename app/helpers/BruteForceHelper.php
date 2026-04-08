<?php
class BruteForceHelper {
    public static function check($pdo, $email, $ip) {
        $stmtClean = $pdo->prepare("DELETE FROM login_attempts WHERE last_attempt < DATE_SUB(NOW(), INTERVAL 15 MINUTE)");
        $stmtClean->execute();

        $stmt = $pdo->prepare("SELECT attempts, last_attempt FROM login_attempts WHERE email = ? AND ip_address = ?");
        $stmt->execute([$email, $ip]);
        $record = $stmt->fetch();

        if ($record && $record['attempts'] >= 5) {
            $lastAttemptTime = strtotime($record['last_attempt']);
            $kalanSureSaniye = 900 - (time() - $lastAttemptTime);
            
            if ($kalanSureSaniye > 0) {
                $kalan_sure = ceil($kalanSureSaniye / 60);
                return [
                    'status' => 'blocked', 
                    'message' => "Çok fazla başarısız deneme. Lütfen {$kalan_sure} dakika sonra tekrar deneyiniz."
                ];
            } else {
                self::resetFailedAttempts($pdo, $email, $ip);
            }
        }

        return ['status' => 'ok'];
    }

    public static function recordFailedAttempt($pdo, $email, $ip) {
        $stmt = $pdo->prepare("SELECT attempts FROM login_attempts WHERE email = ? AND ip_address = ?");
        $stmt->execute([$email, $ip]);
        $record = $stmt->fetch();

        if ($record) {
            $stmtUpdate = $pdo->prepare("UPDATE login_attempts SET attempts = attempts + 1, last_attempt = NOW() WHERE email = ? AND ip_address = ?");
            $stmtUpdate->execute([$email, $ip]);
        } else {
            $stmtInsert = $pdo->prepare("INSERT INTO login_attempts (ip_address, email, attempts, last_attempt) VALUES (?, ?, 1, NOW())");
            $stmtInsert->execute([$ip, $email]);
        }
    }

    public static function resetFailedAttempts($pdo, $email, $ip) {
        $stmt = $pdo->prepare("DELETE FROM login_attempts WHERE email = ? AND ip_address = ?");
        $stmt->execute([$email, $ip]);
    }
}
?>