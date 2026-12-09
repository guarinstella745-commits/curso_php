<section>
    <h2>Registro de Producto</h2>

    <form method="post">
        <div>
            <label for="codigo">Código del Producto</label>
            <input type="text" id="codigo" name="codigo" maxlength="30" required>
        </div>

        <div>
            <label for="nombre">Nombre del Producto</label>
            <input type="text" id="nombre" name="nombre" maxlength="100" required>
        </div>

        <div>
            <label for="precio">Precio Unitario</label>
            <input type="number" id="precio" name="precio" step="0.01" min="0" required>
        </div>

        <div>
            <label for="stock">Stock Inicial</label>
            <input type="number" id="stock" name="stock" min="0" required>
        </div>

        <button type="submit">Guardar Producto</button>
    </form>

    <?php
    \App\Controllers\ProductoController::registrarProductoController();
    ?>
</section>
