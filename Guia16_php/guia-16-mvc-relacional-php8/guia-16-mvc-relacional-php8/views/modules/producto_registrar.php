<?php

declare(strict_types=1);

use App\Controllers\ProductoController;
use function Views\e;

$controller = new ProductoController();
$controller->registrarProductoController();
$categorias = $controller->mostrarFormularioCrear();
?>
<div>
    <h2>Registrar Nuevo Producto</h2>
    <form action="" method="POST">
        <div class="form-row">
            <label for="categoria_id">Categoría:</label>
            <select name="categoria_id" id="categoria_id" required>
                <option value="">-- Seleccione una categoría --</option>
                <?php foreach ($categorias as $cat): ?>
                    <option value="<?= e((string) $cat['id']) ?>">
                        <?= e((string) $cat['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-row">
            <label for="codigo">Código:</label>
            <input type="text" name="codigo" id="codigo" required>
        </div>

        <div class="form-row">
            <label for="nombre">Nombre del Producto:</label>
            <input type="text" name="nombre" id="nombre" required>
        </div>

        <div class="form-row">
            <label for="precio">Precio ($):</label>
            <input type="number" step="0.01" min="0" name="precio" id="precio" required>
        </div>

        <div class="form-row">
            <label for="stock">Stock Inicial:</label>
            <input type="number" min="0" name="stock" id="stock" required>
        </div>

        <button type="submit">Guardar Producto</button>
    </form>
</div>
