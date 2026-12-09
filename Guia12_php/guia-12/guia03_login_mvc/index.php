<?php

declare(strict_types=1);

// Errores al log, no a pantalla
ini_set('display_errors', '0');
ini_set('log_errors', '1');
ini_set('error_log', __DIR__ . '/logs/app.log');

// Buffer de salida: red de seguridad para que header() siempre funcione
ob_start();

// Configuración y modelos
require_once 'config/Database.php';
require_once 'models/Conexion.php';
require_once 'models/Enlaces.php';
require_once 'models/UsuarioModel.php';

// Middleware
require_once 'middleware/SessionGuard.php';

// Controladores
require_once 'controllers/AuthController.php';
require_once 'controllers/FormularioController.php';

$app = new \App\Controllers\FormularioController();
$app->cargarPlantilla();

ob_end_flush();
