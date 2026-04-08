<?php
class User
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function login($email, $password)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }

    public function getAll($offset = null, $limit = null)
    {
        $sql = "SELECT * FROM users ORDER BY created_at DESC";

        if ($limit !== null && $offset !== null) {
            $sql .= " LIMIT " . intval($offset) . ", " . intval($limit);
        }
        return $this->pdo->query($sql)->fetchAll();
    }

    public function countAll()
    {
        return $this->pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    }

    public function getById($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($identity_number, $first_name, $last_name, $email, $phone, $birth_date, $password, $role, $staff_number)
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare("INSERT INTO users (identity_number, first_name, last_name, email, phone, birth_date, password, role, staff_number) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$identity_number, $first_name, $last_name, $email, $phone, $birth_date, $hash, $role, $staff_number]);
    }

    public function update($id, $identity_number, $first_name, $last_name, $email, $phone, $birth_date, $password, $role, $staff_number = null)
    {
        $oldUser = $this->getById($id);
        $oldIdentity = $oldUser ? $oldUser['identity_number'] : $identity_number;

        if (!empty($password)) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $this->pdo->prepare("UPDATE users SET identity_number = ?, first_name = ?, last_name = ?, email = ?, phone = ?, birth_date = ?, password = ?, role = ?, staff_number = ? WHERE id = ?");
            $result = $stmt->execute([$identity_number, $first_name, $last_name, $email, $phone, $birth_date, $hash, $role, $staff_number ?? '', $id]);
        }
        else {
            $stmt = $this->pdo->prepare("UPDATE users SET identity_number = ?, first_name = ?, last_name = ?, email = ?, phone = ?, birth_date = ?, role = ?, staff_number = ? WHERE id = ?");
            $result = $stmt->execute([$identity_number, $first_name, $last_name, $email, $phone, $birth_date, $role, $staff_number ?? '', $id]);
        }

        if ($result && !empty($oldIdentity)) {
            require_once 'models/Member.php';
            $memberModel = new Member($this->pdo);
            $memberModel->updateByIdentity($oldIdentity, $identity_number, $first_name, $last_name, $email, $phone, $birth_date);
        }

        return $result;
    }

    public function delete($id)
    {
        if ($id == $_SESSION['user_id']) {
            return false;
        }
        $stmt = $this->pdo->prepare("DELETE FROM users WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function emailExists($email, $id = null)
    {
        if ($id) {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ? AND id != ?");
            $stmt->execute([$email, $id]);
        }
        else {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
            $stmt->execute([$email]);
        }
        return $stmt->fetchColumn() > 0;
    }

    public function identityExists($identity_number, $id = null)
    {
        if ($id) {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM users WHERE identity_number = ? AND id != ?");
            $stmt->execute([$identity_number, $id]);
        }
        else {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM users WHERE identity_number = ?");
            $stmt->execute([$identity_number]);
        }
        return $stmt->fetchColumn() > 0;
    }

    public function staffNumberExists($staff_number, $id = null)
    {
        if ($id) {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM users WHERE staff_number = ? AND id != ?");
            $stmt->execute([$staff_number, $id]);
        }
        else {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM users WHERE staff_number = ?");
            $stmt->execute([$staff_number]);
        }
        return $stmt->fetchColumn() > 0;
    }

    public function generateStaffNumber()
    {
        do {
            $staff_number = (string)mt_rand(10000000, 99999999);
        } while ($this->staffNumberExists($staff_number));
        return $staff_number;
    }

    public function updatePasswordAndFirstLogin($id, $newPassword)
    {
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare("UPDATE users SET password = ?, first_login = 0 WHERE id = ?");
        return $stmt->execute([$hash, $id]);
    }

    public function updateMembershipStatus($id, $status)
    {
        $stmt = $this->pdo->prepare("UPDATE users SET membership_status = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }

    public function getPendingMembershipApplications()
    {
        return $this->pdo->query("SELECT * FROM users WHERE membership_status = 1 ORDER BY created_at ASC")->fetchAll();
    }
}
?>