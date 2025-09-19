<?php
// Session configuration (must be before session_start)
ini_set('session.cookie_lifetime', 86400); // 24 hours
ini_set('session.gc_maxlifetime', 86400);

session_start();
require_once __DIR__ . '/../controllers/DashboardController.php';
require_once __DIR__ . '/../models/Transaction.php';
require_once __DIR__ . '/../models/Account.php';
require_once __DIR__ . '/../models/Category.php';

// Set JSON content type
header('Content-Type: application/json');

// Enable CORS if needed
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Check authentication
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode([
        'success' => false,
        'message' => 'Usuário não autenticado'
    ]);
    exit;
}

try {
    $action = $_GET['action'] ?? '';
    $user_id = $_SESSION['user_id'];
    
    switch ($action) {
        case 'generate':
            if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                throw new Exception('Método não permitido');
            }
            
            $year = intval($_GET['year'] ?? date('Y'));
            $type = $_GET['type'] ?? 'monthly';
            
            $report_data = generateReport($user_id, $year, $type);
            
            echo json_encode([
                'success' => true,
                'data' => $report_data
            ]);
            break;
            
        case 'export_sql':
            if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                throw new Exception('Método não permitido');
            }
            
            $sql_content = generateSQLExport($user_id);
            
            // Set headers for file download
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="backup_financeiro_' . date('Y-m-d_H-i-s') . '.sql"');
            header('Content-Length: ' . strlen($sql_content));
            
            echo $sql_content;
            exit;
            
        default:
            throw new Exception('Ação não encontrada');
    }
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
} catch (Error $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erro interno do servidor'
    ]);
}

function generateReport($user_id, $year, $type) {
    switch ($type) {
        case 'monthly':
            return generateMonthlyReport($user_id, $year);
        case 'category':
            return generateCategoryReport($user_id, $year);
        case 'account':
            return generateAccountReport($user_id);
        default:
            throw new Exception('Tipo de relatório inválido');
    }
}

function generateMonthlyReport($user_id, $year) {
    $transaction_model = new Transaction();
    $monthly_data = $transaction_model->getMonthlyChartData($user_id, $year);
    
    $total_income = 0;
    $total_expenses = 0;
    $chart_labels = [];
    $chart_income = [];
    $chart_expenses = [];
    
    foreach ($monthly_data as $month) {
        $total_income += $month['income'];
        $total_expenses += $month['expense'];
        $chart_labels[] = $month['month_name'];
        $chart_income[] = $month['income'];
        $chart_expenses[] = $month['expense'];
    }
    
    return [
        'chart' => [
            'labels' => $chart_labels,
            'income' => $chart_income,
            'expenses' => $chart_expenses
        ],
        'summary' => [
            'total_income' => $total_income,
            'total_expenses' => $total_expenses,
            'net_balance' => $total_income - $total_expenses
        ],
        'details' => array_map(function($month) {
            return [
                'month' => $month['month'],
                'month_name' => $month['month_name'],
                'income' => $month['income'],
                'expenses' => $month['expense'],
                'balance' => $month['balance']
            ];
        }, $monthly_data)
    ];
}

function generateCategoryReport($user_id, $year) {
    require_once '../config/database.php';
    $database = new Database();
    $conn = $database->getConnection();
    
    $query = "SELECT c.id, c.name, c.color, 
                     COUNT(t.id) as transaction_count,
                     SUM(t.amount) as total
              FROM categories c
              JOIN transactions t ON c.id = t.category_id
              WHERE t.user_id = ? AND t.type = 'expense' AND YEAR(t.transaction_date) = ?
              GROUP BY c.id, c.name, c.color
              ORDER BY total DESC";
    
    // Adjust query for PostgreSQL
    if ($database->getDriver() === 'pgsql') {
        $query = "SELECT c.id, c.name, c.color, 
                         COUNT(t.id) as transaction_count,
                         SUM(t.amount) as total
                  FROM categories c
                  JOIN transactions t ON c.id = t.category_id
                  WHERE t.user_id = ? AND t.type = 'expense' AND EXTRACT(YEAR FROM t.transaction_date) = ?
                  GROUP BY c.id, c.name, c.color
                  ORDER BY total DESC";
    }
    
    $stmt = $conn->prepare($query);
    $stmt->execute([$user_id, $year]);
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $chart_labels = [];
    $chart_values = [];
    
    foreach ($categories as $category) {
        $chart_labels[] = $category['name'];
        $chart_values[] = floatval($category['total']);
    }
    
    return [
        'chart' => [
            'labels' => $chart_labels,
            'values' => $chart_values
        ],
        'summary' => [
            'total_categories' => count($categories),
            'total_amount' => array_sum($chart_values)
        ],
        'details' => array_map(function($category) {
            return [
                'id' => intval($category['id']),
                'name' => $category['name'],
                'color' => $category['color'],
                'transaction_count' => intval($category['transaction_count']),
                'total' => floatval($category['total'])
            ];
        }, $categories)
    ];
}

