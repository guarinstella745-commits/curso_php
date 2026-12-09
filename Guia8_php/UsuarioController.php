<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\UsuarioModel;

class UsuarioController {
    private UsuarioModel $model;

    public function __construct() {
        $this->model = new UsuarioModel();
    }

    public function procesarSolicitud(): void {
        // Segundo Filtro: Validación del lado del Servidor (PHP 8.x)
        $idRaw = $_POST['usuario_id'] ?? ($_GET['usuario_id'] ?? null);
        $idSanitizado = filter_var($idRaw, FILTER_VALIDATE_INT);

        if ($idSanitizado === false || $idSanitizado <= 0) {
            $mensajeError = "Petición rechazada en el Controlador: ID de usuario inválido o no coherente.";
            require_once __DIR__ . '/../views/error.php';
            return;
        }

        $usuario = $this->model->obtenerPorId((int) $idSanitizado);
        require_once __DIR__ . '/../views/resultado_usuario.php';
    }
}