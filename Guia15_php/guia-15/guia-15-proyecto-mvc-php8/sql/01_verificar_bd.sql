-- Verificar estructura de la base de datos activa curso_php_mvc
USE curso_php_mvc;

SHOW COLUMNS FROM usuarios;
SELECT id, usuario, email, rol, creado_en, activo FROM usuarios;
