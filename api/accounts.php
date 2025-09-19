<?php
// Session configuration (must be before session_start)
ini_set('session.cookie_lifetime', 86400); // 24 hours
ini_set('session.gc_maxlifetime', 86400);

session_start();
require_once __DIR__ . '/../controllers/AccountController.php';

// Set JSON content type
header('Content-Type: application/json');

// Enable CORS if needed
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Prevent caching
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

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
    $account_controller = new AccountController();
    $action = $_GET['action'] ?? '';
    $user_id = $_SESSION['user_id'];
    
    switch ($action) {
        case 'list':
            if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                throw new Exception('Método não permitido');
            }
            
            $accounts = $account_controller->getAccounts($user_id);
            
            echo json_encode([
                'success' => true,
                'data' => $accounts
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
            $required_fields = ['name', 'type'];
            foreach ($required_fields as $field) {
                if (!isset($input[$field]) || $input[$field] === '') {
                    throw new Exception("Campo {$field} é obrigatório");
                }
            }
            
            // Validate and clean data
            $input['name'] = trim($input['name']);
            $input['description'] = trim($input['description'] ?? '');
            $input['initial_balance'] = isset($input['initial_balance']) ? floatval($input['initial_balance']) : 0.00;
            
            // Validate account type
            $valid_types = ['checking', 'savings', 'credit_card', 'digital_wallet', 'cash'];
            if (!in_array($input['type'], $valid_types)) {
                throw new Exception('Tipo de conta inválido');
            }
            
            if (empty($input['name'])) {
                throw new Exception('Nome da conta é obrigatório');
            }
            
            $result = $account_controller->createAccount($input);
            echo json_encode($result);
            break;
            
        case 'update':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                throw new Exception('Método não permitido');
            }
            
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input || !isset($input['id'])) {
                throw new Exception('ID da conta é obrigatório');
            }
            
            $account_id = intval($input['id']);
            unset($input['id'], $input['user_id']); // Remove id and user_id from update data
            
            // Validate fields if present
            if (isset($input['name'])) {
                $input['name'] = trim($input['name']);
                if (empty($input['name'])) {
                    throw new Exception('Nome da conta é obrigatório');
                }
            }
            
            if (isset($input['type'])) {
                $valid_types = ['checking', 'savings', 'credit_card', 'digital_wallet', 'cash'];
                if (!in_array($input['type'], $valid_types)) {
                    throw new Exception('Tipo de conta inválido');
                }
            }
            
            
            if (isset($input['description'])) {
                $input['description'] = trim($input['description']);
            }
            
            $result = $account_controller->updateAccount($account_id, $input, $user_id);
            echo json_encode($result);
            break;
            
        case 'delete':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                throw new Exception('Método não permitido');
            }
            
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input || !isset($input['id'])) {
                throw new Exception('ID da conta é obrigatório');
            }
            
            $account_id = intval($input['id']);
            
            if ($account_id <= 0) {
                throw new Exception('ID inválido');
            }
            
            $result = $account_controller->deleteAccount($account_id, $user_id);
            echo json_encode($result);
            break;
            
        case 'get':
            if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                throw new Exception('Método não permitido');
            }
            
            $account_id = intval($_GET['id'] ?? 0);
            
            if ($account_id <= 0) {
                throw new Exception('ID da conta é obrigatório');
            }
            
            require_once '../models/Account.php';
            $account_model = new Account();
            $account = $account_model->getAccountById($account_id, $user_id);
            
            if (!$account) {
                throw new Exception('Conta não encontrada');
            }
            
            echo json_encode([
                'success' => true,
                'data' => $account
            ]);
            break;
            
        case 'balance':
            if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                throw new Exception('Método não permitido');
            }
            
            $account_id = intval($_GET['id'] ?? 0);
            
            if ($account_id <= 0) {
                throw new Exception('ID da conta é obrigatório');
            }
            
            $balance = $account_controller->getAccountBalance($account_id, $user_id);
            
            echo json_encode([
                'success' => true,
                'data' => [
                    'account_id' => $account_id,
                    'balance' => $balance
                ]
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
