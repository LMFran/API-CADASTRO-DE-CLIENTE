CREATE DATABASE IF NOT EXISTS projeto_clientes
DEFAULT CHARACTER SET utf8mb4
DEFAULT COLLATE utf8mb4_general_ci;

USE projeto_clientes;

CREATE TABLE IF NOT EXISTS clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    telefone VARCHAR(20) NOT NULL,
    cidade VARCHAR(100) NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO clientes (nome, email, telefone, cidade) VALUES
('Francielly Lima ', 'franciellylima@gmail.com', '(11) 940028922', 'Guarulhos'),
('Valentina Lima', 'tutu123@hotmail.com', '(11) 123456789', 'São Paulo'),
('Carlos Santos', 'carlos.santos@gmail.com', '(11) 90000-0003', 'Guarulhos');
