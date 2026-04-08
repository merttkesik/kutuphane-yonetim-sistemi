<?php
require_once 'models/Log.php';
require_once 'models/Dashboard.php';
require_once 'models/User.php';

class DashboardController {
    private $dashboardModel;
    private $userModel;
    private $logModel;

    public function __construct($pdo) {
        $this->logModel = new Log($pdo);
        $this->dashboardModel = new Dashboard($pdo);
        $this->userModel = new User($pdo);
    }

    public function index() {
        $stats = $this->dashboardModel->getStats();
        $recentLoans = $this->dashboardModel->getRecentLoans();
        $outOfStockBooks = $this->dashboardModel->getOutofStockBooks();
        $mostPenalizedMembers = $this->dashboardModel->getMembersWithPenalties();
        $overdueLoans = $this->dashboardModel->getOverdueLoans();
        
        $pendingMemberships = [];
        if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin') {
            $pendingMemberships = $this->userModel->getPendingMembershipApplications();
        }

        $pageTitle = "Anasayfa";
        require 'views/layouts/header.php';
        require 'views/layouts/sidebar.php';
        require 'views/dashboard/index.php';
        require 'views/layouts/footer.php';
    }
}
?>