# Guía 15 - Ajuste del Proyecto con la Arquitectura MVC con PHP 8.x

## Estructura física refactorizada (SRP)
- `index.php`: Front Controller que importa dependencias, ejecuta `RouterController::dispatch()` y carga la plantilla mediante `FormularioController`.
- `controllers/RouterController.php`: Despacha acciones (`validarLogin`, `salir`, `borrar`).
- `controllers/FormularioController.php`: Carga `views/template.php` y resuelve vistas con `Enlaces::obtenerRutaModulo()`.
- `controllers/UsuarioController.php`: Gestiona el CRUD completo de usuarios.
- `controllers/AuthController.php`: Gestiona inicio y cierre de sesión.
- `models/Conexion.php`: Conexión PDO apuntando a `curso_php_mvc`.
- `models/UsuarioModel.php`: Operaciones SQL adaptadas a `usuarios` (`id`, `usuario`, `email`, `password`, `rol`, `creado_en`, `activo`).
- `models/Enlaces.php`: Lista blanca de vistas permitidas.
- `middleware/SessionGuard.php`: Protección de sesiones y rutas privadas.
- `helpers/helpers.php`: Función `Views\e()` para prevención de XSS.
- `views/`: Plantilla principal (`template.php`) y módulos (`nav.php`, `login.php`, `registro.php`, `dashboard.php`, `usuarios.php`, `editar.php`, `error404.php`).

## Instalación en Laragon
Extrae el contenido directamente en la carpeta raíz de tu proyecto (por ejemplo `C:\laragon\www\curso_php\Guia15_php\`) y accede desde el navegador a `http://localhost/curso_php/Guia15_php/index.php`.
