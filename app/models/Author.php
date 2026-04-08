<?php
class Author {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAll() {
        return $this->pdo->query("SELECT *, CONCAT(first_name, ' ', last_name) as name FROM authors ORDER BY last_name ASC, first_name ASC")->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT *, CONCAT(first_name, ' ', last_name) as name FROM authors WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($firstName, $lastName, $bio) {
        $stmt = $this->pdo->prepare("INSERT INTO authors (first_name, last_name, bio) VALUES (?, ?, ?)");
        return $stmt->execute([$firstName, $lastName, $bio]);
    }

    public function update($id, $firstName, $lastName, $bio) {
        $stmt = $this->pdo->prepare("UPDATE authors SET first_name = ?, last_name = ?, bio = ? WHERE id = ?");
        return $stmt->execute([$firstName, $lastName, $bio, $id]);
    }

    public function delete($id) {
        $stmtKitap = $this->pdo->prepare("SELECT COUNT(*) FROM books WHERE author_id = ?");
        $stmtKitap->execute([$id]);
        if ($stmtKitap->fetchColumn() > 0) {
            return false;
        }
        
        $stmt = $this->pdo->prepare("DELETE FROM authors WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
?>