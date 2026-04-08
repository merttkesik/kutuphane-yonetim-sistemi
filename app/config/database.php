<?php
define('BASE_URL', '/');
define('ENCRYPTION_KEY', 'KutuphaneAppSecretKey_2026!#');

$host = 'localhost';
$db   = 'kutuphane_db';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
     $pdo->exec("SET time_zone = '+03:00'");
     $stmt = $pdo->query("SELECT setting_key, setting_value FROM settings");
     $settingsDb = $stmt->fetchAll(PDO::FETCH_ASSOC);
     $globalSettings = [];
     foreach ($settingsDb as $row) {
         $globalSettings[$row['setting_key']] = $row['setting_value'];
     }
     
     define('LIBRARY_NAME', $globalSettings['library_name'] ?? 'Kütüphane Otomasyonu');
     define('DAILY_PENALTY_AMOUNT', (float)($globalSettings['daily_penalty_amount'] ?? 1.0));
     
} catch (\PDOException $e) {
     define('LIBRARY_NAME', 'Kütüphane Otomasyonu');
     define('DAILY_PENALTY_AMOUNT', 1.0);
     die("Veritabanı bağlantı hatası: " . $e->getMessage());
}
?>