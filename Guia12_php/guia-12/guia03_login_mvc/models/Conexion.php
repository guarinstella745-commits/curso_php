<?php

declare(strict_types=1);

namespace App\Models;

use Config\Database;
use PDO;

/**
 * Clase base de los modelos: entrega una conexión PDO lista para usar.
 */
class Conexion
{
    protected function conectar(): PDO
    {
        return (new Database())->conectar();
    }
}
