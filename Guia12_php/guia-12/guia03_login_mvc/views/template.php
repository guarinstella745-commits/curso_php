<?php

use App\Middleware\SessionGuard;

$autenticado = SessionGuard::estaAutenticado();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guía 12 · Autenticación MVC con PHP 8.x</title>
    <style>
        body { font-family: system-ui, sans-serif; margin: 0; background: #f4f6f8; color: #1f2933; }
        header { background: #39a900; color: #fff; padding: .75rem 1.5rem; }
        header h1 { margin: 0 0 .5rem; font-size: 1.2rem; }
        nav ul { list-style: none; display: flex; gap: 1rem; margin: 0; padding: 0; flex-wrap: wrap; }
        nav a { color: #fff; text-decoration: none; font-weight: 600; }
        nav a:hover { text-decoration: underline; }
        main { max-width: 820px; margin: 1.5rem auto; background: #fff; padding: 1.5rem; border-radius: 8px; }
        label { display: block; margin-top: .75rem; font-weight: 600; }
        input { width: 100%; padding: .5rem; margin-top: .25rem; box-sizing: border-box; }
        button { margin-top: 1rem; padding: .6rem 1.2rem; background: #39a900; color: #fff; border: 0; border-radius: 4px; cursor: pointer; }
        .alerta { padding: .75rem; border-radius: 4px; margin-bottom: 1rem; }
        .error { background: #fde8e8; color: #9b1c1c; }
        .exito { background: #e6f4ea; color: #1e6b34; }
        .aviso { background: #fff4d6; color: #7a5b00; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #d5dbe1; padding: .4rem .6rem; text-align: left; }
        footer { text-align: center; color: #64748b; padding: 1rem; font-size: .85rem; }
    </style>
</head>
<body>
    <?php include __DIR__ . '/partials/header.php'; ?>

    <main>
        <?php $this->traerPaginaController(); ?>
    </main>

    <?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
