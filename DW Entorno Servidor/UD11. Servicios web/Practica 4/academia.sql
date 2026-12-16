CREATE DATABASE IF NOT EXISTS academia;

USE academia;

CREATE TABLE asignaturas (
    id_asignatura INT AUTO_INCREMENT PRIMARY KEY,
    nombre_asignatura VARCHAR(100) NOT NULL,
    creditos INT NOT NULL,
    CHECK (creditos BETWEEN 1 AND 60)
);

INSERT INTO asignaturas (nombre_asignatura, creditos)
VALUES
    ('Desarrollo Web en Entorno Servidor', 8),
    ('Desarrollo Web en Entorno Cliente', 8),
    ('Diseño de Interfaces Web', 6),
    ('Despliegue de Aplicaciones Web', 5),
    ('Digitalización', 3);