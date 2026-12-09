<?php

declare(strict_types=1);

namespace App\Models;

use Config\Database;
use PDO;
use PDOException;

class Conexion
{
    public function conectar(): ?PDO
    {
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=%s',
            Database::HOST,
            Database::DB_NAME,
            Database::CHARSET
        );

        try {
            $pdo = new PDO($dsn, Database::USER, Database::PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
            return $pdo;
        } catch (PDOException $e) {
            error_log('Error de conexión PDO: ' . $e->getMessage());
            return null;
        }
    }
}
