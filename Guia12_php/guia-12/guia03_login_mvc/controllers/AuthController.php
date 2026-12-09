<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\UsuarioModel;
use App\Middleware\SessionGuard;
use PDOException;

class AuthController
{
    private UsuarioModel $usuarioModel;

    public function __construct()
    {
        $this->usuarioModel = new UsuarioModel();
    }

    /** Procesa la solicitud de ingreso del usuario (POST). */
    public function login(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            $this->redirigir('index.php?action=login');
        }

        $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
        $password = $_POST['password'] ?? '';
        $password = is_string($password) ? $password : '';

        if ($email === false || $email === null || $password === '') {
            $this->redirigir('index.php?action=login&error=empty_fields');
        }

        // Consulta puntual (READ) a través del modelo
        try {
            $usuario = $this->usuarioModel->obtenerPorEmail($email);
        } catch (PDOException $e) {
            error_log('Error en AuthController::login - ' . $e->getMessage());
            $this->redirigir('index.php?action=login&error=server_error');
        }

        // Verificación criptográfica del hash
        if ($usuario && password_verify($password, (string) $usuario['password'])) {
            SessionGuard::iniciarSesion();
            session_regenerate_id(true);   // evita la fijación de sesión

            $_SESSION['user_id']    = $usuario['id'];
            $_SESSION['user_name']  = $usuario['usuario'];
            $_SESSION['user_email'] = $usuario['email'];
            $_SESSION['user_rol']   = $usuario['rol'];
            $_SESSION['is_logged']  = true;

            // Patrón PRG: redirección al área privada
            $this->redirigir('index.php?action=dashboard');
        }

        // Mensaje genérico: no revela si falló el correo o la contraseña
        $this->redirigir('index.php?action=login&error=invalid_credentials');
    }

    /** Finaliza la sesión del usuario de forma segura. */
    public function logout(): void
    {
        SessionGuard::iniciarSesion();

        // Se vacía el arreglo de sesión
        $_SESSION = [];

        // Se invalida la cookie de sesión en el cliente
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires'  => time() - 42000,
                'path'     => $params['path'],
                'domain'   => $params['domain'],
                'secure'   => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite'] !== '' ? $params['samesite'] : 'Lax',
            ]);
        }

        // Se destruye la sesión en el servidor
        session_destroy();
        $this->redirigir('index.php?action=login&status=logged_out');
    }

    private function redirigir(string $url): never
    {
        header('Location: ' . $url);
        exit();
    }
}
