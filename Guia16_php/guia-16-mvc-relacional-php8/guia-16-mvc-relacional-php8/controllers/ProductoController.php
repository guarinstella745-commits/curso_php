<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\CategoriaModel;
use App\Models\ProductoModel;

class ProductoController
{
    public function mostrarFormularioCrear(): array
    {
        $categoriaModel = new CategoriaModel();
        return $categoriaModel->obtenerCategoriasModel();
    }

    public function registrarProductoController(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['nombre'])) {
            return;
        }

        $categoriaId = filter_input(INPUT_POST, 'categoria_id', FILTER_VALIDATE_INT);
        $codigo = trim((string) filter_input(INPUT_POST, 'codigo', FILTER_DEFAULT));
        $nombre = trim((string) filter_input(INPUT_POST, 'nombre', FILTER_DEFAULT));
        $precio = filter_input(INPUT_POST, 'precio', FILTER_VALIDATE_FLOAT);
        $stock = filter_input(INPUT_POST, 'stock', FILTER_VALIDATE_INT);

        if (
            $categoriaId === false || $categoriaId === null || $categoriaId <= 0 ||
            $codigo === '' || $nombre === '' ||
            $precio === false || $precio === null || $precio < 0 ||
            $stock === false || $stock === null || $stock < 0
        ) {
            echo '<div class="alert alert-warning mt-3">Complete todos los campos con valores válidos y seleccione una categoría.</div>';
            return;
        }

        $productoModel = new ProductoModel();
        $success = $productoModel->registrarProductoModel('productos', [
            'categoria_id' => $categoriaId,
            'codigo'       => $codigo,
            'nombre'       => $nombre,
            'precio'       => $precio,
            'stock'        => $stock,
        ]);

        if ($success) {
            header('Location: index.php?action=productos_listado&msg=creado');
            exit;
        }

        echo '<div class="alert alert-danger mt-3">No se pudo registrar el producto. Revise el código o la categoría seleccionada.</div>';
    }

    public function listarProductosConCategoriasController(): array
    {
        $productoModel = new ProductoModel();
        return $productoModel->listarProductosConCategoriasModel();
    }
}
