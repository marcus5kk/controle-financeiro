<?php
require_once __DIR__ . '/../models/Transaction.php';
require_once __DIR__ . '/../models/Account.php';

class DashboardController {
    private $transaction_model;
    private $account_model;

    public function __construct() {
        $this->transaction_model = new Transaction();
        $this->account_model = new Account();
    }

    public function getDashboardData($user_id) {
        $current_month = date('Y-m');
        
        // Get monthly summary
        $monthly_income = $this->transaction_model->getMonthlyTotal($user_id, $current_month, 'income');
        $monthly_expense = $this->transaction_model->getMonthlyTotal($user_id, $current_month, 'expense');
        
        // Get total balance across all accounts
        $total_balance = $this->account_model->getTotalBalance($user_id);
        
        // Get recent transactions
        $recent_transactions = $this->transaction_model->getRecentTransactions($user_id, 10);
        
        // Get accounts with low balance alerts
        $low_balance_accounts = $this->account_model->getLowBalanceAccounts($user_id, 100); // Alert if balance < 100
        
        // Get upcoming bills (transactions with future dates)
        $upcoming_bills = $this->transaction_model->getUpcomingBills($user_id);
        
        return [
            'monthly_income' => $monthly_income ?: 0,
            'monthly_expense' => $monthly_expense ?: 0,
            'monthly_balance' => ($monthly_income ?: 0) - ($monthly_expense ?: 0),
            'total_balance' => $total_balance ?: 0,
            'recent_transactions' => $recent_transactions,
            'low_balance_accounts' => $low_balance_accounts,
            'upcoming_bills' => $upcoming_bills
        ];
    }

    public function getMonthlyChart($user_id, $year = null) {
        if (!$year) {
            $year = date('Y');
        }
        
        $monthly_data = $this->transaction_model->getMonthlyChartData($user_id, $year);
        
        return $monthly_data;
    }
}
?>
