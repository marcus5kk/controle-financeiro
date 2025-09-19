<?php
// Session configuration (must be before session_start)
ini_set('session.cookie_lifetime', 86400); // 24 hours
ini_set('session.gc_maxlifetime', 86400);

session_start();
require_once __DIR__ . '/../controllers/CategoryController.php';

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
    $category_controller = new CategoryController();
    $action = $_GET['action'] ?? '';
    $user_id = $_SESSION['user_id'];
    
    switch ($action) {
        case 'list':
            if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                throw new Exception('Método não permitido');
            }
            
            $categories = $category_controller->getCategories($user_id);
            
            echo json_encode([
                'success' => true,
                'data' => $categories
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
            if (empty($input['name'])) {
                throw new Exception('Nome da categoria é obrigatório');
            }
            
            // Validate and set defaults
            $input['name'] = trim($input['name']);
            $input['description'] = trim($input['description'] ?? '');
            $input['color'] = $input['color'] ?? '#6c757d';
            
            // Validate color format
            if (!preg_match('/^#[0-9A-F]{6}$/i', $input['color'])) {
                throw new Exception('Formato de cor inválido');
            }
            
            $result = $category_controller->createCategory($input);
            echo json_encode($result);
            break;
            
        case 'update':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                throw new Exception('Método não permitido');
            }
            
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input || !isset($input['id'])) {
                throw new Exception('ID da categoria é obrigatório');
            }
            
            $category_id = intval($input['id']);
            unset($input['id'], $input['user_id']); // Remove id and user_id from update data
            
            // Validate fields if present
            if (isset($input['name'])) {
                $input['name'] = trim($input['name']);
                if (empty($input['name'])) {
                    throw new Exception('Nome da categoria é obrigatório');
                }
            }
            
            if (isset($input['description'])) {
                $input['description'] = trim($input['description']);
            }
            
            if (isset($input['color'])) {
                if (!preg_match('/^#[0-9A-F]{6}$/i', $input['color'])) {
                    throw new Exception('Formato de cor inválido');
                }
            }
            
            $result = $category_controller->updateCategory($category_id, $input, $user_id);
            echo json_encode($result);
            break;
            
        case 'delete':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                throw new Exception('Método não permitido');
            }
            
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input || !isset($input['id'])) {
                throw new Exception('ID da categoria é obrigatório');
            }
            
            $category_id = intval($input['id']);
            
            if ($category_id <= 0) {
                throw new Exception('ID inválido');
            }
            
            $result = $category_controller->deleteCategory($category_id, $user_id);
            echo json_encode($result);
            break;
            
        case 'get':
            if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                throw new Exception('Método não permitido');
            }
            
            $category_id = intval($_GET['id'] ?? 0);
            
            if ($category_id <= 0) {
                throw new Exception('ID da categoria é obrigatório');
            }
            
            require_once '../models/Category.php';
            $category_model = new Category();
            $category = $category_model->getCategoryById($category_id, $user_id);
            
            if (!$category) {
                throw new Exception('Categoria não encontrada');
            }
            
            echo json_encode([
                'success' => true,
                'data' => $category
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
