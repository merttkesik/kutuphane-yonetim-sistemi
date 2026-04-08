<?php
require_once 'models/Log.php';

class LogsController {
    private $logModel;
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
            $_SESSION['error'] = "Bu sayfaya erişim yetkiniz yok.";
            header("Location: " . BASE_URL . "dashboard");
            exit;
        }
        $this->logModel = new Log($pdo);
    }

    public function index() {
        $logs = $this->logModel->getAll();
        $pageTitle = "Log Kayıtları";
        require 'views/layouts/header.php';
        require 'views/layouts/sidebar.php';
        require 'views/logs/index.php';
        require 'views/layouts/footer.php';
    }
}
?>