<?php

declare(strict_types=1);

namespace App\Models;

use PDO;
use PDOException;

require_once __DIR__ . '/Conexion.php';

class ProductoModel extends Conexion
{
    public static function registrarProductoModel(string $tabla, array $datos): bool
    {
        try {
            $instancia = new self();
            $pdo = $instancia->conectar();

            if ($pdo === null) {
                return false;
            }

            $sql = "INSERT INTO {$tabla} (codigo, nombre, precio, stock) VALUES (:codigo, :nombre, :precio, :stock)";
            $stmt = $pdo->prepare($sql);

            $stmt->bindParam(':codigo', $datos['codigo'], PDO::PARAM_STR);
            $stmt->bindParam(':nombre', $datos['nombre'], PDO::PARAM_STR);
            $stmt->bindParam(':precio', $datos['precio'], PDO::PARAM_STR);
            $stmt->bindParam(':stock', $datos['stock'], PDO::PARAM_INT);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en ProductoModel::registrarProductoModel: " . $e->getMessage());
            return false;
        }
    }
}
