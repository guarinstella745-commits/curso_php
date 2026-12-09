USE curso_php_mvc;

-- Inserción opcional de registros de prueba (incluye payload XSS de la Guía 13)
-- Nota: la columna usuario es VARCHAR(50), por eso el payload se ajusta a <= 50 caracteres
INSERT INTO usuarios (usuario, email, password, rol) VALUES
('<b>Usuario Prueba XSS</b>', 'xss.prueba@sena.edu.co', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'CLIENTE'),
('<script>alert("XSS")</script>', 'script.prueba@sena.edu.co', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'CLIENTE');
