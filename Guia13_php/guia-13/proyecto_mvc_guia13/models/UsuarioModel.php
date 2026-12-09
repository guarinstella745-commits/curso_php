<?php

declare(strict_types=1);

namespace App\Models;

use PDO;
use PDOException;

class UsuarioModel extends Conexion
{
    public static function registrarUsuarioModel(string $tabla, array $datos): bool
    {
        $conexion = (new self())->conectar();
        if ($conexion === null) {
            return false;
        }

        try {
            $sql = "INSERT INTO {$tabla} (usuario, email, password, rol) VALUES (:usuario, :email, :password, :rol)";
            $stmt = $conexion->prepare($sql);
            $rol = $datos['rol'] ?? 'CLIENTE';
            $stmt->bindParam(':usuario', $datos['usuario'], PDO::PARAM_STR);
            $stmt->bindParam(':email', $datos['email'], PDO::PARAM_STR);
            $stmt->bindParam(':password', $datos['password'], PDO::PARAM_STR);
            $stmt->bindParam(':rol', $rol, PDO::PARAM_STR);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log('Error en UsuarioModel::registrarUsuarioModel: ' . $e->getMessage());
            return false;
        }
    }

    public static function validarUsuarioModel(string $email): array|false
    {
        $conexion = (new self())->conectar();
        if ($conexion === null) {
            return false;
        }

        try {
            $sql = "SELECT id, usuario, email, password, rol FROM usuarios WHERE email = :email LIMIT 1";
            $stmt = $conexion->prepare($sql);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->execute();

            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log('Error en UsuarioModel::validarUsuarioModel: ' . $e->getMessage());
            return false;
        }
    }

    // Método requerido por la Guía 13: Lectura multirregistro con fetchAll(PDO::FETCH_ASSOC)
    public function obtenerTodosUsuarios(): array
    {
        try {
            $pdo = $this->conectar();

            if ($pdo === null) {
                return [];
            }

            $sql = "SELECT id, usuario, email, rol, creado_en FROM usuarios ORDER BY id DESC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute();

            // fetchAll con FETCH_ASSOC retorna matriz asociativa pura
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log('Error en UsuarioModel::obtenerTodosUsuarios: ' . $e->getMessage());
            return [];
        }
    }
}
