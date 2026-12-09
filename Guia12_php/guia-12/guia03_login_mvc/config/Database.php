<?php

declare(strict_types=1);

namespace Config;

use PDO;
use PDOException;

/**
 * Configuración y fábrica de la conexión PDO a MySQL.
 * Los valores pueden sobreescribirse con variables de entorno
 * (DB_HOST, DB_NAME, DB_USER, DB_PASS); si no existen se usan los de laboratorio.
 */
class Database
{
    private string $host = 'localhost';
    private string $dbName = 'curso_php_mvc';
    private string $username = 'root3306';
    private string $password = '';
    private string $charset = 'utf8mb4';

    public function __construct()
    {
        $this->host = getenv('DB_HOST') ?: 'localhost';
        $this->dbName = getenv('DB_NAME') ?: 'curso_php_mvc';
        $this->username = getenv('DB_USER') ?: 'root';
        $this->password = getenv('DB_PASS') !== false ? (string) getenv('DB_PASS') : '';
    }

    public function conectar(): PDO
    {
        $conexion = "mysql:host={$this->host};dbname={$this->dbName};charset={$this->charset}";
        $opciones = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        try {
            return new PDO($conexion, $this->username, $this->password, $opciones);
        } catch (PDOException $e) {
            error_log('Error de Conexión: ' . $e->getMessage());
            throw new PDOException('No fue posible establecer la conexión con la base de datos.');
        }
    }
}
