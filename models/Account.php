<?php
require_once __DIR__ . '/../config/database.php';

class Account {
    private $conn;
    private $table_name = "accounts";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function createAccount($data) {
        // Check database driver for compatibility
        $database = new Database();
        
        if ($database->getDriver() === 'pgsql') {
            $query = "INSERT INTO " . $this->table_name . " 
                      (user_id, name, type, initial_balance, current_balance, description, created_at) 
                      VALUES (?, ?, ?, ?, ?, ?, CURRENT_TIMESTAMP)";
        } else {
            $query = "INSERT INTO " . $this->table_name . " 
                      (user_id, name, type, initial_balance, current_balance, description, created_at) 
                      VALUES (?, ?, ?, ?, ?, ?, NOW())";
        }
        
        $stmt = $this->conn->prepare($query);
        
        if ($stmt->execute([
            $data['user_id'],
            $data['name'],
            $data['type'],
            $data['initial_balance'],
            $data['initial_balance'], // current_balance starts as initial_balance
            $data['description'] ?? ''
        ])) {
            return $this->conn->lastInsertId();
        }
        
        return false;
    }

    public function getAccounts($user_id) {
        // Check database driver for MySQL compatibility
        $database = new Database();
        
        if ($database->getDriver() === 'mysql') {
            $query = "SELECT a.*, 
                             (IFNULL((SELECT SUM(CASE WHEN t.type = 'income' THEN t.amount ELSE -t.amount END)
                                     FROM transactions t WHERE t.account_id = a.id), 0) + a.initial_balance) as calculated_balance
                      FROM " . $this->table_name . " a
                      WHERE a.user_id = ?
                      ORDER BY a.name";
        } else {
            $query = "SELECT a.*, 
                             (COALESCE((SELECT SUM(CASE WHEN t.type = 'income' THEN t.amount ELSE -t.amount END)
                                       FROM transactions t WHERE t.account_id = a.id), 0) + a.initial_balance) as calculated_balance
                      FROM " . $this->table_name . " a
                      WHERE a.user_id = ?
                      ORDER BY a.name";
        }
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$user_id]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAccountById($id, $user_id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? AND user_id = ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id, $user_id]);
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getAccountBalance($id, $user_id) {
        $query = "SELECT a.initial_balance,
                         (SELECT COALESCE(SUM(CASE WHEN t.type = 'income' THEN t.amount ELSE -t.amount END), 0)
                          FROM transactions t WHERE t.account_id = a.id) as transaction_balance
                  FROM " . $this->table_name . " a
                  WHERE a.id = ? AND a.user_id = ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id, $user_id]);
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result) {
            return floatval($result['initial_balance']) + floatval($result['transaction_balance']);
        }
        
        return 0;
    }

    public function getTotalBalance($user_id) {
        // Check database driver for MySQL compatibility
        $database = new Database();
        
        if ($database->getDriver() === 'mysql') {
            $query = "SELECT SUM(a.initial_balance + 
                               IFNULL((SELECT SUM(CASE WHEN t.type = 'income' THEN t.amount ELSE -t.amount END)
                                      FROM transactions t WHERE t.account_id = a.id), 0)) as total_balance
                      FROM " . $this->table_name . " a
                      WHERE a.user_id = ?";
        } else {
            $query = "SELECT SUM(a.initial_balance + 
                               COALESCE((SELECT SUM(CASE WHEN t.type = 'income' THEN t.amount ELSE -t.amount END)
                                        FROM transactions t WHERE t.account_id = a.id), 0)) as total_balance
                      FROM " . $this->table_name . " a
                      WHERE a.user_id = ?";
        }
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$user_id]);
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total_balance'] ?: 0;
    }

    public function getLowBalanceAccounts($user_id, $threshold = 100) {
        // Check database driver for MySQL compatibility
        $database = new Database();
        
        if ($database->getDriver() === 'mysql') {
            // MySQL compatible query using IFNULL instead of COALESCE
            $query = "SELECT a.*, 
                             (a.initial_balance + 
                              IFNULL((SELECT SUM(CASE WHEN t.type = 'income' THEN t.amount ELSE -t.amount END)
                                     FROM transactions t WHERE t.account_id = a.id), 0)) as current_balance
                      FROM " . $this->table_name . " a
                      WHERE a.user_id = ?
                      HAVING (a.initial_balance + 
                             IFNULL((SELECT SUM(CASE WHEN t.type = 'income' THEN t.amount ELSE -t.amount END)
                                    FROM transactions t WHERE t.account_id = a.id), 0)) < ?
                      ORDER BY current_balance ASC";
        } else {
            // PostgreSQL compatible query using COALESCE
            $query = "SELECT a.*, 
                             (a.initial_balance + 
                              COALESCE((SELECT SUM(CASE WHEN t.type = 'income' THEN t.amount ELSE -t.amount END)
                                       FROM transactions t WHERE t.account_id = a.id), 0)) as current_balance
                      FROM " . $this->table_name . " a
                      WHERE a.user_id = ?
                      AND (a.initial_balance + 
                           COALESCE((SELECT SUM(CASE WHEN t.type = 'income' THEN t.amount ELSE -t.amount END)
                                    FROM transactions t WHERE t.account_id = a.id), 0)) < ?
                      ORDER BY (a.initial_balance + 
                               COALESCE((SELECT SUM(CASE WHEN t.type = 'income' THEN t.amount ELSE -t.amount END)
                                        FROM transactions t WHERE t.account_id = a.id), 0)) ASC";
        }
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$user_id, $threshold]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateAccount($id, $data) {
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

    public function deleteAccount($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$id]);
    }

    public function accountHasTransactions($id) {
        $query = "SELECT COUNT(*) as count FROM transactions WHERE account_id = ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'] > 0;
    }
}
?>
