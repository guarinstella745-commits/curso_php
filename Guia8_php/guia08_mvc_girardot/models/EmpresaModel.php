<?php
declare(strict_types=1);

namespace App\Models;

use PDO;
use PDOException;

class EmpresaModel
{
    private PDO $conexion;

    public function __construct(?PDO $conexion = null)
    {
        if ($conexion instanceof PDO) {
            $this->conexion = $conexion;
            return;
        }

        try {
            $dsn = "mysql:host=localhost;dbname=sena_adso_db;charset=utf8mb4";
            $this->conexion = new PDO($dsn, "adso_user", "SeguraPass2026!", [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            error_log("Error de conexión a BD en el Modelo: " . $e->getMessage());
            throw new PDOException("Error interno en la capa de datos.");
        }
    }

    public function registrarEmpresa(string $nit, string $razonSocial, string $ciudad, string $correo): bool
    {
        try {
            $sql = "INSERT INTO empresas_clientes (nit, razon_social, ciudad, correo)
                    VALUES (:nit, :razon_social, :ciudad, :correo)";
            $stmt = $this->conexion->prepare($sql);
            $stmt->bindValue(':nit', $nit, PDO::PARAM_STR);
            $stmt->bindValue(':razon_social', $razonSocial, PDO::PARAM_STR);
            $stmt->bindValue(':ciudad', $ciudad, PDO::PARAM_STR);
            $stmt->bindValue(':correo', $correo, PDO::PARAM_STR);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error al registrar empresa en el Modelo: " . $e->getMessage());
            throw new PDOException("Error interno en la capa de datos al guardar la empresa.");
        }
    }

    public function obtenerEmpresas(): array
    {
        try {
            $sql = "SELECT id_empresa, nit, razon_social, ciudad, correo, fecha_registro
                    FROM empresas_clientes
                    ORDER BY id_empresa DESC";
            $stmt = $this->conexion->query($sql);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Error al consultar empresas en el Modelo: " . $e->getMessage());
            throw new PDOException("Error interno en la capa de datos al consultar empresas.");
        }
    }
}
