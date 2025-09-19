<?php
// Session configuration (must be before session_start)
ini_set('session.cookie_lifetime', 86400); // 24 hours
ini_set('session.gc_maxlifetime', 86400);

session_start();
require_once __DIR__ . '/../controllers/TransactionController.php';

// Set JSON content type
header('Content-Type: application/json');

// Enable CORS if needed
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, PUT, DELETE, OPTIONS');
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
    $transaction_controller = new TransactionController();
    $action = $_GET['action'] ?? '';
    $user_id = $_SESSION['user_id'];
    
    switch ($action) {
        case 'list':
            if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                throw new Exception('Método não permitido');
            }
            
            // Build filters from query parameters
            $filters = [];
            if (!empty($_GET['account_id'])) {
                $filters['account_id'] = intval($_GET['account_id']);
            }
            if (!empty($_GET['category_id'])) {
                $filters['category_id'] = intval($_GET['category_id']);
            }
            if (!empty($_GET['type'])) {
                $filters['type'] = $_GET['type'];
            }
            if (!empty($_GET['date_from'])) {
                $filters['date_from'] = $_GET['date_from'];
            }
            if (!empty($_GET['date_to'])) {
                $filters['date_to'] = $_GET['date_to'];
            }
            
            $transactions = $transaction_controller->getTransactions($user_id, $filters);
            
            echo json_encode([
                'success' => true,
                'data' => $transactions
            ]);
            break;
            
        case 'create':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                throw new Exception('Método não permitido');
            }
            
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input) {
                throw new Exception('Dados inválidos');
            }
            
            // Add user_id to data
            $input['user_id'] = $user_id;
            
            // Validate required fields
            $required_fields = ['account_id', 'category_id', 'type', 'amount', 'description', 'transaction_date'];
            foreach ($required_fields as $field) {
                if (!isset($input[$field]) || $input[$field] === '') {
                    throw new Exception("Campo {$field} é obrigatório");
                }
            }
            
            // Validate numeric fields
            $input['account_id'] = intval($input['account_id']);
            $input['category_id'] = intval($input['category_id']);
            $input['amount'] = floatval($input['amount']);
            
            if ($input['account_id'] <= 0) {
                throw new Exception('Conta inválida');
            }
            
            if ($input['category_id'] <= 0) {
                throw new Exception('Categoria inválida');
            }
            
            if ($input['amount'] <= 0) {
                throw new Exception('Valor deve ser maior que zero');
            }
            
            // Validate type
            if (!in_array($input['type'], ['income', 'expense'])) {
                throw new Exception('Tipo de transação inválido');
            }
            
            // Validate date
            if (!DateTime::createFromFormat('Y-m-d', $input['transaction_date'])) {
                throw new Exception('Data inválida');
            }
            
            $result = $transaction_controller->createTransaction($input);
            echo json_encode($result);
            break;
            
        case 'update':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                throw new Exception('Método não permitido');
            }
            
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input || !isset($input['id'])) {
                throw new Exception('ID da transação é obrigatório');
            }
            
            $transaction_id = intval($input['id']);
            unset($input['id'], $input['user_id']); // Remove id and user_id from update data
            
            // Validate numeric fields if present
            if (isset($input['account_id'])) {
                $input['account_id'] = intval($input['account_id']);
            }
            if (isset($input['category_id'])) {
                $input['category_id'] = intval($input['category_id']);
            }
            if (isset($input['amount'])) {
                $input['amount'] = floatval($input['amount']);
                if ($input['amount'] <= 0) {
                    throw new Exception('Valor deve ser maior que zero');
                }
            }
            
            // Validate type if present
            if (isset($input['type']) && !in_array($input['type'], ['income', 'expense'])) {
                throw new Exception('Tipo de transação inválido');
            }
            
            // Validate date if present
            if (isset($input['transaction_date']) && !DateTime::createFromFormat('Y-m-d', $input['transaction_date'])) {
                throw new Exception('Data inválida');
            }
            
            $result = $transaction_controller->updateTransaction($transaction_id, $input, $user_id);
            echo json_encode($result);
            break;
            
        case 'delete':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                throw new Exception('Método não permitido');
            }
            
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input || !isset($input['id'])) {
                throw new Exception('ID da transação é obrigatório');
            }
            
            $transaction_id = intval($input['id']);
            
            if ($transaction_id <= 0) {
                throw new Exception('ID inválido');
            }
            
            $result = $transaction_controller->deleteTransaction($transaction_id, $user_id);
            echo json_encode($result);
            break;
            
        case 'get':
            if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                throw new Exception('Método não permitido');
            }
            
            $transaction_id = intval($_GET['id'] ?? 0);
            
            if ($transaction_id <= 0) {
                throw new Exception('ID da transação é obrigatório');
            }
            
            require_once '../models/Transaction.php';
            $transaction_model = new Transaction();
            $transaction = $transaction_model->getTransactionById($transaction_id, $user_id);
            
            if (!$transaction) {
                throw new Exception('Transação não encontrada');
            }
            
            echo json_encode([
                'success' => true,
                'data' => $transaction
            ]);
            break;
            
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
?>
