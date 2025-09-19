<?php
require_once __DIR__ . '/../models/User.php';

class AuthController {
    private $user_model;

    public function __construct() {
        $this->user_model = new User();
    }

    public function login($email, $password) {
        $user = $this->user_model->getUserByEmail($email);
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            return ['success' => true, 'message' => 'Login realizado com sucesso!'];
        }
        
        return ['success' => false, 'message' => 'Email ou senha inválidos.'];
    }

    public function register($name, $email, $password) {
        // Check if email already exists
        if ($this->user_model->getUserByEmail($email)) {
            return ['success' => false, 'message' => 'Email já cadastrado.'];
        }

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $user_id = $this->user_model->createUser($name, $email, $hashed_password);
        
        if ($user_id) {
            $_SESSION['user_id'] = $user_id;
            $_SESSION['user_name'] = $name;
            $_SESSION['user_email'] = $email;
            return ['success' => true, 'message' => 'Conta criada com sucesso!'];
        }
        
        return ['success' => false, 'message' => 'Erro ao criar conta.'];
    }

    public function logout() {
        session_destroy();
        return ['success' => true, 'message' => 'Logout realizado com sucesso!'];
    }
}
?>
