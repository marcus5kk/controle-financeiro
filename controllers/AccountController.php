<?php
require_once __DIR__ . '/../models/Account.php';

class AccountController {
    private $account_model;

    public function __construct() {
        $this->account_model = new Account();
    }

    public function createAccount($data) {
        // Validate required fields
        $required = ['user_id', 'name', 'type'];
        
        // Set default initial_balance if not provided
        if (!isset($data['initial_balance'])) {
            $data['initial_balance'] = 0.00;
        }
        foreach ($required as $field) {
            if (!isset($data[$field]) || $data[$field] === '') {
                return ['success' => false, 'message' => "Campo {$field} é obrigatório."];
            }
        }

        // Validate account type
        $valid_types = ['checking', 'savings', 'credit_card', 'digital_wallet', 'cash'];
        if (!in_array($data['type'], $valid_types)) {
            return ['success' => false, 'message' => 'Tipo de conta inválido.'];
        }

        $account_id = $this->account_model->createAccount($data);
        
        if ($account_id) {
            return ['success' => true, 'message' => 'Conta criada com sucesso!', 'id' => $account_id];
        }
        
        return ['success' => false, 'message' => 'Erro ao criar conta.'];
    }

    public function getAccounts($user_id) {
        return $this->account_model->getAccounts($user_id);
    }

    public function getAccountBalance($id, $user_id) {
        return $this->account_model->getAccountBalance($id, $user_id);
    }

    public function updateAccount($id, $data, $user_id) {
        // Verify ownership
        $account = $this->account_model->getAccountById($id, $user_id);
        if (!$account) {
            return ['success' => false, 'message' => 'Conta não encontrada.'];
        }

        $success = $this->account_model->updateAccount($id, $data);
        
        if ($success) {
            return ['success' => true, 'message' => 'Conta atualizada com sucesso!'];
        }
        
        return ['success' => false, 'message' => 'Erro ao atualizar conta.'];
    }

    public function deleteAccount($id, $user_id) {
        // Verify ownership
        $account = $this->account_model->getAccountById($id, $user_id);
        if (!$account) {
            return ['success' => false, 'message' => 'Conta não encontrada.'];
        }

        // Check if account has transactions
        if ($this->account_model->accountHasTransactions($id)) {
            return ['success' => false, 'message' => 'Não é possível excluir conta com transações.'];
        }

        $success = $this->account_model->deleteAccount($id);
        
        if ($success) {
            return ['success' => true, 'message' => 'Conta excluída com sucesso!'];
        }
        
        return ['success' => false, 'message' => 'Erro ao excluir conta.'];
    }
}
?>
