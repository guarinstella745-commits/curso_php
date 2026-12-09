<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Enlaces;
use App\Models\UsuarioModel;

class FormularioController
{
    public function cargarPlantilla(): void
    {
        include dirname(__DIR__) . '/views/template.php';
    }

    public function traerPaginaController(): void
    {
        $action = $_GET['action'] ?? 'index';
        $respuesta = Enlaces::obtenerRutaModulo($action);
        $rutaModulo = dirname(__DIR__) . DIRECTORY_SEPARATOR . $respuesta;

        include $rutaModulo;
    }

    public static function registrarUsuarioController(): void
    {
        if (!isset($_POST['usuario'])) {
            return;
        }

        $usuario = filter_input(INPUT_POST, 'usuario', FILTER_SANITIZE_SPECIAL_CHARS);
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $passwordRaw = $_POST['password'] ?? '';

        if (empty($usuario) || empty($email) || empty($passwordRaw)) {
            echo '<div class="alerta-error">Todos los campos son obligatorios.</div>';
            return;
        }

        $datos = [
            'usuario'  => trim((string) $usuario),
            'email'    => trim((string) $email),
            'password' => password_hash($passwordRaw, PASSWORD_DEFAULT),
        ];

        $respuesta = UsuarioModel::registrarUsuarioModel('usuarios', $datos);

        if ($respuesta) {
            header('Location: index.php?action=ok');
            exit();
        } else {
            echo '<div class="alerta-error">Error al registrar el usuario (el usuario o correo ya existe).</div>';
        }
    }
}
