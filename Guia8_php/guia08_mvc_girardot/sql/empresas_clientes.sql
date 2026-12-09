CREATE DATABASE IF NOT EXISTS sena_adso_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE sena_adso_db;

CREATE TABLE IF NOT EXISTS empresas_clientes (
    id_empresa INT AUTO_INCREMENT PRIMARY KEY,
    nit VARCHAR(30) NOT NULL UNIQUE,
    razon_social VARCHAR(150) NOT NULL,
    ciudad VARCHAR(80) NOT NULL DEFAULT 'Girardot',
    correo VARCHAR(120) NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
