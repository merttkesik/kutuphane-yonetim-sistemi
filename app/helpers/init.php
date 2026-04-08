<?php
date_default_timezone_set('Europe/Istanbul');
require_once __DIR__ . '/SessionHelper.php';
require_once __DIR__ . '/CookieHelper.php';
require_once __DIR__ . '/CsrfHelper.php';
require_once __DIR__ . '/BruteForceHelper.php';
require_once __DIR__ . '/EncryptionHelper.php';
require_once __DIR__ . '/InputHelper.php';

define('IS_AJAX', (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest'));

function jsonResponse($status, $message, $redirect = null, $extraData = []) {
    header('Content-Type: application/json');
    $response = [
        'status' => $status,
        'message' => $message,
        'redirect' => $redirect
    ];
    if (!empty($extraData)) {
        $response = array_merge($response, $extraData);
    }
    echo json_encode($response);
    exit;
}

function translateStatus($status)
{
    $translations = [
        'active' => 'Aktif',
        'completed' => 'Tamamlandı',
        'archived' => 'Arşivlendi',
        'on_hold' => 'Beklemede',
        'todo' => 'Yapılacak',
        'in_progress' => 'Devam Ediyor',
        'done' => 'Tamamlandı',
        'low' => 'Düşük',
        'medium' => 'Orta',
        'high' => 'Yüksek',
        'admin' => 'Yönetici',
        'staff' => 'Personel',
        'member' => 'Üye'
    ];
    return $translations[strtolower($status)] ?? $status;
}
?>