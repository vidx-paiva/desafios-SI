-- Cria o banco de dados
CREATE DATABASE IF NOT EXISTS db_calendario;

-- Seleciona o banco de dados
USE db_calendario;

-- Cria a tabela de eventos
CREATE TABLE IF NOT EXISTS eventos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    data DATE NOT NULL,
    titulo VARCHAR(255) NOT NULL
);

ALTER TABLE eventos ADD UNIQUE (data);

USE db_calendario;
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL
);

-- Usuário de teste (Login: admin / Senha: 123)
INSERT INTO usuarios (usuario, senha) VALUES ('admin', '123');