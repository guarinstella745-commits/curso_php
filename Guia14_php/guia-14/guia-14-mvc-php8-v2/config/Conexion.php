<?php

declare(strict_types=1);

namespace App\Config;

use PDO;
use PDOException;

class Conexion
{
    private string $host = 'localhost';
    private string $db = 'curso_php_mvc';
    private string $user = 'root3306';
    private string $pass = '';
    private string $charset = 'utf8mb4';

    public function conectar(): ?PDO
    {
        $dsn = "mysql:host={$this->host};dbname={$this->db};charset={$this->charset}";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        try {
            return new PDO($dsn, $this->user, $this->pass, $options);
        } catch (PDOException $e) {
            error_log("Error de conexion a curso_php_mvc: " . $e->getMessage());
            return null;
        }
    }
}
