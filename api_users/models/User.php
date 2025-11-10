<?php
class User {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // ✅ Create User
    public function create($name, $email, $password) {
        if (empty($name) || empty($email) || empty($password)) {
            return ["status" => "error", "message" => "Data tidak lengkap"];
        }

        $hashed = password_hash($password, PASSWORD_BCRYPT);

        $query = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("sss", $name, $email, $hashed);

        try {
            if ($stmt->execute()) {
                return ["status" => "success", "message" => "User berhasil ditambahkan"];
            } else {
                return ["status" => "error", "message" => "Gagal menambah user"];
            }
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() == 1062) {
                return ["status" => "error", "message" => "Email sudah terdaftar"];
            }
            return ["status" => "error", "message" => $e->getMessage()];
        }
    }

    // ✅ Read All Users
    public function getAll() {
        $query = "SELECT id, name, email FROM users";
        $result = $this->conn->query($query);

        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }

        return ["status" => "success", "data" => $users];
    }

    // ✅ Update User
    public function update($id, $name, $email, $password = null) {
        if (empty($id) || empty($name) || empty($email)) {
            return ["status" => "error", "message" => "Data tidak lengkap"];
        }

        // Cegah duplikat email selain milik sendiri
        $check = $this->conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $check->bind_param("si", $email, $id);
        $check->execute();
        $check->store_result();
        if ($check->num_rows > 0) {
            return ["status" => "error", "message" => "Email sudah digunakan"];
        }

        if ($password) {
            $hashed = password_hash($password, PASSWORD_BCRYPT);
            $query = "UPDATE users SET name=?, email=?, password=? WHERE id=?";
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param("sssi", $name, $email, $hashed, $id);
        } else {
            $query = "UPDATE users SET name=?, email=? WHERE id=?";
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param("ssi", $name, $email, $id);
        }

        if ($stmt->execute()) {
            return ["status" => "success", "message" => "User berhasil diperbarui"];
        } else {
            return ["status" => "error", "message" => "Gagal memperbarui user"];
        }
    }

    // ✅ Delete User
    public function delete($id) {
        $query = "DELETE FROM users WHERE id=?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            return ["status" => "success", "message" => "User dihapus"];
        } else {
            return ["status" => "error", "message" => "Gagal menghapus user"];
        }
    }
}
?>
