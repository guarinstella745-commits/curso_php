# Guía de Aprendizaje 12 · Autenticación y control de sesiones en MVC con PHP 8.x

SENA · Análisis y Desarrollo de Software (228118) · GFPI-F-135 V04

Módulo de **lectura puntual (READ)**, **login con `password_verify()`**, **sesiones** y **SessionGuard**,
más el reto de **control de acceso por rol** (`ADMIN`, `OPERADOR`, `CLIENTE`).

## Estructura

```
guia03_login_mvc/
├── config/Database.php            Conexión PDO
├── controllers/
│   ├── AuthController.php         login() y logout()
│   └── FormularioController.php   Enrutador, guardias y registro
├── models/
│   ├── Conexion.php
│   ├── Enlaces.php                Lista blanca de vistas
│   └── UsuarioModel.php           obtenerPorEmail() con fetch()
├── middleware/SessionGuard.php    proteger() y protegerPorRol()
├── views/ (template, partials/, modules/)
├── sql/ (schema.sql, crear_usuarios_demo.php)
├── docs/ (reflexión + matriz, diagrama PlantUML, pruebas)
├── logs/app.log
└── index.php
```

## Puesta en marcha

1. Crear la base y la tabla: importar `sql/schema.sql` en MySQL/phpMyAdmin.
   (Si ya tiene la tabla `usuarios` de la guía anterior, use el `ALTER TABLE` comentado al final del archivo.)
2. Ajustar credenciales en `config/Database.php` si no son `root` / sin clave
   (o definir `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`).
3. Cargar usuarios demo: `php sql/crear_usuarios_demo.php`
4. Iniciar el servidor desde la raíz: `php -S localhost:8000`
5. Abrir `http://localhost:8000/index.php?action=login`

Usuarios demo (clave `PasswordDemo2026!`): `admin@adso.test`, `operador@adso.test`, `cliente@adso.test`.

## Rutas y permisos (reto de roles)

| action | Acceso |
|---|---|
| `inicio`, `registro`, `login` | Público |
| `dashboard` | Cualquier usuario autenticado |
| `panel` | `CLIENTE`, `ADMIN` |
| `usuarios` | `ADMIN`, `OPERADOR` |
| `admin` | `ADMIN` |
| `salir` | Cierra la sesión |

Sin sesión → `login&error=unauthorized`. Con sesión pero sin rol → `dashboard&error=forbidden`.

## Ajustes respecto al código del PDF

- El enlace de logout del dashboard apuntaba a `action=logout` pero el controlador atendía `salir`: ahora ambos funcionan.
- `login?error=empty_fields` usaba `?` en lugar de `&`: corregido.
- Las acciones (login, logout, registro) y las guardias se ejecutan **antes** de imprimir la plantilla, para que `header()` no falle por «headers already sent»; además `index.php` usa `ob_start()`.
- `SessionGuard` envía `Cache-Control: no-store` en vistas privadas (prueba 4, botón «Atrás») y configura la cookie con `HttpOnly` y `SameSite=Lax`.
- El registro público siempre asigna el rol `CLIENTE`; `ADMIN` y `OPERADOR` solo se asignan desde la base de datos.

## Entrega

Repositorio Git: `git init && git add . && git commit -m "Guía 12: autenticación y SessionGuard en MVC"`
y subirlo a GitHub. Complete la matriz de `docs/01_reflexion_y_matriz.md`, genere la imagen del diagrama desde
`docs/02_diagrama_secuencia.puml` (plantuml.com) y registre los resultados en `docs/03_pruebas_laboratorio.md`.
