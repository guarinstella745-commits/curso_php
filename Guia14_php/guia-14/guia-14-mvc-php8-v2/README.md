# Guía 14 - Borrado y Actualización Dinámica en MVC con PHP 8.x (v2)

## Mejoras incluidas en esta versión
- `UsuarioController::listarUsuarios()` agregado para consultar los usuarios activos desde la capa de control.
- `FormularioController::gestionarAccion()` precarga `$usuarios` cuando `$action === 'usuarios'`.
- `views/modules/usuarios.php` incluye respaldo automático para inicializar `$usuarios` (evita advertencias de variable indefinida o `foreach()` sobre `null`) y muestra un mensaje cuando no hay registros.
- `sql/01_alter_usuarios_activo.sql` actualizado a `TINYINT NOT NULL DEFAULT 1` (sin ancho de visualización obsoleto en MySQL 8.0+).
- Base de datos configurada: `curso_php_mvc` (`id`, `usuario`, `email`, `password`, `rol`, `creado_en`, `activo`).
