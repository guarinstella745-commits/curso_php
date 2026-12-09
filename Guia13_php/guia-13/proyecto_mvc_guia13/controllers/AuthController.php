<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Middleware\SessionGuard;
use App\Models\UsuarioModel;

class AuthController
{
    public static function iniciarSesion(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['login_email'])) {
            return;
        }

        $email = trim($_POST['login_email']);
        $password = $_POST['login_password'] ?? '';

        $usuario = UsuarioModel::validarUsuarioModel($email);

        if ($usuario && password_verify($password, $usuario['password'])) {
            SessionGuard::iniciarSesion();
            $_SESSION['autenticado'] = true;
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nombre'] = $usuario['usuario'];
            $_SESSION['usuario_rol'] = $usuario['rol'];
            header('Location: index.php?action=usuarios');
            exit;
        }

        echo '<div class="alert alert-danger">Credenciales incorrectas.</div>';
    }

    public static function cerrarSesion(): void
    {
        SessionGuard::iniciarSesion();
        session_unset();
        session_destroy();
        header('Location: index.php?action=login');
        exit;
    }
}
