<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\EmpresaModel;
use PDOException;

class EmpresaController
{
    private EmpresaModel $model;

    public function __construct(?EmpresaModel $model = null)
    {
        $this->model = $model ?? new EmpresaModel();
    }

    public function mostrarFormulario(): void
    {
        $empresas = [];
        try {
            $empresas = $this->model->obtenerEmpresas();
        } catch (PDOException $e) {
            $mensajeError = $e->getMessage();
            require_once __DIR__ . '/../views/error.php';
            return;
        }

        require_once __DIR__ . '/../views/registro_empresa.php';
    }

    public function procesarRegistro(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $mensajeError = "Petición rechazada en el Controlador: método HTTP no válido.";
            require_once __DIR__ . '/../views/error.php';
            return;
        }

        $nitRaw = $_POST['nit'] ?? null;
        $razonSocialRaw = $_POST['razon_social'] ?? null;
        $ciudadRaw = $_POST['ciudad'] ?? null;
        $correoRaw = $_POST['correo'] ?? null;

        $nit = is_string($nitRaw) ? trim(filter_var($nitRaw, FILTER_SANITIZE_FULL_SPECIAL_CHARS)) : '';
        $razonSocial = is_string($razonSocialRaw) ? trim(filter_var($razonSocialRaw, FILTER_SANITIZE_FULL_SPECIAL_CHARS)) : '';
        $ciudad = is_string($ciudadRaw) ? trim(filter_var($ciudadRaw, FILTER_SANITIZE_FULL_SPECIAL_CHARS)) : '';
        $correo = is_string($correoRaw) ? filter_var(trim($correoRaw), FILTER_VALIDATE_EMAIL) : false;

        if ($nit === '' || strlen($nit) < 5 || $razonSocial === '' || strlen($razonSocial) < 3 || $ciudad === '' || $correo === false) {
            $mensajeError = "Petición rechazada en el Controlador: datos de empresa inválidos o incompletos.";
            require_once __DIR__ . '/../views/error.php';
            return;
        }

        try {
            $registrado = $this->model->registrarEmpresa($nit, $razonSocial, $ciudad, $correo);
            if (!$registrado) {
                $mensajeError = "No fue posible registrar la empresa cliente.";
                require_once __DIR__ . '/../views/error.php';
                return;
            }

            $mensajeExito = "Empresa registrada correctamente en el sistema para Girardot.";
            $empresas = $this->model->obtenerEmpresas();
            require_once __DIR__ . '/../views/registro_empresa.php';
        } catch (PDOException $e) {
            $mensajeError = $e->getMessage();
            require_once __DIR__ . '/../views/error.php';
        }
    }
}
