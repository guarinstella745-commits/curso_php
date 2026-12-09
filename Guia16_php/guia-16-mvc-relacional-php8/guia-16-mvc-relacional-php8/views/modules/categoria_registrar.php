<?php

declare(strict_types=1);

use App\Controllers\CategoriaController;
use function Views\e;

CategoriaController::registrarCategoriaController();
$categorias = CategoriaController::listarCategoriasActivasController();
?>
<div>
    <h2>Registrar Nueva Categoría</h2>
    <form action="" method="POST">
        <div class="form-row">
            <label for="nombre">Nombre de la Categoría:</label>
            <input type="text" name="nombre" id="nombre" required>
        </div>
        <div class="form-row">
            <label for="descripcion">Descripción:</label>
            <input type="text" name="descripcion" id="descripcion" required>
        </div>
        <button type="submit">Guardar Categoría</button>
    </form>

    <h3>Categorías Activas</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($categorias)): ?>
                <tr>
                    <td colspan="3">No hay categorías registradas.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($categorias as $cat): ?>
                    <tr>
                        <td><?= e((string) $cat['id']) ?></td>
                        <td><?= e((string) $cat['nombre']) ?></td>
                        <td><?= e((string) ($cat['descripcion'] ?? '')) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
