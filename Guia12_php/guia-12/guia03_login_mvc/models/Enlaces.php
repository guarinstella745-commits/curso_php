<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Lista blanca de vistas: evita incluir archivos arbitrarios desde la URL.
 */
class Enlaces
{
    public static function obtenerRutaModulo(string $enlace): string
    {
        $vistasPermitidas = [
            'inicio'    => 'views/modules/inicio.php',
            'registro'  => 'views/modules/registro.php',
            'login'     => 'views/modules/login.php',
            'dashboard' => 'views/modules/dashboard.php',
            'panel'     => 'views/modules/panel.php',
            'usuarios'  => 'views/modules/usuarios.php',
            'admin'     => 'views/modules/admin.php',
            'salir'     => 'views/modules/salir.php',
            'ok'        => 'views/modules/ok.php',
        ];

        if (array_key_exists($enlace, $vistasPermitidas)) {
            $modulo = $vistasPermitidas[$enlace];
            if (file_exists(dirname(__DIR__) . DIRECTORY_SEPARATOR . $modulo)) {
                return $modulo;
            }
        }

        if ($enlace === 'index' || $enlace === '') {
            return 'views/modules/registro.php';
        }

        return 'views/modules/error404.php';
    }
}
