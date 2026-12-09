<?php

declare(strict_types=1);

require_once 'models/Conexion.php';
require_once 'models/Enlaces.php';
require_once 'models/UsuarioModel.php';
require_once 'controllers/FormularioController.php';

$app = new \App\Controllers\FormularioController();
$app->cargarPlantilla();
