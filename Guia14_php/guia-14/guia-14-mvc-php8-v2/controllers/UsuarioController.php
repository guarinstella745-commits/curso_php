<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\UsuarioModel;

class UsuarioController
{
    // Listar todos los usuarios activos
    public static function listarUsuarios(): array
    {
        $usuarioModel = new UsuarioModel();
        return $usuarioModel->obtenerTodosUsuarios();
    }

    // Obtener usuario por ID
    public static function obtenerUsuarioPorId(int $id): array|false
    {
        $usuarioModel = new UsuarioModel();
        return $usuarioModel->obtenerUsuarioPorId($id);
    }

    // Ejecutar actualizacion de usuario (POST)
    public static function actualizarUsuario(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
            $id = (int) $_POST['id'];
            $datos = [
                'usuario' => trim($_POST['usuario'] ?? ''),
                'email'   => trim($_POST['email'] ?? ''),
            ];

            if ($id <= 0 || empty($datos['usuario']) || empty($datos['email'])) {
                echo '<div class="alert alert-warning">Todos los campos son obligatorios.</div>';
                return;
            }

            $usuarioModel = new UsuarioModel();
            $respuesta = $usuarioModel->actualizarUsuario($id, $datos);

            if ($respuesta) {
                echo '<div class="alert alert-success">Usuario actualizado correctamente.</div>';
            } else {
                echo '<div class="alert alert-danger">Error al actualizar el usuario.</div>';
            }
        }
    }

    // Ejecutar borrado logico de usuario
    public static function eliminarUsuario(int $id): bool
    {
        $usuarioModel = new UsuarioModel();
        return $usuarioModel->eliminarUsuario($id);
    }
}
