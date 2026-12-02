CREATE DATABASE IF NOT EXISTS gestion_usuarios
CHARACTER SET utf8mb4;

USE gestion_usuarios;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(50) NOT NULL UNIQUE,
    nombre VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    tipo ENUM('admin', 'socio', 'normal') NOT NULL
);