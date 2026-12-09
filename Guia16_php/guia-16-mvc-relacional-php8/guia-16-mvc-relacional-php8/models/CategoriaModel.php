<?php

declare(strict_types=1);

namespace App\Models;

use PDO;
use PDOException;

class CategoriaModel extends Conexion
{
    public function registrarCategoriaModel(string $tabla, array $datos): bool
    {
        try {
            $pdo = $this->conectar();
            if ($pdo === null) {
                return false;
            }

            $sql = "INSERT INTO {$tabla} (nombre, descripcion, estado)
                    VALUES (:nombre, :descripcion, 1)";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':nombre', $datos['nombre'], PDO::PARAM_STR);
            $stmt->bindParam(':descripcion', $datos['descripcion'], PDO::PARAM_STR);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en CategoriaModel::registrarCategoriaModel: " . $e->getMessage());
            return false;
        }
    }

    public function obtenerCategoriasModel(): array
    {
        try {
            $pdo = $this->conectar();
            if ($pdo === null) {
                return [];
            }

            $sql = "SELECT id, nombre, descripcion, estado, created_at
                    FROM categorias
                    WHERE estado = 1
                    ORDER BY nombre ASC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        } catch (PDOException $e) {
            error_log("Error en CategoriaModel::obtenerCategoriasModel: " . $e->getMessage());
            return [];
        }
    }

    public function obtenerPorId(int $id): array|false
    {
        try {
            $pdo = $this->conectar();
            if ($pdo === null) {
                return false;
            }

            $sql = "SELECT id, nombre, descripcion, estado
                    FROM categorias
                    WHERE id = :id AND estado = 1";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en CategoriaModel::obtenerPorId: " . $e->getMessage());
            return false;
        }
    }
}
