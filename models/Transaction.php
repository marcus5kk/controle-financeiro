<?php
require_once __DIR__ . '/../config/database.php';

class Transaction {
    private $conn;
    private $table_name = "transactions";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function createTransaction($data) {
        // Check database driver for compatibility
        $database = new Database();
        
        if ($database->getDriver() === 'pgsql') {
            $query = "INSERT INTO " . $this->table_name . " 
                      (user_id, account_id, category_id, type, amount, description, transaction_date, created_at) 
                      VALUES (?, ?, ?, ?, ?, ?, ?, CURRENT_TIMESTAMP)";
        } else {
            $query = "INSERT INTO " . $this->table_name . " 
                      (user_id, account_id, category_id, type, amount, description, transaction_date, created_at) 
                      VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";
        }
        
        $stmt = $this->conn->prepare($query);
        
        if ($stmt->execute([
            $data['user_id'],
            $data['account_id'],
            $data['category_id'],
            $data['type'],
            $data['amount'],
            $data['description'],
            $data['transaction_date']
        ])) {
            return $this->conn->lastInsertId();
        }
        
        return false;
    }

    public function getTransactions($user_id, $filters = []) {
        $where_conditions = ["t.user_id = ?"];
        $params = [$user_id];
        
        if (!empty($filters['account_id'])) {
            $where_conditions[] = "t.account_id = ?";
            $params[] = $filters['account_id'];
        }
        
        if (!empty($filters['category_id'])) {
            $where_conditions[] = "t.category_id = ?";
            $params[] = $filters['category_id'];
        }
        
        if (!empty($filters['type'])) {
            $where_conditions[] = "t.type = ?";
            $params[] = $filters['type'];
        }
        
        if (!empty($filters['date_from'])) {
            $where_conditions[] = "t.transaction_date >= ?";
            $params[] = $filters['date_from'];
        }
        
        if (!empty($filters['date_to'])) {
            $where_conditions[] = "t.transaction_date <= ?";
            $params[] = $filters['date_to'];
        }
        
        $query = "SELECT t.*, a.name as account_name, c.name as category_name, c.color as category_color
                  FROM " . $this->table_name . " t
                  JOIN accounts a ON t.account_id = a.id
                  JOIN categories c ON t.category_id = c.id
                  WHERE " . implode(" AND ", $where_conditions) . "
                  ORDER BY t.transaction_date DESC, t.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute($params);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTransactionById($id, $user_id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? AND user_id = ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id, $user_id]);
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateTransaction($id, $data) {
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

    public function deleteTransaction($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$id]);
    }

    public function getMonthlyTotal($user_id, $month, $type) {
        // Check database driver for compatibility
        $database = new Database();
        
        if ($database->getDriver() === 'pgsql') {
            $query = "SELECT COALESCE(SUM(amount), 0) as total 
                      FROM " . $this->table_name . " 
                      WHERE user_id = ? AND type = ? AND TO_CHAR(transaction_date, 'YYYY-MM') = ?";
        } else {
            $query = "SELECT COALESCE(SUM(amount), 0) as total 
                      FROM " . $this->table_name . " 
                      WHERE user_id = ? AND type = ? AND DATE_FORMAT(transaction_date, '%Y-%m') = ?";
        }
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$user_id, $type, $month]);
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }

    public function getRecentTransactions($user_id, $limit = 10) {
        $query = "SELECT t.*, a.name as account_name, c.name as category_name, c.color as category_color
                  FROM " . $this->table_name . " t
                  JOIN accounts a ON t.account_id = a.id
                  JOIN categories c ON t.category_id = c.id
                  WHERE t.user_id = ?
                  ORDER BY t.transaction_date DESC, t.created_at DESC
                  LIMIT ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$user_id, $limit]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getUpcomingBills($user_id) {
        // Check database driver for compatibility
        $database = new Database();
        
        if ($database->getDriver() === 'pgsql') {
            $query = "SELECT t.*, a.name as account_name, c.name as category_name
                      FROM " . $this->table_name . " t
                      JOIN accounts a ON t.account_id = a.id
                      JOIN categories c ON t.category_id = c.id
                      WHERE t.user_id = ? AND t.type = 'expense' AND t.transaction_date > CURRENT_DATE
                      ORDER BY t.transaction_date ASC
                      LIMIT 10";
        } else {
            $query = "SELECT t.*, a.name as account_name, c.name as category_name
                      FROM " . $this->table_name . " t
                      JOIN accounts a ON t.account_id = a.id
                      JOIN categories c ON t.category_id = c.id
                      WHERE t.user_id = ? AND t.type = 'expense' AND t.transaction_date > CURDATE()
                      ORDER BY t.transaction_date ASC
                      LIMIT 10";
        }
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$user_id]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMonthlyChartData($user_id, $year) {
        $months = [];
        for ($i = 1; $i <= 12; $i++) {
            $month = sprintf('%04d-%02d', $year, $i);
            $income = $this->getMonthlyTotal($user_id, $month, 'income');
            $expense = $this->getMonthlyTotal($user_id, $month, 'expense');
            
            $months[] = [
                'month' => $i,
                'month_name' => date('M', mktime(0, 0, 0, $i, 1)),
                'income' => floatval($income),
                'expense' => floatval($expense),
                'balance' => floatval($income) - floatval($expense)
            ];
        }
        
        return $months;
    }
}
?>
