<?php
require_once 'models/Log.php';

class MemberDashboardController {
    private $pdo;
    private $logModel;

    public function __construct($pdo) {
        $this->logModel = new Log($pdo);
        if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'member') {
            $_SESSION['error'] = "Bu sayfayı görüntülemek için üye girişi yapmalısınız.";
            header("Location: " . BASE_URL . "auth/login");
            exit;
        }
        $this->pdo = $pdo;
    }

    public function index() {
        $member_id = $_SESSION['user_id'];

        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM loans WHERE member_id = ? AND return_date IS NULL");
        $stmt->execute([$member_id]);
        $active_loans = $stmt->fetchColumn();
        
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM loans WHERE member_id = ? AND return_date IS NULL AND due_date < CURDATE()");
        $stmt->execute([$member_id]);
        $overdue_count = $stmt->fetchColumn();

        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM loans WHERE member_id = ? AND return_date IS NOT NULL");
        $stmt->execute([$member_id]);
        $total_read = $stmt->fetchColumn();

        $stmt = $this->pdo->prepare("
            SELECT COALESCE(SUM(p.amount), 0) 
            FROM penalties p 
            JOIN loans l ON p.loan_id = l.id 
            WHERE l.member_id = ? AND p.is_paid = 0
        ");
        $stmt->execute([$member_id]);
        $unpaid_penalty = $stmt->fetchColumn();

        $announcements = $this->pdo->query("
            SELECT a.*, CONCAT(u.first_name, ' ', u.last_name) as user_name 
            FROM announcements a 
            LEFT JOIN users u ON a.user_id = u.id 
            ORDER BY a.created_at DESC 
            LIMIT 5
        ")->fetchAll();

        $pageTitle = "Anasayfa";
        require 'views/layouts/header.php';
        require 'views/layouts/member_sidebar.php';
        require 'views/member_dashboard/index.php';
        require 'views/layouts/footer.php';
    }
}
?>