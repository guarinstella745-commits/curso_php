<?php

declare(strict_types=1);

namespace App\Middleware;

class SessionGuard
{
    public static function iniciarSesion(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function verificarAutenticacion(): void
    {
        self::iniciarSesion();
        if (!isset($_SESSION['autenticado']) || $_SESSION['autenticado'] !== true) {
            header('Location: index.php?action=login');
            exit;
        }
    }
}
