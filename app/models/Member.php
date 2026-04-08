<?php
class Member
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll($offset = null, $limit = null)
    {
        $sql = "SELECT * FROM members ORDER BY created_at DESC";

        if ($limit !== null && $offset !== null) {
            $sql .= " LIMIT " . intval($offset) . ", " . intval($limit);
        }
        return $this->pdo->query($sql)->fetchAll();
    }

    public function countAll()
    {
        return $this->pdo->query("SELECT COUNT(*) FROM members")->fetchColumn();
    }

    public function getById($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM members WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getByIdentityNumber($identity_number)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM members WHERE identity_number = ?");
        $stmt->execute([$identity_number]);
        return $stmt->fetch();
    }

    public function create($identity_number, $first_name, $last_name, $email, $phone, $birth_date, $member_number, $password)
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare("INSERT INTO members (identity_number, first_name, last_name, email, password, phone, birth_date, member_number, first_login) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)");
        return $stmt->execute([$identity_number, $first_name, $last_name, $email, $hash, $phone, $birth_date, $member_number]);
    }

    public function update($id, $identity_number, $first_name, $last_name, $email, $phone, $birth_date, $member_number, $password = '')
    {
        if (!empty($password)) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $this->pdo->prepare("UPDATE members SET identity_number = ?, first_name = ?, last_name = ?, email = ?, password = ?, phone = ?, birth_date = ?, member_number = ? WHERE id = ?");
            return $stmt->execute([$identity_number, $first_name, $last_name, $email, $hash, $phone, $birth_date, $member_number, $id]);
        }
        else {
            $stmt = $this->pdo->prepare("UPDATE members SET identity_number = ?, first_name = ?, last_name = ?, email = ?, phone = ?, birth_date = ?, member_number = ? WHERE id = ?");
            return $stmt->execute([$identity_number, $first_name, $last_name, $email, $phone, $birth_date, $member_number, $id]);
        }
    }

    public function updatePasswordAndFirstLogin($id, $password)
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare("UPDATE members SET password = ?, first_login = 0 WHERE id = ?");
        return $stmt->execute([$hash, $id]);
    }

    public function updateByIdentity($old_identity, $new_identity, $first_name, $last_name, $email, $phone, $birth_date)
    {
        $stmt = $this->pdo->prepare("UPDATE members SET identity_number = ?, first_name = ?, last_name = ?, email = ?, phone = ?, birth_date = ? WHERE identity_number = ?");
        return $stmt->execute([$new_identity, $first_name, $last_name, $email, $phone, $birth_date, $old_identity]);
    }

    public function identityExists($identity_number, $id = null)
    {
        if ($id) {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM members WHERE identity_number = ? AND id != ?");
            $stmt->execute([$identity_number, $id]);
        }
        else {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM members WHERE identity_number = ?");
            $stmt->execute([$identity_number]);
        }
        return $stmt->fetchColumn() > 0;
    }

    public function memberNumberExists($member_number, $id = null)
    {
        if ($id) {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM members WHERE member_number = ? AND id != ?");
            $stmt->execute([$member_number, $id]);
        }
        else {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM members WHERE member_number = ?");
            $stmt->execute([$member_number]);
        }
        return $stmt->fetchColumn() > 0;
    }

    public function delete($id)
    {
        $stmtLoans = $this->pdo->prepare("SELECT COUNT(*) FROM loans WHERE member_id = ? AND status = 'active'");
        $stmtLoans->execute([$id]);
        if ($stmtLoans->fetchColumn() > 0) {
            return false;
        }
        $stmt = $this->pdo->prepare("DELETE FROM members WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function emailExists($email, $id = null)
    {
        if ($id) {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM members WHERE email = ? AND id != ?");
            $stmt->execute([$email, $id]);
        }
        else {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM members WHERE email = ?");
            $stmt->execute([$email]);
        }
        return $stmt->fetchColumn() > 0;
    }

    public function login($email, $password)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM members WHERE email = ?");
        $stmt->execute([$email]);
        $member = $stmt->fetch();

        if ($member && password_verify($password, $member['password'])) {
            return $member;
        }
        return false;
    }

    public function generateMemberNumber()
    {
        do {
            $member_number = (string)mt_rand(10000000, 99999999);
        } while ($this->memberNumberExists($member_number));
        return $member_number;
    }
}
?>