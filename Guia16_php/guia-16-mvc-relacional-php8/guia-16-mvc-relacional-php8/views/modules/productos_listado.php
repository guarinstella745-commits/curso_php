<?php

declare(strict_types=1);

use App\Controllers\ProductoController;
use function Views\e;

$controller = new ProductoController();
$productos = $controller->listarProductosConCategoriasController();
$msg = $_GET['msg'] ?? '';
?>
<div>
    <h2>Inventario de Productos</h2>

    <?php if ($msg === 'creado'): ?>
        <p style="color: green;"><strong>Producto registrado correctamente.</strong></p>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Código</th>
                <th>Producto</th>
                <th>Categoría</th>
                <th>Precio</th>
                <th>Stock</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($productos)): ?>
                <tr>
                    <td colspan="6">No hay productos registrados.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($productos as $p): ?>
                    <tr>
                        <td><?= e((string) $p['id']) ?></td>
                        <td><?= e((string) $p['codigo']) ?></td>
                        <td><?= e((string) $p['nombre']) ?></td>
                        <td><strong><?= e((string) $p['categoria_nombre']) ?></strong></td>
                        <td>$<?= number_format((float) $p['precio'], 2) ?></td>
                        <td><?= e((string) $p['stock']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
