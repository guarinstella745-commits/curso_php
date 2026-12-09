<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Middleware\SessionGuard;
use App\Models\UsuarioModel;

class AuthController
{
    private UsuarioModel $usuarioModel;

    public function __construct()
    {
        $this->usuarioModel = new UsuarioModel();
    }

    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        SessionGuard::iniciarSesion();

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $usuario = $this->usuarioModel->obtenerPorEmail($email);

        if ($usuario && password_verify($password, $usuario['password'])) {
            $_SESSION['usuario_id'] = (int) $usuario['id'];
            $_SESSION['usuario_nombre'] = $usuario['usuario'];
            $_SESSION['usuario_email'] = $usuario['email'];
            $_SESSION['usuario_rol'] = $usuario['rol'] ?? '';

            header('Location: index.php?action=dashboard');
            exit;
        }

        $_SESSION['error_login'] = 'Credenciales inválidas o usuario inactivo.';
        header('Location: index.php?action=login');
        exit;
    }

    public function logout(): void
    {
        SessionGuard::iniciarSesion();
        $_SESSION = [];
        session_destroy();

        header('Location: index.php?action=login');
        exit;
    }
}
