<?php
require_once __DIR__ . '/../config/database.php';

class User {
    private $conn;
    private $table_name = "users";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function createUser($name, $email, $password) {
        // Check database driver for compatibility
        $database = new Database();
        
        if ($database->getDriver() === 'pgsql') {
            $query = "INSERT INTO " . $this->table_name . " (name, email, password, created_at) VALUES (?, ?, ?, CURRENT_TIMESTAMP)";
        } else {
            $query = "INSERT INTO " . $this->table_name . " (name, email, password, created_at) VALUES (?, ?, ?, NOW())";
        }
        
        $stmt = $this->conn->prepare($query);
        
        if ($stmt->execute([$name, $email, $password])) {
            return $this->conn->lastInsertId();
        }
        
        return false;
    }

    public function getUserByEmail($email) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE email = ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$email]);
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getUserById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateUser($id, $data) {
        $fields = [];
        $values = [];
        
        foreach ($data as $field => $value) {
            $fields[] = $field . " = ?";
            $values[] = $value;
        }
        
        $values[] = $id;
        
        $query = "UPDATE " . $this->table_name . " SET " . implode(", ", $fields) . " WHERE id = ?";
        
        $stmt = $this->conn->prepare($query);
        return $stmt->execute($values);
    }
}
?>