function generateAccountReport($user_id) {
    $account_model = new Account();
    $accounts = $account_model->getAccounts($user_id);
    
    $chart_labels = [];
    $chart_values = [];
    
    foreach ($accounts as $account) {
        $chart_labels[] = $account['name'];
        $chart_values[] = floatval($account['calculated_balance']);
    }
    
    return [
        'chart' => [
            'labels' => $chart_labels,
            'values' => $chart_values
        ],
        'summary' => [
            'total_accounts' => count($accounts),
            'total_balance' => array_sum($chart_values)
        ],
        'details' => array_map(function($account) {
            return [
                'id' => intval($account['id']),
                'name' => $account['name'],
                'type' => $account['type'],
                'initial_balance' => floatval($account['initial_balance']),
                'balance' => floatval($account['calculated_balance'])
            ];
        }, $accounts)
    ];
}

function generateSQLExport($user_id) {
    require_once '../config/database.php';
    $database = new Database();
    $conn = $database->getConnection();
    
    $sql_content = "-- Backup de Dados Financeiros\n";
    $sql_content .= "-- Gerado em: " . date('Y-m-d H:i:s') . "\n";
    $sql_content .= "-- Usuário ID: {$user_id}\n\n";
    
    // Export user data
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user) {
        $sql_content .= "-- Dados do Usuário\n";
        $sql_content .= "INSERT INTO users (id, name, email, password, created_at, updated_at) VALUES (\n";
        $sql_content .= "  {$user['id']},\n";
        $sql_content .= "  " . $conn->quote($user['name']) . ",\n";
        $sql_content .= "  " . $conn->quote($user['email']) . ",\n";
        $sql_content .= "  " . $conn->quote($user['password']) . ",\n";
        $sql_content .= "  " . $conn->quote($user['created_at']) . ",\n";
        $sql_content .= "  " . $conn->quote($user['updated_at']) . "\n";
        $sql_content .= ");\n\n";
    }
    
    // Export accounts
    $stmt = $conn->prepare("SELECT * FROM accounts WHERE user_id = ? ORDER BY id");
    $stmt->execute([$user_id]);
    $accounts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (!empty($accounts)) {
        $sql_content .= "-- Contas\n";
        foreach ($accounts as $account) {
            $sql_content .= "INSERT INTO accounts (id, user_id, name, type, initial_balance, current_balance, description, created_at, updated_at) VALUES (\n";
            $sql_content .= "  {$account['id']},\n";
            $sql_content .= "  {$account['user_id']},\n";
            $sql_content .= "  " . $conn->quote($account['name']) . ",\n";
            $sql_content .= "  " . $conn->quote($account['type']) . ",\n";
            $sql_content .= "  {$account['initial_balance']},\n";
            $sql_content .= "  {$account['current_balance']},\n";
            $sql_content .= "  " . $conn->quote($account['description']) . ",\n";
            $sql_content .= "  " . $conn->quote($account['created_at']) . ",\n";
            $sql_content .= "  " . $conn->quote($account['updated_at']) . "\n";
            $sql_content .= ");\n";
        }
        $sql_content .= "\n";
    }
    
    // Export custom categories
    $stmt = $conn->prepare("SELECT * FROM categories WHERE user_id = ? ORDER BY id");
    $stmt->execute([$user_id]);
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (!empty($categories)) {
        $sql_content .= "-- Categorias Personalizadas\n";
        foreach ($categories as $category) {
            $sql_content .= "INSERT INTO categories (id, user_id, name, description, color, created_at, updated_at) VALUES (\n";
            $sql_content .= "  {$category['id']},\n";
            $sql_content .= "  {$category['user_id']},\n";
            $sql_content .= "  " . $conn->quote($category['name']) . ",\n";
            $sql_content .= "  " . $conn->quote($category['description']) . ",\n";
            $sql_content .= "  " . $conn->quote($category['color']) . ",\n";
            $sql_content .= "  " . $conn->quote($category['created_at']) . ",\n";
            $sql_content .= "  " . $conn->quote($category['updated_at']) . "\n";
            $sql_content .= ");\n";
        }
        $sql_content .= "\n";
    }
    
    // Export transactions
    $stmt = $conn->prepare("SELECT * FROM transactions WHERE user_id = ? ORDER BY transaction_date DESC, id DESC");
    $stmt->execute([$user_id]);
    $transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (!empty($transactions)) {
        $sql_content .= "-- Transações\n";
        foreach ($transactions as $transaction) {
            $sql_content .= "INSERT INTO transactions (id, user_id, account_id, category_id, type, amount, description, transaction_date, created_at, updated_at) VALUES (\n";
            $sql_content .= "  {$transaction['id']},\n";
            $sql_content .= "  {$transaction['user_id']},\n";
            $sql_content .= "  {$transaction['account_id']},\n";
            $sql_content .= "  {$transaction['category_id']},\n";
            $sql_content .= "  " . $conn->quote($transaction['type']) . ",\n";
            $sql_content .= "  {$transaction['amount']},\n";
            $sql_content .= "  " . $conn->quote($transaction['description']) . ",\n";
            $sql_content .= "  " . $conn->quote($transaction['transaction_date']) . ",\n";
            $sql_content .= "  " . $conn->quote($transaction['created_at']) . ",\n";
            $sql_content .= "  " . $conn->quote($transaction['updated_at']) . "\n";
            $sql_content .= ");\n";
        }
    }
    
    $sql_content .= "\n-- Fim do backup\n";
    
    return $sql_content;
}
?>
