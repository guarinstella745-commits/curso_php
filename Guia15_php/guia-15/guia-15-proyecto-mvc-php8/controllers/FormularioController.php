<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Enlaces;

class FormularioController
{
    public function cargarPlantilla(): void
    {
        include dirname(__DIR__) . '/views/template.php';
    }

    public function traerPaginaController(): void
    {
        $action = $_GET['action'] ?? 'index';

        $respuesta = Enlaces::obtenerRutaModulo($action);
        $rutaModulo = dirname(__DIR__) . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $respuesta);

        if (is_file($rutaModulo)) {
            include $rutaModulo;
        } else {
            include dirname(__DIR__) . '/views/modules/error404.php';
        }
    }
}
