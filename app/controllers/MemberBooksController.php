<?php
require_once 'models/Log.php';

class MemberBooksController {
    private $pdo;
    private $logModel;

    public function __construct($pdo) {
        $this->logModel = new Log($pdo);
        if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'member') {
            header("Location: " . BASE_URL . "auth/login");
            exit;
        }
        $this->pdo = $pdo;
    }

    public function index() {
        $member_id = $_SESSION['user_id'];

        $stmt = $this->pdo->prepare("
            SELECT l.*, b.title, CONCAT(a.first_name, ' ', a.last_name) as author_name, c.name as category_name,
            DATEDIFF(l.due_date, CURDATE()) as days_left
            FROM loans l
            JOIN books b ON l.book_id = b.id
            JOIN authors a ON b.author_id = a.id
            JOIN categories c ON b.category_id = c.id
            WHERE l.member_id = ? AND l.return_date IS NULL
            ORDER BY l.due_date ASC
        ");
        $stmt->execute([$member_id]);
        $active_loans = $stmt->fetchAll();

        $stmt = $this->pdo->prepare("
            SELECT l.*, b.title, CONCAT(a.first_name, ' ', a.last_name) as author_name, c.name as category_name
            FROM loans l
            JOIN books b ON l.book_id = b.id
            JOIN authors a ON b.author_id = a.id
            JOIN categories c ON b.category_id = c.id
            WHERE l.member_id = ? AND l.return_date IS NOT NULL
            ORDER BY l.return_date DESC
        ");
        $stmt->execute([$member_id]);
        $past_loans = $stmt->fetchAll();

        $pageTitle = "Kitaplarım";
        require 'views/layouts/header.php';
        require 'views/layouts/member_sidebar.php';
        require 'views/member_books/index.php';
        require 'views/layouts/footer.php';
    }
}
?>