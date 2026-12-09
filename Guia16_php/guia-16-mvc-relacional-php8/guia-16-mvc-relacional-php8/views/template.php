<?php

declare(strict_types=1);

use App\Controllers\FormularioController;
use App\Middleware\SessionGuard;

SessionGuard::iniciarSesion();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relaciones 1:N MVC PHP 8 - Guía 16</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        nav a { margin-right: 12px; text-decoration: none; font-weight: bold; }
        table { border-collapse: collapse; width: 100%; margin-top: 15px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #f4f4f4; }
        .form-row { margin-bottom: 10px; }
        label { display: inline-block; width: 170px; }
    </style>
</head>
<body>
    <?php include __DIR__ . '/modules/nav.php'; ?>

    <main>
        <?php
        $mvc = new FormularioController();
        $mvc->traerPaginaController();
        ?>
    </main>
</body>
</html>
