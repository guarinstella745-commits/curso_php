<?php

declare(strict_types=1);
?>
<nav>
    <a href="index.php?action=login">Login</a>
    <a href="index.php?action=registro">Registro</a>
    <a href="index.php?action=dashboard">Dashboard</a>
    <a href="index.php?action=usuarios">Usuarios</a>
    <a href="index.php?action=categoria_registrar">Categorías</a>
    <a href="index.php?action=producto_registrar">Registrar Producto</a>
    <a href="index.php?action=productos_listado">Inventario (JOIN)</a>
    <?php if (isset($_SESSION['usuario_id'])): ?>
        <a href="index.php?action=salir">Salir</a>
    <?php endif; ?>
</nav>
<hr>
