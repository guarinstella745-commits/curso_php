<?php

declare(strict_types=1);

namespace App\Models;

class Enlaces
{
    public static function obtenerRutaModulo(string $enlace): string
    {
        $vistasPermitidas = [
            'inicio'    => 'views/modules/inicio.php',
            'ingreso'   => 'views/modules/ingreso.php',
            'registro'  => 'views/modules/registro.php',
            'usuarios'  => 'views/modules/usuarios.php',
            'login'     => 'views/modules/login.php',
            'dashboard' => 'views/modules/dashboard.php',
            'editar'    => 'views/modules/editar.php',
            'borrar'    => 'views/modules/usuarios.php',
            'salir'     => 'views/modules/salir.php',
        ];

        return $vistasPermitidas[$enlace] ?? 'views/modules/inicio.php';
    }
}
