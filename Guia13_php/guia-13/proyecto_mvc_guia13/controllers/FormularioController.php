<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Enlaces;

class FormularioController
{
    public function cargarPlantilla(): void
    {
        require_once 'views/template.php';
    }

    public function traerPaginaController(): void
    {
        $enlace = $_GET['action'] ?? 'usuarios';
        $respuesta = Enlaces::enlacesPaginasModel($enlace);
        require_once $respuesta;
    }
}
