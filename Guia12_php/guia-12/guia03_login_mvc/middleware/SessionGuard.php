<?php

declare(strict_types=1);

namespace App\Middleware;

/**
 * Guardia de Sesión (Session Guard / Middleware).
 * Barrera que se ejecuta ANTES de renderizar una vista privada.
 */
class SessionGuard
{
    /** Inicia la sesión de forma segura si aún no se ha iniciado. */
    public static function iniciarSesion(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_set_cookie_params([
                'lifetime' => 0,
                'path'     => '/',
                'secure'   => !empty($_SERVER['HTTPS']),
                'httponly' => true,      // la cookie no es legible desde JavaScript
                'samesite' => 'Lax',
            ]);
            session_start();
        }
    }

    /** Indica si hay un usuario autenticado (no redirige). */
    public static function estaAutenticado(): bool
    {
        self::iniciarSesion();
        return ($_SESSION['is_logged'] ?? false) === true;
    }

    /** Rol del usuario en sesión o null si no hay sesión válida. */
    public static function rolActual(): ?string
    {
        self::iniciarSesion();
        $rol = $_SESSION['user_rol'] ?? null;
        return is_string($rol) ? $rol : null;
    }

    /** Exige sesión activa; si no existe redirige al login y detiene la ejecución. */
    public static function proteger(): void
    {
        self::iniciarSesion();

        if (empty($_SESSION['is_logged']) || $_SESSION['is_logged'] !== true) {
            self::redirigir('index.php?action=login&error=unauthorized');
        }

        self::evitarCache();
    }

    /**
     * Control de acceso por rol (reto): exige sesión activa Y que el rol
     * guardado en $_SESSION['user_rol'] esté entre los roles permitidos.
     *
     * @param array<int, string> $rolesPermitidos Ej.: ['ADMIN', 'OPERADOR']
     */
    public static function protegerPorRol(array $rolesPermitidos): void
    {
        self::proteger();

        $rol = self::rolActual();

        if ($rol === null || !in_array($rol, $rolesPermitidos, true)) {
            self::redirigir('index.php?action=dashboard&error=forbidden');
        }
    }

    /** Evita que el navegador guarde en caché vistas privadas (botón "Atrás"). */
    private static function evitarCache(): void
    {
        if (!headers_sent()) {
            header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
            header('Pragma: no-cache');
            header('Expires: 0');
        }
    }

    private static function redirigir(string $url): never
    {
        header('Location: ' . $url);
        exit();
    }
}
