<?php
class Announcement
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll($offset = null, $limit = null)
    {
        $sql = "
            SELECT a.*, CONCAT(u.first_name, ' ', u.last_name) as user_name
            FROM announcements a
            LEFT JOIN users u ON a.user_id = u.id
            ORDER BY a.created_at DESC
        ";

        if ($limit !== null && $offset !== null) {
            $sql .= " LIMIT " . intval($offset) . ", " . intval($limit);
        }

        return $this->pdo->query($sql)->fetchAll();
    }

    public function countAll()
    {
        return $this->pdo->query("SELECT COUNT(*) FROM announcements")->fetchColumn();
    }

    public function getById($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM announcements WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($title, $content, $user_id)
    {
        $stmt = $this->pdo->prepare("INSERT INTO announcements (title, content, user_id) VALUES (?, ?, ?)");
        return $stmt->execute([$title, $content, $user_id]);
    }

    public function update($id, $title, $content)
    {
        $stmt = $this->pdo->prepare("UPDATE announcements SET title = ?, content = ? WHERE id = ?");
        return $stmt->execute([$title, $content, $id]);
    }

    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM announcements WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
?>