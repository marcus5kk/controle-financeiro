-- MySQL Schema for Financial Control System (HostGator Compatible)
-- Drop tables if they exist (be careful in production)
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS transactions;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS accounts;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

-- Create users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create accounts table
CREATE TABLE accounts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    type ENUM('checking', 'savings', 'credit_card', 'digital_wallet', 'cash') NOT NULL,
    initial_balance DECIMAL(12,2) DEFAULT 0.00,
    current_balance DECIMAL(12,2) DEFAULT 0.00,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create categories table
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL, -- NULL for system categories
    name VARCHAR(255) NOT NULL,
    description TEXT,
    color VARCHAR(7) DEFAULT '#6c757d',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create transactions table
CREATE TABLE transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    account_id INT NOT NULL,
    category_id INT NOT NULL,
    type ENUM('income', 'expense') NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    description VARCHAR(255) NOT NULL,
    transaction_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (account_id) REFERENCES accounts(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create indexes for better performance
CREATE INDEX idx_transactions_user_id ON transactions(user_id);
CREATE INDEX idx_transactions_account_id ON transactions(account_id);
CREATE INDEX idx_transactions_category_id ON transactions(category_id);
CREATE INDEX idx_transactions_date ON transactions(transaction_date);
CREATE INDEX idx_transactions_type ON transactions(type);
CREATE INDEX idx_accounts_user_id ON accounts(user_id);
CREATE INDEX idx_categories_user_id ON categories(user_id);
CREATE INDEX idx_users_email ON users(email);

-- Insert default categories
INSERT INTO categories (user_id, name, description, color) VALUES
(NULL, 'Alimentação', 'Gastos com comida e bebida', '#FF6B6B'),
(NULL, 'Transporte', 'Gastos com transporte público, combustível, etc.', '#4ECDC4'),
(NULL, 'Saúde', 'Gastos médicos, farmácia, plano de saúde', '#45B7D1'),
(NULL, 'Lazer', 'Entretenimento, cinema, shows, hobbies', '#96CEB4'),
(NULL, 'Educação', 'Cursos, livros, material escolar', '#FFEAA7'),
(NULL, 'Casa', 'Aluguel, contas de casa, manutenção', '#DDA0DD'),
(NULL, 'Vestuário', 'Roupas, calçados, acessórios', '#98D8C8'),
(NULL, 'Salário', 'Salário e rendimentos do trabalho', '#55A3FF'),
(NULL, 'Freelance', 'Trabalhos extras e freelances', '#FD79A8'),
(NULL, 'Investimentos', 'Rendimentos de investimentos', '#00B894');

-- Create view for account balances
CREATE VIEW account_balances AS
SELECT 
    a.id,
    a.user_id,
    a.name,
    a.type,
    a.initial_balance,
    IFNULL(t.transaction_balance, 0) as transaction_balance,
    a.initial_balance + IFNULL(t.transaction_balance, 0) as current_balance
FROM accounts a
LEFT JOIN (
    SELECT 
        account_id,
        SUM(CASE WHEN type = 'income' THEN amount ELSE -amount END) as transaction_balance
    FROM transactions
    GROUP BY account_id
) t ON a.id = t.account_id;

-- Note: MySQL doesn't have built-in trigger functions like PostgreSQL
-- If you need automatic updated_at updates, they're handled by ON UPDATE CURRENT_TIMESTAMP
