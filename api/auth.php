<?php
// Session configuration (must be before session_start)
ini_set('session.cookie_lifetime', 86400); // 24 hours
ini_set('session.gc_maxlifetime', 86400);

// Log de erros habilitado (display_errors desabilitado para produção)
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

session_start();
require_once __DIR__ . '/../controllers/AuthController.php';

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

try {
    $auth_controller = new AuthController();
    $action = $_GET['action'] ?? '';
    
    switch ($action) {
        case 'login':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                throw new Exception('Método não permitido');
            }
            
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input) {
                throw new Exception('Dados inválidos');
            }
            
            $email = filter_var($input['email'] ?? '', FILTER_VALIDATE_EMAIL);
            $password = $input['password'] ?? '';
            
            if (!$email) {
                throw new Exception('Email inválido');
            }
            
            if (empty($password)) {
                throw new Exception('Senha é obrigatória');
            }
            
            $result = $auth_controller->login($email, $password);
            echo json_encode($result);
            break;
            
        case 'register':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                throw new Exception('Método não permitido');
            }
            
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input) {
                throw new Exception('Dados inválidos');
            }
            
            $name = trim($input['name'] ?? '');
            $email = filter_var($input['email'] ?? '', FILTER_VALIDATE_EMAIL);
            $password = $input['password'] ?? '';
            
            if (empty($name)) {
                throw new Exception('Nome é obrigatório');
            }
            
            if (!$email) {
                throw new Exception('Email inválido');
            }
            
            if (strlen($password) < 6) {
                throw new Exception('Senha deve ter pelo menos 6 caracteres');
            }
            
            $result = $auth_controller->register($name, $email, $password);
            echo json_encode($result);
            break;
            
        case 'logout':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                throw new Exception('Método não permitido');
            }
            
            $result = $auth_controller->logout();
            echo json_encode($result);
            break;
            
        case 'check':
            // Check if user is logged in
            $result = [
                'success' => true,
                'logged_in' => isset($_SESSION['user_id']),
                'user' => isset($_SESSION['user_id']) ? [
                    'id' => $_SESSION['user_id'],
                    'name' => $_SESSION['user_name'],
                    'email' => $_SESSION['user_email']
                ] : null
            ];
            echo json_encode($result);
            break;
            
        default:
            throw new Exception('Ação não encontrada');
    }
    
} catch (Exception $e) {
    error_log("Auth Exception: " . $e->getMessage() . " in " . $e->getFile() . " on line " . $e->getLine());
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
} catch (Error $e) {
    error_log("Auth Error: " . $e->getMessage() . " in " . $e->getFile() . " on line " . $e->getLine());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erro interno do servidor'
    ]);
}
?>
