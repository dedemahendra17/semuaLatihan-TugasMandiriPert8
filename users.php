<?php
require_once __DIR__ . '/database.php';

class user extends database {
    public function __construct() {
        parent::__construct();
    }

    public function getALLusers() {
        $result = $this->conn->query("SELECT * FROM users");
        while ($row = $result->fetch_assoc()) {

            echo "ID: " . htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8')
            . " - Name: " . htmlspecialchars($row['nama'], ENT_QUOTES, 'UTF-8')
            . " - Email: " . htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8')
            . " - Role: " . htmlspecialchars($row['role'], ENT_QUOTES, 'UTF-8')
            . " - <a href='edit_user.php?id=" . (int)$row['id'] . "'>Edit</a>";

            echo "
            <form method='POST' action='hapus_user.php'
                onsubmit=\"return confirm('Yakin ingin menghapus pengguna ini?');\">
                <input type='hidden' name='id' value='" . (int)$row['id'] . "'>
                <button type='submit'>Hapus</button>
            </form>
            <br>";

        }
    }

    public function createUser($nama, $email, $password, $role = 'viewer') {
        $daftarRole = ['admin', 'editor', 'viewer'];
        if (!in_array($role, $daftarRole, true)) {
            return false;
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare("INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nama, $email, $hashedPassword, $role);
        $stmt->execute();
        $insertId = $this->conn->insert_id;
        $stmt->close();
        return $insertId;
    }

    public function login($email, $password) {
        $stmt = $this->conn->prepare("SELECT id, nama, email, password, role FROM users WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }

    public function incrementLoginCount($userId) {
    $stmt = $this->conn->prepare(
        "UPDATE users SET login_count = login_count + 1 WHERE id = ?"
    );

    $stmt->bind_param("i", $userId);
    $success = $stmt->execute();
    $stmt->close();

    return $success;
}

public function getLoginCount($userId) {
    $stmt = $this->conn->prepare(
        "SELECT login_count FROM users WHERE id = ?"
    );

    $stmt->bind_param("i", $userId);
    $stmt->execute();

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    $stmt->close();

    return $user ? (int)$user['login_count'] : 0;
}


public function updateUser($id, $nama, $email, $role, $password = '') {
    $daftarRole = ['admin', 'editor', 'viewer'];

    if (!in_array($role, $daftarRole, true)) {
        return false;
    }

    if ($password !== '') {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->conn->prepare(
            "UPDATE users SET nama = ?, email = ?, role = ?, password = ? WHERE id = ?"
        );

        $stmt->bind_param(
            "ssssi",
            $nama,
            $email,
            $role,
            $hashedPassword,
            $id
        );
    } else {
        $stmt = $this->conn->prepare(
            "UPDATE users SET nama = ?, email = ?, role = ? WHERE id = ?"
        );

        $stmt->bind_param(
            "sssi",
            $nama,
            $email,
            $role,
            $id
        );
    }

    $success = $stmt->execute();
    $stmt->close();

    return $success;
}

public function getUserById($id) {
    $stmt = $this->conn->prepare(
        "SELECT id, nama, email, role FROM users WHERE id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();
    $data = $result->fetch_assoc();

    $stmt->close();

    return $data;
}


public function deleteUser($id) {
    $stmt = $this->conn->prepare(
        "DELETE FROM users WHERE id = ?"
    );

    $stmt->bind_param("i", $id);

    $success = $stmt->execute();

    $stmt->close();

    return $success;
}

}
?>
