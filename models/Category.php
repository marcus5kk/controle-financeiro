<?php
require_once __DIR__ . '/../config/database.php';

class Category {
    private $conn;
    private $table_name = "categories";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function createCategory($data) {
        $query = "INSERT INTO " . $this->table_name . " 
                  (user_id, name, description, color, created_at) 
                  VALUES (?, ?, ?, ?, NOW())";
        
        $stmt = $this->conn->prepare($query);
        
        if ($stmt->execute([
            $data['user_id'],
            $data['name'],
            $data['description'] ?? '',
            $data['color'] ?? '#6c757d'
        ])) {
            return $this->conn->lastInsertId();
        }
        
        return false;
    }

    public function getCategories($user_id) {
        $query = "SELECT * FROM " . $this->table_name . " 
                  WHERE user_id = ? OR user_id IS NULL 
                  ORDER BY name";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$user_id]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCategoryById($id, $user_id) {
        $query = "SELECT * FROM " . $this->table_name . " 
                  WHERE id = ? AND (user_id = ? OR user_id IS NULL)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id, $user_id]);
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateCategory($id, $data) {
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

    public function deleteCategory($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$id]);
    }

    public function categoryExists($name, $user_id) {
        $query = "SELECT id FROM " . $this->table_name . " WHERE name = ? AND user_id = ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$name, $user_id]);
        
        return $stmt->fetch(PDO::FETCH_ASSOC) !== false;
    }

    public function categoryInUse($id) {
        $query = "SELECT COUNT(*) as count FROM transactions WHERE category_id = ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'] > 0;
    }
}
?>
