<?php

declare(strict_types=1);

namespace App\Models;

use PDO;
use PDOException;

class UsuarioModel extends Conexion
{
    /** Roles permitidos por el sistema (coinciden con el ENUM de la tabla). */
    public const ROLES_VALIDOS = ['ADMIN', 'OPERADOR', 'CLIENTE'];

    /**
     * CREATE: registra un usuario guardando la contraseña con password_hash().
     * Retorna false si el correo ya existe o si ocurre un error de consulta.
     */
    public function registrarUsuarioModel(
        string $usuario,
        string $email,
        string $password,
        string $rol = 'CLIENTE'
    ): bool {
        if (!in_array($rol, self::ROLES_VALIDOS, true)) {
            $rol = 'CLIENTE';
        }

        $sql = 'INSERT INTO usuarios (usuario, email, password, rol)
                VALUES (:usuario, :email, :password, :rol)';

        try {
            $stmt = $this->conectar()->prepare($sql);
            $stmt->bindValue(':usuario', $usuario, PDO::PARAM_STR);
            $stmt->bindValue(':email', $email, PDO::PARAM_STR);
            $stmt->bindValue(':password', password_hash($password, PASSWORD_BCRYPT), PDO::PARAM_STR);
            $stmt->bindValue(':rol', $rol, PDO::PARAM_STR);
            return $stmt->execute();
        } catch (PDOException $e) {
            // Violación de clave única (correo duplicado) o error de consulta
            error_log('Error en UsuarioModel::registrarUsuarioModel - ' . $e->getMessage());
            return false;
        }
    }

    /**
     * READ puntual: busca un usuario por su correo electrónico.
     * fetch() retorna únicamente la primera fila coincidente o false si no existe.
     *
     * @return array<string, mixed>|false
     */
    public function obtenerPorEmail(string $email): array|false
    {
        $sql = 'SELECT id, usuario, email, password, rol FROM usuarios WHERE email = :email LIMIT 1';
        $stmt = $this->conectar()->prepare($sql);
        $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        $stmt->execute();
        // fetch() extrae únicamente un registro puntual
        return $stmt->fetch();
    }

    /**
     * READ múltiple (sin exponer el hash de la contraseña).
     *
     * @return array<int, array<string, mixed>>
     */
    public function listarUsuarios(): array
    {
        $sql = 'SELECT id, usuario, email, rol, creado_en FROM usuarios ORDER BY id ASC';
        return $this->conectar()->query($sql)->fetchAll();
    }
}
