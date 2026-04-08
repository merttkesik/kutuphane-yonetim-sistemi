<?php
class Loan {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAll($offset = null, $limit = null) {
        $sql = "
            SELECT l.*, b.title as book_title, CONCAT(m.first_name, ' ', m.last_name) as member_name, m.member_number, CONCAT(u.first_name, ' ', u.last_name) as user_name, u.staff_number as user_staff_number
            FROM loans l
            JOIN books b ON l.book_id = b.id
            JOIN members m ON l.member_id = m.id
            LEFT JOIN users u ON l.user_id = u.id
            ORDER BY FIELD(l.status, 'active', 'returned'), l.created_at DESC
        ";

        if ($limit !== null && $offset !== null) {
            $sql .= " LIMIT " . intval($offset) . ", " . intval($limit);
        }

        return $this->pdo->query($sql)->fetchAll();
    }

    public function countAll() {
        return $this->pdo->query("SELECT COUNT(*) FROM loans")->fetchColumn();
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare("
            SELECT l.*, b.title as book_title, 
                   CONCAT(m.first_name, ' ', m.last_name) as member_name, m.member_number,
                   CONCAT(u.first_name, ' ', u.last_name) as user_name, u.staff_number as user_staff_number
            FROM loans l
            JOIN books b ON l.book_id = b.id
            JOIN members m ON l.member_id = m.id
            LEFT JOIN users u ON l.user_id = u.id
            WHERE l.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getByMemberId($member_id) {
        $stmt = $this->pdo->prepare("
            SELECT l.*, b.title as book_title, CONCAT(u.first_name, ' ', u.last_name) as user_name, u.staff_number as user_staff_number 
            FROM loans l
            JOIN books b ON l.book_id = b.id
            LEFT JOIN users u ON l.user_id = u.id
            WHERE l.member_id = ?
            ORDER BY FIELD(l.status, 'active', 'returned'), l.loan_date DESC
        ");
        $stmt->execute([$member_id]);
        return $stmt->fetchAll();
    }

    public function getByUserId($user_id) {
        $stmt = $this->pdo->prepare("
            SELECT l.*, b.title as book_title, CONCAT(m.first_name, ' ', m.last_name) as member_name, CONCAT(u.first_name, ' ', u.last_name) as user_name, u.staff_number as user_staff_number
            FROM loans l
            JOIN books b ON l.book_id = b.id
            JOIN members m ON l.member_id = m.id
            LEFT JOIN users u ON l.user_id = u.id
            WHERE l.user_id = ?
            ORDER BY l.loan_date DESC
        ");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll();
    }

    public function getByBookId($book_id) {
        $stmt = $this->pdo->prepare("
            SELECT l.*, CONCAT(m.first_name, ' ', m.last_name) as member_name, m.member_number, CONCAT(u.first_name, ' ', u.last_name) as user_name, u.staff_number as user_staff_number
            FROM loans l
            JOIN members m ON l.member_id = m.id
            LEFT JOIN users u ON l.user_id = u.id
            WHERE l.book_id = ?
            ORDER BY FIELD(l.status, 'active', 'returned'), l.loan_date DESC
        ");
        $stmt->execute([$book_id]);
        return $stmt->fetchAll();
    }

    public function create($book_id, $member_id, $user_id, $loan_date, $due_date) {
        try {
            $this->pdo->beginTransaction();

            $stmt = $this->pdo->prepare("SELECT stock FROM books WHERE id = ? FOR UPDATE");
            $stmt->execute([$book_id]);
            $stock = $stmt->fetchColumn();

            if ($stock <= 0) {
                $this->pdo->rollBack();
                return false;
            }

            $stmt = $this->pdo->prepare("INSERT INTO loans (book_id, member_id, user_id, loan_date, due_date, status) VALUES (?, ?, ?, ?, ?, 'active')");
            $stmt->execute([$book_id, $member_id, $user_id, $loan_date, $due_date]);
            $newId = $this->pdo->lastInsertId();
            $stmt = $this->pdo->prepare("UPDATE books SET stock = stock - 1 WHERE id = ?");
            $stmt->execute([$book_id]);

            $this->pdo->commit();
            return $newId;
        } catch (Exception $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            return false;
        }
    }

    public function hasActiveLoanForBook($book_id, $member_id) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM loans WHERE book_id = ? AND member_id = ? AND status = 'active'");
        $stmt->execute([$book_id, $member_id]);
        return $stmt->fetchColumn() > 0;
    }

    public function getActiveLoanCountForBook($book_id) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM loans WHERE book_id = ? AND status = 'active'");
        $stmt->execute([$book_id]);
        return (int)$stmt->fetchColumn();
    }

    public function hasAnyActiveLoan($member_id) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM loans WHERE member_id = ? AND status = 'active'");
        $stmt->execute([$member_id]);
        return $stmt->fetchColumn() > 0;
    }


    public function returnBook($id) {
        try {
            $this->pdo->beginTransaction();

            $stmt = $this->pdo->prepare("SELECT book_id, due_date, status FROM loans WHERE id = ? FOR UPDATE");
            $stmt->execute([$id]);
            $loan = $stmt->fetch();

            if (!$loan || $loan['status'] === 'returned') {
                $this->pdo->rollBack();
                return false;
            }

            $today = date('Y-m-d');
            
            $stmt = $this->pdo->prepare("UPDATE loans SET status = 'returned', return_date = ? WHERE id = ?");
            $stmt->execute([$today, $id]);

            $stmt = $this->pdo->prepare("UPDATE books SET stock = stock + 1 WHERE id = ?");
            $stmt->execute([$loan['book_id']]);

            if (strtotime($today) > strtotime($loan['due_date'])) {
                $stmt = $this->pdo->query("SELECT setting_value FROM settings WHERE setting_key = 'daily_penalty_amount'");
                $dailyPenalty = (float) $stmt->fetchColumn();

                $days_late = floor((strtotime($today) - strtotime($loan['due_date'])) / (60 * 60 * 24));
                $penalty_amount = $days_late * $dailyPenalty;

                if ($penalty_amount > 0) {
                    $stmt = $this->pdo->prepare("INSERT INTO penalties (loan_id, amount) VALUES (?, ?)");
                    $stmt->execute([$id, $penalty_amount]);
                }
            }

            $this->pdo->commit();
            return true;
        } catch (Exception $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            return false;
        }
    }
}
?>