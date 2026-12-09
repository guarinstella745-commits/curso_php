<?php
declare(strict_types=1);

namespace App\Config;

use PDO;
use PDOException;

class Conexion
{
    public static function obtenerConexion(): PDO
    {
        $host = "localhost";
        $db = "sena_adso_db";
        $user = "adso_user";
        $pass = "SeguraPass2026!";
        $dsn = "mysql:host={$host};dbname={$db};charset=utf8mb4";

        try {
            return new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            error_log("Error de conexión a BD en el Modelo: " . $e->getMessage());
            throw new PDOException("Error interno en la capa de datos.");
        }
    }
}
