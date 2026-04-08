<?php
class Dashboard {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getStats() {
        $stats = [];
        
        $stats['total_books'] = $this->pdo->query("SELECT COUNT(*) FROM books")->fetchColumn();
        $stats['total_members'] = $this->pdo->query("SELECT COUNT(*) FROM members")->fetchColumn();
        $stats['active_loans'] = $this->pdo->query("SELECT COUNT(*) FROM loans WHERE status = 'active'")->fetchColumn();
        $stats['unpaid_penalties'] = $this->pdo->query("SELECT COUNT(*) FROM penalties WHERE is_paid = 0")->fetchColumn();
        $stats['overdue_loans'] = $this->pdo->query("SELECT COUNT(*) FROM loans WHERE status = 'active' AND due_date < CURDATE()")->fetchColumn();

        return $stats;
    }

    public function getRecentLoans() {
        return $this->pdo->query("
            SELECT l.*, b.title as book_title, CONCAT(a.first_name, ' ', a.last_name) as author_name, CONCAT(m.first_name, ' ', m.last_name) as member_name, m.member_number, m.phone as member_phone
            FROM loans l
            JOIN books b ON l.book_id = b.id
            JOIN members m ON l.member_id = m.id
            LEFT JOIN authors a ON b.author_id = a.id
            ORDER BY l.created_at DESC LIMIT 5
        ")->fetchAll();
    }

    public function getOutofStockBooks() {
        return $this->pdo->query("
            SELECT b.*, c.name as category_name, CONCAT(a.first_name, ' ', a.last_name) as author_name 
            FROM books b
            LEFT JOIN categories c ON b.category_id = c.id
            LEFT JOIN authors a ON b.author_id = a.id
            WHERE b.stock = 0 
            ORDER BY b.title ASC
        ")->fetchAll();
    }

    public function getMembersWithPenalties() {
        return $this->pdo->query("
            SELECT CONCAT(m.first_name, ' ', m.last_name) as member_name, m.member_number, COUNT(p.id) as penalty_count, SUM(p.amount) as total_penalty
            FROM members m
            JOIN loans l ON m.id = l.member_id
            JOIN penalties p ON l.id = p.loan_id
            WHERE p.is_paid = 0
            GROUP BY m.id
            ORDER BY total_penalty DESC
        ")->fetchAll();
    }

    public function getOverdueLoans() {
        return $this->pdo->query("
            SELECT l.*, b.title as book_title, CONCAT(m.first_name, ' ', m.last_name) as member_name, m.member_number, DATEDIFF(CURRENT_DATE, l.due_date) as delay_days
            FROM loans l 
            JOIN books b ON l.book_id = b.id 
            JOIN members m ON l.member_id = m.id 
            WHERE l.status = 'active' AND l.due_date < CURRENT_DATE
            ORDER BY delay_days DESC
        ")->fetchAll();
    }
}
?>