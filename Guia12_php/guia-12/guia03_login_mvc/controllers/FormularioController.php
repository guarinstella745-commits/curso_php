<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Enlaces;
use App\Models\UsuarioModel;
use App\Middleware\SessionGuard;
use App\Controllers\AuthController;

class FormularioController
{
    /**
     * Rutas privadas. null = basta con estar autenticado;
     * un arreglo = roles que pueden entrar.
     *
     * @var array<string, array<int, string>|null>
     */
    private const RUTAS_PROTEGIDAS = [
        'dashboard' => null,
        'panel'     => ['CLIENTE', 'ADMIN'],
        'usuarios'  => ['ADMIN', 'OPERADOR'],
        'admin'     => ['ADMIN'],
    ];

    /**
     * Punto de entrada: primero procesa acciones (que pueden redirigir),
     * luego aplica la guardia y, solo al final, imprime la plantilla.
     * Así ningún header() se emite después de haber enviado HTML.
     */
    public function cargarPlantilla(): void
    {
        SessionGuard::iniciarSesion();

        $action = $this->accionActual();
        $this->procesarAcciones($action);
        $this->aplicarGuardia($action);

        include dirname(__DIR__) . '/views/template.php';
    }

    /** Resuelve e incluye la vista pedida (se llama desde template.php). */
    public function traerPaginaController(): void
    {
        $respuesta = Enlaces::obtenerRutaModulo($this->accionActual());
        $rutaModulo = dirname(__DIR__) . DIRECTORY_SEPARATOR . $respuesta;

        include $rutaModulo;
    }

    private function accionActual(): string
    {
        $action = $_GET['action'] ?? 'index';
        return is_string($action) ? $action : 'index';
    }

    private function procesarAcciones(string $action): void
    {
        switch ($action) {
            case 'validarLogin':
                (new AuthController())->login();
                break;
            case 'salir':
            case 'logout':
                (new AuthController())->logout();
                break;
            case 'registrarUsuario':
                $this->registrar();
                break;
        }
    }

    private function aplicarGuardia(string $action): void
    {
        if (!array_key_exists($action, self::RUTAS_PROTEGIDAS)) {
            return;
        }

        $roles = self::RUTAS_PROTEGIDAS[$action];

        if ($roles === null) {
            SessionGuard::proteger();
        } else {
            SessionGuard::protegerPorRol($roles);
        }
    }

    /** Registro de usuario nuevo (siempre con rol CLIENTE). */
    private function registrar(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            $this->redirigir('index.php?action=registro');
        }

        $usuario   = $this->campo('usuario');
        $email     = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
        $password  = $this->campo('password', false);
        $confirmar = $this->campo('password_confirm', false);

        if ($usuario === '' || mb_strlen($usuario) > 50 || $email === false || $email === null) {
            $this->redirigir('index.php?action=registro&error=datos_invalidos');
        }
        if (strlen($password) < 8) {
            $this->redirigir('index.php?action=registro&error=password_corta');
        }
        if (!hash_equals($password, $confirmar)) {
            $this->redirigir('index.php?action=registro&error=password_distinta');
        }

        $registrado = (new UsuarioModel())->registrarUsuarioModel($usuario, $email, $password);

        if ($registrado) {
            $this->redirigir('index.php?action=login&status=registered');
        }
        $this->redirigir('index.php?action=registro&error=duplicado');
    }

    private function campo(string $nombre, bool $recortar = true): string
    {
        $valor = $_POST[$nombre] ?? '';
        if (!is_string($valor)) {
            return '';
        }
        return $recortar ? trim($valor) : $valor;
    }

    private function redirigir(string $url): never
    {
        header('Location: ' . $url);
        exit();
    }
}
