<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\UsuarioModel;

class UsuarioController
{
    public static function registrarUsuario(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['registrar'])) {
            $usuario = trim((string) ($_POST['usuario'] ?? ''));
            $email = trim((string) ($_POST['email'] ?? ''));
            $password = (string) ($_POST['password'] ?? '');
            $rol = (string) ($_POST['rol'] ?? 'USUARIO');

            if ($usuario === '' || $email === '' || $password === '') {
                echo '<div class="alert alert-warning">Todos los campos son obligatorios.</div>';
                return;
            }

            $hash = password_hash($password, PASSWORD_DEFAULT);
            $usuarioModel = new UsuarioModel();

            $registrado = $usuarioModel->registrarUsuarioModel([
                'usuario'  => $usuario,
                'email'    => $email,
                'password' => $hash,
                'rol'      => $rol,
            ]);

            if ($registrado) {
                echo '<div class="alert alert-success">Usuario registrado correctamente.</div>';
            } else {
                echo '<div class="alert alert-danger">Error al registrar el usuario.</div>';
            }
        }
    }

    public static function listarUsuarios(): array
    {
        $usuarioModel = new UsuarioModel();
        return $usuarioModel->obtenerTodosUsuarios();
    }

    public static function obtenerUsuarioPorId(int $id): array|false
    {
        $usuarioModel = new UsuarioModel();
        return $usuarioModel->obtenerUsuarioPorId($id);
    }

    public static function actualizarUsuario(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
            $id = (int) $_POST['id'];
            $datos = [
                'usuario' => trim((string) ($_POST['usuario'] ?? '')),
                'email'   => trim((string) ($_POST['email'] ?? '')),
            ];

            if ($id <= 0 || $datos['usuario'] === '' || $datos['email'] === '') {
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

    public static function eliminarUsuario(int $id): bool
    {
        $usuarioModel = new UsuarioModel();
        return $usuarioModel->eliminarUsuario($id);
    }
}
