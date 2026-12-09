<?php

declare(strict_types=1);

// Importar helpers
require_once __DIR__ . '/helpers/helpers.php';

// Importar modelos
require_once __DIR__ . '/models/Conexion.php';
require_once __DIR__ . '/models/CategoriaModel.php';
require_once __DIR__ . '/models/ProductoModel.php';
require_once __DIR__ . '/models/Enlaces.php';
require_once __DIR__ . '/models/UsuarioModel.php';

// Importar middleware
require_once __DIR__ . '/middleware/SessionGuard.php';

// Importar controladores
require_once __DIR__ . '/controllers/FormularioController.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/UsuarioController.php';
require_once __DIR__ . '/controllers/CategoriaController.php';
require_once __DIR__ . '/controllers/ProductoController.php';
require_once __DIR__ . '/controllers/RouterController.php';

// Despachar acciones antes de renderizar vistas
\App\Controllers\RouterController::dispatch();

// Cargar plantilla principal
$app = new \App\Controllers\FormularioController();
$app->cargarPlantilla();
