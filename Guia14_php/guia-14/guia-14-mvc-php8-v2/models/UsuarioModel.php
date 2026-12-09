<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Conexion;
use PDO;
use PDOException;

class UsuarioModel extends Conexion
{
    // Obtener todos los usuarios activos (adaptado a columnas rol y creado_en)
    public function obtenerTodosUsuarios(): array
    {
        try {
            $pdo = $this->conectar();
            if ($pdo === null) {
                return [];
            }

            $sql = "SELECT id, usuario, email, rol, creado_en
                    FROM usuarios
                    WHERE activo = 1
                    ORDER BY id DESC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en UsuarioModel::obtenerTodosUsuarios: " . $e->getMessage());
            return [];
        }
    }

    // Obtener usuario por email (solo activos)
    public function obtenerPorEmail(string $email): array|false
    {
        try {
            $pdo = $this->conectar();
            if ($pdo === null) {
                return false;
            }

            $sql = "SELECT id, usuario, email, password, rol
                    FROM usuarios
                    WHERE email = :email AND activo = 1
                    LIMIT 1";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->execute();

            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en UsuarioModel::obtenerPorEmail: " . $e->getMessage());
            return false;
        }
    }

    // Consultar usuario por ID para precarga de formulario (Fase 1 UPDATE)
    public function obtenerUsuarioPorId(int $id): array|false
    {
        try {
            $pdo = $this->conectar();
            if ($pdo === null) {
                return false;
            }

            $sql = "SELECT id, usuario, email, rol
                    FROM usuarios
                    WHERE id = :id AND activo = 1";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en UsuarioModel::obtenerUsuarioPorId: " . $e->getMessage());
            return false;
        }
    }

    // Actualizar datos del usuario (Fase 2 UPDATE)
    public function actualizarUsuario(int $id, array $datos): bool
    {
        try {
            $pdo = $this->conectar();
            if ($pdo === null) {
                return false;
            }

            $sql = "UPDATE usuarios
                    SET usuario = :usuario, email = :email
                    WHERE id = :id AND activo = 1";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->bindParam(':usuario', $datos['usuario'], PDO::PARAM_STR);
            $stmt->bindParam(':email', $datos['email'], PDO::PARAM_STR);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en UsuarioModel::actualizarUsuario: " . $e->getMessage());
            return false;
        }
    }

    // Borrado logico (Soft Delete)
    public function eliminarUsuario(int $id): bool
    {
        try {
            $pdo = $this->conectar();
            if ($pdo === null) {
                return false;
            }

            $sql = "UPDATE usuarios SET activo = 0 WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en UsuarioModel::eliminarUsuario: " . $e->getMessage());
            return false;
        }
    }
}
