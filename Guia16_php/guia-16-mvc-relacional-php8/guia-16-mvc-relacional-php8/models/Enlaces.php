<?php

declare(strict_types=1);

namespace App\Models;

class Enlaces
{
    public static function obtenerRutaModulo(string $enlace): string
    {
        $vistasPermitidas = [
            'index'               => 'views/modules/login.php',
            'inicio'              => 'views/modules/login.php',
            'ingreso'             => 'views/modules/login.php',
            'registro'            => 'views/modules/registro.php',
            'usuarios'            => 'views/modules/usuarios.php',
            'login'               => 'views/modules/login.php',
            'dashboard'           => 'views/modules/dashboard.php',
            'editar'              => 'views/modules/editar.php',
            'categoria_registrar' => 'views/modules/categoria_registrar.php',
            'producto_registrar'  => 'views/modules/producto_registrar.php',
            'productos_listado'   => 'views/modules/productos_listado.php',
            'productos'           => 'views/modules/productos_listado.php',
        ];

        $modulo = $vistasPermitidas[$enlace] ?? 'views/modules/error404.php';
        $rutaFisica = dirname(__DIR__) . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $modulo);

        return is_file($rutaFisica) ? $modulo : 'views/modules/error404.php';
    }
}
