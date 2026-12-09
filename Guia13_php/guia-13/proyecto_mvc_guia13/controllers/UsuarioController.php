<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\UsuarioModel;

class UsuarioController
{
    public static function registrarUsuario(): void
    {
        if (!isset($_POST['usuario'])) {
            return;
        }

        $rol = $_POST['rol'] ?? 'CLIENTE';
        if (!in_array($rol, ['ADMIN', 'CLIENTE'], true)) {
            $rol = 'CLIENTE';
        }

        $datos = [
            'usuario'  => trim($_POST['usuario']),
            'email'    => trim($_POST['email']),
            'password' => password_hash($_POST['password'], PASSWORD_DEFAULT),
            'rol'      => $rol,
        ];

        $respuesta = UsuarioModel::registrarUsuarioModel('usuarios', $datos);

        if ($respuesta) {
            echo '<div class="alert alert-success">Usuario registrado correctamente.</div>';
        } else {
            echo '<div class="alert alert-danger">Error al registrar usuario.</div>';
        }
    }

    // Método requerido por la Guía 13: captura la colección desde el Modelo y la entrega a la Vista
    public static function listarUsuarios(): array
    {
        $modelo = new UsuarioModel();
        return $modelo->obtenerTodosUsuarios();
    }
}
