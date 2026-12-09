-- Ajuste de base de datos activa: curso_php_mvc
USE curso_php_mvc;

ALTER TABLE usuarios
ADD COLUMN activo TINYINT NOT NULL DEFAULT 1 AFTER rol;
