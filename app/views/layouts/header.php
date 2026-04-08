<?php 
if (defined('IS_AJAX') && IS_AJAX) return; 
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= InputHelper::sanitizeChar($pageTitle ?? 'Panel') ?> - <?= InputHelper::sanitizeChar(LIBRARY_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <meta name="csrf-token" content="<?= CsrfHelper::generateToken() ?>">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        const BASE_URL = '<?= BASE_URL ?>';
        const CSRF_TOKEN = '<?= CsrfHelper::generateToken() ?>';
    </script>
</head>
<body class="bg-light text-body">
<?php 
if (defined('IS_AJAX') && IS_AJAX) {
    require 'views/layouts/alerts.php';
    return;
}
?>
<div class="container-fluid p-0">
    <div class="row g-0">