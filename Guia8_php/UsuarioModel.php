<?php
declare(strict_types=1);

namespace App\Models;

// src/Models/UsuarioModel.php

use PDO;
use PDOException;

class UsuarioModel {
    private PDO $conexion;

    public function __construct() {
        try {
            // Conexión segura POO mediante PDO
            $dsn = "mysql:host=localhost;dbname=sena_adso_db;charset=utf8mb4";
            $this->conexion = new PDO($dsn, "adso_user", "SeguraPass2026!", [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]);
        } catch (PDOException $e) {
            // Registro silencioso en log del servidor (sin exponer detalles a la vista)
            error_log("Error de conexión a BD en el Modelo: " . $e->getMessage());
            throw new PDOException("Error interno en la capa de datos.");
        }
    }

    public function obtenerPorId(int $id): ?array {
        // Capa de Protección de BD: Consultas Preparadas
        $sql = "SELECT id_usuario, nombre, email, rol FROM usuarios WHERE id_usuario = :id";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $resultado = $stmt->fetch();
        return $resultado !== false ? $resultado : null;
    }
}
