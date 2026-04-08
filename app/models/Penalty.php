<?php
class Penalty {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAll($offset = null, $limit = null) {
        $sql = "
            SELECT p.*, b.title as book_title, CONCAT(m.first_name, ' ', m.last_name) as member_name, m.member_number as member_number
            FROM penalties p
            JOIN loans l ON p.loan_id = l.id
            JOIN books b ON l.book_id = b.id
            JOIN members m ON l.member_id = m.id
            ORDER BY p.created_at DESC
        ";

        if ($limit !== null && $offset !== null) {
            $sql .= " LIMIT " . intval($offset) . ", " . intval($limit);
        }

        return $this->pdo->query($sql)->fetchAll();
    }

    public function countAll() {
        return $this->pdo->query("SELECT COUNT(*) FROM penalties")->fetchColumn();
    }

    public function getByMemberId($member_id) {
        $stmt = $this->pdo->prepare("
            SELECT p.*, b.title as book_title 
            FROM penalties p
            JOIN loans l ON p.loan_id = l.id
            JOIN books b ON l.book_id = b.id
            WHERE l.member_id = ?
            ORDER BY p.is_paid ASC, p.created_at DESC
        ");
        $stmt->execute([$member_id]);
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare("
            SELECT p.*, b.title as book_title, CONCAT(m.first_name, ' ', m.last_name) as member_name, m.member_number 
            FROM penalties p
            JOIN loans l ON p.loan_id = l.id
            JOIN books b ON l.book_id = b.id
            JOIN members m ON l.member_id = m.id
            WHERE p.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function markAsPaid($id) {
        $stmt = $this->pdo->prepare("UPDATE penalties SET is_paid = 1 WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function hasUnpaidPenalty($member_id) {
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*) FROM penalties p
            JOIN loans l ON p.loan_id = l.id
            WHERE l.member_id = ? AND p.is_paid = 0
        ");
        $stmt->execute([$member_id]);
        return $stmt->fetchColumn() > 0;
    }
}
?>