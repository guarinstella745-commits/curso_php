# Guía 12 · Pruebas de laboratorio

Preparación: base `curso_php_mvc` creada (`sql/schema.sql`), usuarios demo cargados
(`php sql/crear_usuarios_demo.php`) y servidor activo con `php -S localhost:8000`.
Contraseña de los usuarios demo: `PasswordDemo2026!`

| # | Prueba | Pasos | Resultado esperado | Resultado obtenido |
|---|---|---|---|---|
| 1 | Login fallido | Ir a `index.php?action=login` e ingresar correo inexistente o clave incorrecta | Alerta «Credenciales incorrectas», sin errores | |
| 2 | Login exitoso | Ingresar `admin@adso.test` con la clave demo | Redirección al dashboard (PRG) mostrando ID de sesión | |
| 3 | Acceso directo sin autorización | Ventana privada → `http://localhost:8000/index.php?action=dashboard` | Redirige al login con «Acceso denegado» | |
| 4 | Logout seguro | En sesión activa pulsar «Cerrar sesión»; luego botón «Atrás» | Login con «Ha cerrado sesión»; la vista protegida no vuelve a cargar datos | |
| 5 | Rol ADMIN | Entrar como `admin@adso.test` y abrir `admin`, `usuarios`, `panel` | Acceso a las tres | |
| 6 | Rol OPERADOR | Entrar como `operador@adso.test`; abrir `usuarios` y luego `admin` | `usuarios` permitido; `admin` redirige al dashboard con aviso de permiso | |
| 7 | Rol CLIENTE | Entrar como `cliente@adso.test`; abrir `panel` y luego `usuarios` | `panel` permitido; `usuarios` redirige al dashboard con aviso de permiso | |
| 8 | Registro | Crear una cuenta nueva en `registro`; repetir con el mismo correo | Primera vez: login con «Registro exitoso»; segunda: error de duplicado | |
