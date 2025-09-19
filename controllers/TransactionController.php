<?php
require_once __DIR__ . '/../models/Transaction.php';

class TransactionController {
    private $transaction_model;

    public function __construct() {
        $this->transaction_model = new Transaction();
    }

    public function createTransaction($data) {
        // Validate required fields
        $required = ['user_id', 'account_id', 'category_id', 'type', 'amount', 'description', 'transaction_date'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                return ['success' => false, 'message' => "Campo {$field} é obrigatório."];
            }
        }

        // Validate amount
        if (!is_numeric($data['amount']) || $data['amount'] <= 0) {
            return ['success' => false, 'message' => 'Valor deve ser um número positivo.'];
        }

        // Validate type
        if (!in_array($data['type'], ['income', 'expense'])) {
            return ['success' => false, 'message' => 'Tipo de transação inválido.'];
        }

        $transaction_id = $this->transaction_model->createTransaction($data);
        
        if ($transaction_id) {
            return ['success' => true, 'message' => 'Transação criada com sucesso!', 'id' => $transaction_id];
        }
        
        return ['success' => false, 'message' => 'Erro ao criar transação.'];
    }

    public function getTransactions($user_id, $filters = []) {
        return $this->transaction_model->getTransactions($user_id, $filters);
    }

    public function updateTransaction($id, $data, $user_id) {
        // Verify ownership
        $transaction = $this->transaction_model->getTransactionById($id, $user_id);
        if (!$transaction) {
            return ['success' => false, 'message' => 'Transação não encontrada.'];
        }

        $success = $this->transaction_model->updateTransaction($id, $data);
        
        if ($success) {
            return ['success' => true, 'message' => 'Transação atualizada com sucesso!'];
        }
        
        return ['success' => false, 'message' => 'Erro ao atualizar transação.'];
    }

    public function deleteTransaction($id, $user_id) {
        // Verify ownership
        $transaction = $this->transaction_model->getTransactionById($id, $user_id);
        if (!$transaction) {
            return ['success' => false, 'message' => 'Transação não encontrada.'];
        }

        $success = $this->transaction_model->deleteTransaction($id);
        
        if ($success) {
            return ['success' => true, 'message' => 'Transação excluída com sucesso!'];
        }
        
        return ['success' => false, 'message' => 'Erro ao excluir transação.'];
    }
}
?>
