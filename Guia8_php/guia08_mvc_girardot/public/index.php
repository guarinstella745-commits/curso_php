<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../models/EmpresaModel.php';
require_once __DIR__ . '/../controllers/EmpresaController.php';

use App\Config\Conexion;
use App\Models\EmpresaModel;
use App\Controllers\EmpresaController;

$action = $_GET['action'] ?? 'formulario';

try {
    $pdo = Conexion::obtenerConexion();
    $model = new EmpresaModel($pdo);
    $controller = new EmpresaController($model);

    if ($action === 'registrar_empresa') {
        $controller->procesarRegistro();
    } else {
        $controller->mostrarFormulario();
    }
} catch (PDOException $e) {
    $mensajeError = $e->getMessage();
    require_once __DIR__ . '/../views/error.php';
}
