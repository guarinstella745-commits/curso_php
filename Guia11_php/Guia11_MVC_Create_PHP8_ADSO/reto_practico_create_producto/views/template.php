<?php
ob_start();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Módulo CREATE - Entidad Producto</title>
    <link rel="stylesheet" href="public/css/estilos.css">
</head>

<body>
    <header>
        <h1>Gestión de Productos - MVC</h1>
    </header>

    <?php include 'views/modules/nav.php'; ?>

    <main class="contenedor-principal">
        <?php
        $controller = new \App\Controllers\ProductoController();
        $controller->traerPaginaController();
        ?>
    </main>

    <footer>
        <p>&copy; <?php echo date('Y'); ?> Programa ADSO - SENA.</p>
    </footer>
</body>

</html>
<?php
ob_end_flush();
?>
