<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Enlaces;

class FormularioController
{
    public function gestionarAccion(string $action): void
    {
        // ELIMINAR USUARIO (SOFT DELETE)
        if ($action === 'borrar') {
            $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

            if ($id > 0) {
                UsuarioController::eliminarUsuario($id);
            }

            header('Location: index.php?action=usuarios');
            exit();
        }

        // CARGAR LISTADO DE USUARIOS SI LA VISTA ES USUARIOS
        $usuarios = [];
        if ($action === 'usuarios') {
            $usuarios = UsuarioController::listarUsuarios();
        }

        $rutaModulo = Enlaces::obtenerRutaModulo($action);
        $rutaCompleta = dirname(__DIR__) . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $rutaModulo);

        if (is_file($rutaCompleta)) {
            include $rutaCompleta;
        }
    }
}
