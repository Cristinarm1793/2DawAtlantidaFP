CREATE DATABASE IF NOT EXISTS muebles;
USE muebles;

CREATE TABLE muebles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    company VARCHAR(100) NOT NULL,
    image VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL
);

INSERT INTO muebles (title, company, image, price)
VALUES
('Sofá modular', 'Marcos', 'img/sofa.jpg', 39.95),
('Mesa de comedor', 'ikea', 'img/mesa.jpg', 120.00),
('Silla de madera', 'ikea', 'img/silla.jpg', 50.00),
('Escritorio', 'Conforama', 'img/escritorio.jpg', 150.00),
('Armario', 'Conforama', 'img/armario.jpg', 200.00);