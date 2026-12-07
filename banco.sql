SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS Catalogo
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE Catalogo;

CREATE TABLE IF NOT EXISTS usuarios(
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS produtos(
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    categoria VARCHAR(50) NOT NULL,
    preco DECIMAL(10,2) NOT NULL,
    quantidade INT NOT NULL,
    descricao TEXT
);

INSERT INTO produtos (nome, categoria, preco, quantidade, descricao) VALUES
    ('Mouse sem fio',    'Informática', 79.90, 10,  'Mouse óptico 1600 DPI.'),
    ('Teclado mecânico', 'Informática', 249.90, 69, 'Teclado ABNT2 switch azul.'),
    ('Fone de ouvido',   'Áudio',       129.00, 68, 'Fone com cancelamento de ruído.'),
    ('Cabo HDMI 2m',     'Acessórios',  29.90,  67, 'Cabo HDMI 2.0 com suporte a 4K.');

INSERT INTO usuarios (nome, email, senha) VALUES
    ('user da silva', 'user.silva@email.com', '$2y$10$7u/WcAIHXVrh1ic3UCMImu0GsGqHA5Qgkcn9JEBxfLM.Q4xive8pS'),
    ('user de souza', 'souza@email.com', '$2y$12$dNLhMxqqYcexkYxQobkE4umsrs7gBVR9IJ3ZWIm7NBLugH4urtSrG');
    