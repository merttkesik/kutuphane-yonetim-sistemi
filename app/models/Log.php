<?php
class Log {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAll($offset = null, $limit = null) {
        $sql = "
            SELECT l.*, CONCAT(u.first_name, ' ', u.last_name) as user_name, u.staff_number as user_staff_number
            FROM logs l
            LEFT JOIN users u ON l.user_id = u.id
            ORDER BY l.created_at DESC
        ";

        if ($limit !== null && $offset !== null) {
            $sql .= " LIMIT " . intval($offset) . ", " . intval($limit);
        }

        return $this->pdo->query($sql)->fetchAll();
    }

    public function countAll() {
        return $this->pdo->query("SELECT COUNT(*) FROM logs")->fetchColumn();
    }

    public function getByUserId($user_id) {
        $stmt = $this->pdo->prepare("
            SELECT l.*, CONCAT(u.first_name, ' ', u.last_name) as user_name, u.staff_number as user_staff_number
            FROM logs l
            LEFT JOIN users u ON l.user_id = u.id
            WHERE l.user_id = ?
            ORDER BY l.created_at DESC LIMIT 500
        ");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll();
    }

    public function add($user_id, $action, $details) {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        $stmt = $this->pdo->prepare("INSERT INTO logs (user_id, action, details, ip_address) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$user_id, $action, $details, $ip]);
    }
}
?>