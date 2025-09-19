-- Comando SQL para executar na sua hospedagem MySQL
-- Este comando adiciona o tipo 'cash' (Dinheiro em Espécie) à tabela accounts

ALTER TABLE accounts MODIFY COLUMN type ENUM('checking', 'savings', 'credit_card', 'digital_wallet', 'cash') NOT NULL;

-- Verifique se funcionou:
-- SHOW COLUMNS FROM accounts LIKE 'type';