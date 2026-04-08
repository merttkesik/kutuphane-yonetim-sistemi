<?php
class Book {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAll($offset = null, $limit = null) {
        $sql = "
            SELECT b.*, c.name as category_name, CONCAT(a.first_name, ' ', a.last_name) as author_name 
            FROM books b
            LEFT JOIN categories c ON b.category_id = c.id
            LEFT JOIN authors a ON b.author_id = a.id
            ORDER BY b.created_at DESC
        ";

        if ($limit !== null && $offset !== null) {
            $sql .= " LIMIT " . intval($offset) . ", " . intval($limit);
        }

        return $this->pdo->query($sql)->fetchAll();
    }

    public function countAll() {
        return $this->pdo->query("SELECT COUNT(*) FROM books")->fetchColumn();
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare("
            SELECT b.*, c.name as category_name, CONCAT(a.first_name, ' ', a.last_name) as author_name 
            FROM books b
            LEFT JOIN categories c ON b.category_id = c.id
            LEFT JOIN authors a ON b.author_id = a.id
            WHERE b.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($title, $category_id, $author_id, $isbn, $publish_year, $stock) {
        $stmt = $this->pdo->prepare("INSERT INTO books (title, category_id, author_id, isbn, publish_year, stock) VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$title, $category_id, $author_id, $isbn, $publish_year, $stock]);
    }

    public function update($id, $title, $category_id, $author_id, $isbn, $publish_year, $stock) {
        $stmt = $this->pdo->prepare("UPDATE books SET title = ?, category_id = ?, author_id = ?, isbn = ?, publish_year = ?, stock = ? WHERE id = ?");
        return $stmt->execute([$title, $category_id, $author_id, $isbn, $publish_year, $stock, $id]);
    }

    public function delete($id) {
        $stmtLoans = $this->pdo->prepare("SELECT COUNT(*) FROM loans WHERE book_id = ? AND status = 'active'");
        $stmtLoans->execute([$id]);
        if ($stmtLoans->fetchColumn() > 0) {
            return false;
        }
        $stmt = $this->pdo->prepare("DELETE FROM books WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function isbnExists($isbn, $id = null) {
        if ($id) {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM books WHERE isbn = ? AND id != ?");
            $stmt->execute([$isbn, $id]);
        } else {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM books WHERE isbn = ?");
            $stmt->execute([$isbn]);
        }
        return $stmt->fetchColumn() > 0;
    }
}
?>