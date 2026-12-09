<?php

declare(strict_types=1);

use App\Controllers\FormularioController;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proyecto MVC PHP 8.x - curso_php_mvc (Guía 13 SENA ADSO)</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; margin: 0; background: #f4f6f9; color: #1f2937; }
        header { background: #0f766e; color: #fff; padding: 1rem 2rem; }
        nav { background: #115e59; padding: 0.75rem 2rem; display: flex; gap: 1.5rem; }
        nav a { color: #fff; text-decoration: none; font-weight: 600; }
        nav a:hover { text-decoration: underline; }
        main { max-width: 1050px; margin: 2rem auto; background: #fff; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { border: 1px solid #d1d5db; padding: 0.75rem; text-align: left; }
        th { background: #f3f4f6; }
        tr:nth-child(even) { background: #f9fafb; }
        .badge { display: inline-block; padding: 0.2rem 0.55rem; border-radius: 999px; font-size: 0.8rem; font-weight: 700; background: #ccfbf1; color: #115e59; }
        .form-group { margin-bottom: 1rem; }
        label { display: block; font-weight: 600; margin-bottom: 0.35rem; }
        input, select { width: 100%; max-width: 400px; padding: 0.5rem; border: 1px solid #cbd5e1; border-radius: 4px; }
        button { background: #0f766e; color: #fff; border: none; padding: 0.6rem 1.2rem; border-radius: 4px; cursor: pointer; font-weight: 600; }
        .alert { padding: 0.75rem 1rem; border-radius: 4px; margin-top: 1rem; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
        .alert-danger { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
    </style>
</head>
<body>
    <header>
        <h1>Gestión de Usuarios - Base de Datos: curso_php_mvc (SENA ADSO)</h1>
    </header>
    <?php require_once 'views/modules/nav.php'; ?>
    <main>
        <?php
        $mvc = new FormularioController();
        $mvc->traerPaginaController();
        ?>
    </main>
</body>
</html>
