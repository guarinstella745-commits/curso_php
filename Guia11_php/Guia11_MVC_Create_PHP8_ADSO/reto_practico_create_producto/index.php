<?php

declare(strict_types=1);

require_once 'models/Conexion.php';
require_once 'models/Enlaces.php';
require_once 'models/ProductoModel.php';
require_once 'controllers/ProductoController.php';

$app = new \App\Controllers\ProductoController();
$app->cargarPlantilla();
