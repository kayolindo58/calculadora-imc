-- Calculadora de IMC - schema do banco
-- No phpMyAdmin da hospedagem: crie o banco pela interface e rode este arquivo dentro dele,
-- ou rode tudo de uma vez se tiver permissao de CREATE DATABASE.

CREATE DATABASE IF NOT EXISTS pdoimc;
USE pdoimc;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    alturaCM DECIMAL(10,2) NOT NULL,
    peso DECIMAL(10,2) NOT NULL,
    IMC DECIMAL(10,2)
);
