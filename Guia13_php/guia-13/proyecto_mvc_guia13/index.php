<?php

declare(strict_types=1);

// Importar configuración
require_once 'config/Database.php';

// Importar helper.php para desinfección XSS
require_once 'views/helpers.php';

// Importar los modelos
require_once 'models/Conexion.php';
require_once 'models/Enlaces.php';
require_once 'models/UsuarioModel.php';

// Importar Middleware
require_once 'middleware/SessionGuard.php';

// Importar los controladores
require_once 'controllers/FormularioController.php';
require_once 'controllers/AuthController.php';
require_once 'controllers/UsuarioController.php';

$app = new \App\Controllers\FormularioController();
$app->cargarPlantilla();
