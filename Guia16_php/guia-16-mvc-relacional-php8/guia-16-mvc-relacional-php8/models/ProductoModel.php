<?php

declare(strict_types=1);

namespace App\Models;

use PDO;
use PDOException;

class ProductoModel extends Conexion
{
    public function registrarProductoModel(string $tabla, array $datos): bool
    {
        try {
            $pdo = $this->conectar();
            if ($pdo === null) {
                return false;
            }

            $sql = "INSERT INTO {$tabla} (categoria_id, codigo, nombre, precio, stock, estado)
                    VALUES (:categoria_id, :codigo, :nombre, :precio, :stock, 1)";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':categoria_id', $datos['categoria_id'], PDO::PARAM_INT);
            $stmt->bindParam(':codigo', $datos['codigo'], PDO::PARAM_STR);
            $stmt->bindParam(':nombre', $datos['nombre'], PDO::PARAM_STR);
            $stmt->bindParam(':precio', $datos['precio']);
            $stmt->bindParam(':stock', $datos['stock'], PDO::PARAM_INT);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en ProductoModel::registrarProductoModel (SQLSTATE {$e->getCode()}): " . $e->getMessage());
            return false;
        }
    }

    public function listarProductosConCategoriasModel(): array
    {
        try {
            $pdo = $this->conectar();
            if ($pdo === null) {
                return [];
            }

            $sql = "SELECT p.id,
                           p.codigo,
                           p.nombre,
                           p.precio,
                           p.stock,
                           p.categoria_id,
                           c.nombre AS categoria_nombre
                    FROM productos p
                    INNER JOIN categorias c ON p.categoria_id = c.id
                    WHERE p.estado = 1 AND c.estado = 1
                    ORDER BY p.id DESC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        } catch (PDOException $e) {
            error_log("Error en ProductoModel::listarProductosConCategoriasModel: " . $e->getMessage());
            return [];
        }
    }
}
