<?php
// Database configuration for MySQL (para sua hospedagem)
// IMPORTANTE: Edite essas configurações com os dados do seu provedor
define('DB_HOST', 'localhost'); // Host do seu banco (ex: localhost, ip do servidor, etc)
define('DB_NAME', 'marc4901_finance'); // Nome do banco que você criou
define('DB_USER', 'marc4901_finance'); // Seu usuário do MySQL
define('DB_PASS', 'Ma35881706'); // Sua senha do MySQL
define('DB_PORT', '3306'); // Porta do MySQL (geralmente 3306)

// Application settings
define('APP_NAME', 'Controle Financeiro Pessoal');
define('APP_VERSION', '1.0');

// Timezone
date_default_timezone_set('America/Sao_Paulo');

// Session configuration moved to index.php to avoid warnings

// Error reporting (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
