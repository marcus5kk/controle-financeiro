-- Sample Data for Financial Control System
-- This file contains sample data for testing purposes
-- Run this after setting up the main schema

-- Note: This is sample data for demonstration. In production, users would register their own accounts.

-- Sample user (password is 'password123' hashed)
INSERT INTO users (name, email, password) VALUES
('João Silva', 'joao@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Get the user ID (assuming it's 1 for this example)
SET @user_id = 1;

-- Sample accounts
INSERT INTO accounts (user_id, name, type, initial_balance, current_balance, description) VALUES
(@user_id, 'Conta Corrente Banco do Brasil', 'checking', 2500.00, 2500.00, 'Conta principal para movimentação diária'),
(@user_id, 'Poupança Caixa', 'savings', 5000.00, 5000.00, 'Reserva de emergência'),
(@user_id, 'Cartão Nubank', 'credit_card', 0.00, 0.00, 'Cartão de crédito para compras'),
(@user_id, 'PicPay', 'digital_wallet', 150.00, 150.00, 'Carteira digital para pagamentos');

-- Sample custom categories for the user
INSERT INTO categories (user_id, name, description, color) VALUES
(@user_id, 'Trabalho Freelance', 'Receitas de trabalhos extras', '#28A745'),
(@user_id, 'Mercado', 'Compras no supermercado', '#FF8C00'),
(@user_id, 'Academia', 'Gastos com academia e exercícios', '#9B59B6'),
(@user_id, 'Uber/99', 'Gastos com aplicativos de transporte', '#E74C3C');

-- Sample transactions for the current month
-- Income transactions
INSERT INTO transactions (user_id, account_id, category_id, type, amount, description, transaction_date) VALUES
(@user_id, 1, 8, 'income', 3500.00, 'Salário mensal', DATE_SUB(CURDATE(), INTERVAL 5 DAY)),
(@user_id, 1, 11, 'income', 800.00, 'Freelance - Website', DATE_SUB(CURDATE(), INTERVAL 10 DAY)),
(@user_id, 4, 9, 'income', 200.00, 'Freelance - Logo', DATE_SUB(CURDATE(), INTERVAL 15 DAY));

-- Expense transactions
INSERT INTO transactions (user_id, account_id, category_id, type, amount, description, transaction_date) VALUES
(@user_id, 1, 6, 'expense', 1200.00, 'Aluguel apartamento', DATE_SUB(CURDATE(), INTERVAL 2 DAY)),
(@user_id, 1, 12, 'expense', 180.50, 'Compras no Carrefour', DATE_SUB(CURDATE(), INTERVAL 1 DAY)),
(@user_id, 3, 1, 'expense', 85.90, 'Jantar no restaurante', CURDATE()),
(@user_id, 4, 14, 'expense', 25.00, 'Corrida de Uber', CURDATE()),
(@user_id, 1, 13, 'expense', 120.00, 'Academia - mensalidade', DATE_SUB(CURDATE(), INTERVAL 3 DAY)),
(@user_id, 1, 2, 'expense', 150.00, 'Combustível', DATE_SUB(CURDATE(), INTERVAL 4 DAY)),
(@user_id, 3, 4, 'expense', 45.00, 'Cinema', DATE_SUB(CURDATE(), INTERVAL 7 DAY)),
(@user_id, 1, 3, 'expense', 80.00, 'Farmácia', DATE_SUB(CURDATE(), INTERVAL 8 DAY));

-- Sample transactions for previous months (for charts and reports)
-- Previous month transactions
INSERT INTO transactions (user_id, account_id, category_id, type, amount, description, transaction_date) VALUES
(@user_id, 1, 8, 'income', 3500.00, 'Salário mensal', DATE_SUB(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE())-1 DAY), INTERVAL 1 MONTH)),
(@user_id, 1, 6, 'expense', 1200.00, 'Aluguel apartamento', DATE_SUB(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE())-1 DAY), INTERVAL 1 MONTH)),
(@user_id, 1, 1, 'expense', 400.00, 'Supermercado', DATE_SUB(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE())-5 DAY), INTERVAL 1 MONTH)),
(@user_id, 1, 2, 'expense', 200.00, 'Combustível', DATE_SUB(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE())-10 DAY), INTERVAL 1 MONTH));

-- Two months ago transactions
INSERT INTO transactions (user_id, account_id, category_id, type, amount, description, transaction_date) VALUES
(@user_id, 1, 8, 'income', 3500.00, 'Salário mensal', DATE_SUB(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE())-1 DAY), INTERVAL 2 MONTH)),
(@user_id, 1, 9, 'income', 600.00, 'Freelance', DATE_SUB(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE())-8 DAY), INTERVAL 2 MONTH)),
(@user_id, 1, 6, 'expense', 1200.00, 'Aluguel apartamento', DATE_SUB(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE())-1 DAY), INTERVAL 2 MONTH)),
(@user_id, 1, 1, 'expense', 350.00, 'Supermercado', DATE_SUB(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE())-12 DAY), INTERVAL 2 MONTH));

-- Future transactions (bills to pay)
INSERT INTO transactions (user_id, account_id, category_id, type, amount, description, transaction_date) VALUES
(@user_id, 1, 6, 'expense', 1200.00, 'Aluguel apartamento', DATE_ADD(LAST_DAY(CURDATE()), INTERVAL 2 DAY)),
(@user_id, 1, 3, 'expense', 200.00, 'Plano de saúde', DATE_ADD(CURDATE(), INTERVAL 5 DAY)),
(@user_id, 1, 13, 'expense', 120.00, 'Academia - mensalidade', DATE_ADD(CURDATE(), INTERVAL 15 DAY));

-- Update account balances based on transactions
-- Note: In a real application, this would be handled by triggers or application logic
UPDATE accounts a 
SET current_balance = initial_balance + (
    SELECT IFNULL(SUM(CASE WHEN t.type = 'income' THEN t.amount ELSE -t.amount END), 0)
    FROM transactions t 
    WHERE t.account_id = a.id 
    AND t.transaction_date <= CURDATE()
)
WHERE a.user_id = @user_id;

-- Optional: Create a second test user
INSERT INTO users (name, email, password) VALUES
('Maria Santos', 'maria@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

SET @user2_id = LAST_INSERT_ID();

INSERT INTO accounts (user_id, name, type, initial_balance, current_balance, description) VALUES
(@user2_id, 'Conta Itaú', 'checking', 1500.00, 1500.00, 'Conta principal'),
(@user2_id, 'Nubank', 'credit_card', 0.00, 0.00, 'Cartão roxinho');

INSERT INTO transactions (user_id, account_id, category_id, type, amount, description, transaction_date) VALUES
(@user2_id, (SELECT id FROM accounts WHERE user_id = @user2_id AND type = 'checking'), 8, 'income', 2800.00, 'Salário', DATE_SUB(CURDATE(), INTERVAL 3 DAY)),
(@user2_id, (SELECT id FROM accounts WHERE user_id = @user2_id AND type = 'checking'), 1, 'expense', 300.00, 'Supermercado', DATE_SUB(CURDATE(), INTERVAL 1 DAY));

-- Update second user account balances
UPDATE accounts a 
SET current_balance = initial_balance + (
    SELECT IFNULL(SUM(CASE WHEN t.type = 'income' THEN t.amount ELSE -t.amount END), 0)
    FROM transactions t 
    WHERE t.account_id = a.id 
    AND t.transaction_date <= CURDATE()
)
WHERE a.user_id = @user2_id;
