<?php
// Session configuration (must be before session_start)
ini_set('session.cookie_lifetime', 86400); // 24 hours
ini_set('session.gc_maxlifetime', 86400);

session_start();
require_once 'config/config.php';
require_once 'config/database.php';

// Teste básico de conexão com o banco (sem exibir erros visualmente)
try {
    $db_test = new Database();
    $conn_test = $db_test->getConnection();
    if (!$conn_test) {
        throw new Exception("Falha na conexão com banco de dados");
    }
} catch (Exception $e) {
    // Log do erro para análise posterior
    error_log("Database connection failed on index.php: " . $e->getMessage());
    
    // Se houver parâmetro debug, mostra erro detalhado
    if (isset($_GET['debug']) && $_GET['debug'] == '1') {
        die("Erro de conexão: " . $e->getMessage() . "<br>Verifique as configurações do banco em config/config.php");
    }
}

// Simple routing
$page = $_GET['page'] ?? 'dashboard';

// Check if user is logged in for protected pages
$protected_pages = ['dashboard', 'transactions', 'categories', 'accounts', 'reports'];
if (in_array($page, $protected_pages) && !isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Redirect to login.php if not logged in and trying to access login page
if ($page === 'login' && !isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Redirect to dashboard if logged in user tries to access login
if ($page === 'login' && isset($_SESSION['user_id'])) {
    header('Location: ?page=dashboard');
    exit;
}

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Controle Financeiro Pessoal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <?php
    if (isset($_SESSION['user_id']) && $page !== 'login') {
        include 'includes/header.php';
    }
    ?>

    <div class="container-fluid">
        <?php
        switch ($page) {
            case 'dashboard':
                include 'views/dashboard.php';
                break;
            case 'transactions':
                include 'views/transactions.php';
                break;
            case 'categories':
                include 'views/categories.php';
                break;
            case 'accounts':
                include 'views/accounts.php';
                break;
            case 'reports':
                include 'views/reports.php';
                break;
            default:
                include 'views/dashboard.php';
        }
        ?>
    </div>

    <?php
    if (isset($_SESSION['user_id']) && $page !== 'login') {
        include 'includes/footer.php';
    }
    ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="assets/js/app.js"></script>
</body>
</html>
