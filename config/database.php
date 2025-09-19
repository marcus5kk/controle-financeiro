<?php
class Database {
    private $host;
    private $db_name;
    private $username;
    private $password;
    private $port;
    private $driver;
    public $conn;

    public function __construct() {
        // Check if we have environment variables (PostgreSQL for Replit)
        if (getenv('PGHOST') || isset($_ENV['PGHOST'])) {
            $this->driver = 'pgsql';
            $this->host = getenv('PGHOST') ?: $_ENV['PGHOST'] ?: 'localhost';
            $this->db_name = getenv('PGDATABASE') ?: $_ENV['PGDATABASE'] ?: 'financial_control';
            $this->username = getenv('PGUSER') ?: $_ENV['PGUSER'] ?: 'postgres';
            $this->password = getenv('PGPASSWORD') ?: $_ENV['PGPASSWORD'] ?: '';
            $this->port = getenv('PGPORT') ?: $_ENV['PGPORT'] ?: '5432';
        } else {
            // Garantir que o config.php seja carregado antes de usar as constantes
            if (!defined('DB_HOST')) {
                require_once __DIR__ . '/config.php';
            }
            
            // Use MySQL configuration from config.php (for your hosting)
            $this->driver = 'mysql';
            $this->host = defined('DB_HOST') ? DB_HOST : 'localhost';
            $this->db_name = defined('DB_NAME') ? DB_NAME : 'financial_control';
            $this->username = defined('DB_USER') ? DB_USER : 'root';
            $this->password = defined('DB_PASS') ? DB_PASS : '';
            $this->port = defined('DB_PORT') ? DB_PORT : '3306';
        }
    }

    public function getConnection() {
        $this->conn = null;

        try {
            if ($this->driver === 'pgsql') {
                $dsn = "pgsql:host=" . $this->host . ";port=" . $this->port . ";dbname=" . $this->db_name;
            } else {
                $dsn = "mysql:host=" . $this->host . ";port=" . $this->port . ";dbname=" . $this->db_name . ";charset=utf8mb4";
            }

            $this->conn = new PDO($dsn, $this->username, $this->password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
            ]);
            
        } catch(PDOException $e) {
            // Log do erro mais detalhado para debugging
            error_log("Database Connection Error: " . $e->getMessage());
            
            // Mensagem amigável para o usuário
            if (isset($_GET['debug']) && $_GET['debug'] == '1') {
                echo "Erro de conexão detalhado: " . $e->getMessage();
            } else {
                echo "Erro de conexão com o banco de dados. Contate o administrador.";
            }
        }

        return $this->conn;
    }

    public function getDriver() {
        return $this->driver;
    }
}
?>
