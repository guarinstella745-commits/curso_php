-- Guía 12 · Base de datos del módulo de autenticación
CREATE DATABASE IF NOT EXISTS curso_php_mvc
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE curso_php_mvc;

CREATE TABLE IF NOT EXISTS usuarios (
    id        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario   VARCHAR(50)  NOT NULL,
    email     VARCHAR(150) NOT NULL UNIQUE,
    password  VARCHAR(255) NOT NULL,              -- hash de password_hash()
    rol       ENUM('ADMIN', 'OPERADOR', 'CLIENTE') NOT NULL DEFAULT 'CLIENTE',
    creado_en TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Si la tabla "usuarios" ya existía de la guía anterior, agregue solo el rol:
-- ALTER TABLE usuarios
--     ADD COLUMN rol ENUM('ADMIN','OPERADOR','CLIENTE') NOT NULL DEFAULT 'CLIENTE' AFTER password;
