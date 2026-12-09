<?php

declare(strict_types=1);

namespace App\Models;

class Enlaces
{
    public static function enlacesPaginasModel(string $enlace): string
    {
        $rutasPermitidas = [
            'inicio'    => 'views/modules/dashboard.php',
            'dashboard' => 'views/modules/dashboard.php',
            'registro'  => 'views/modules/registro.php',
            'login'     => 'views/modules/login.php',
            'usuarios'  => 'views/modules/usuarios.php',
        ];

        return $rutasPermitidas[$enlace] ?? 'views/modules/error404.php';
    }
}
