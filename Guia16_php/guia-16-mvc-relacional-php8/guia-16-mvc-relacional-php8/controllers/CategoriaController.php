<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\CategoriaModel;

class CategoriaController
{
    public static function registrarCategoriaController(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['nombre'])) {
            return;
        }

        $datos = [
            'nombre'      => trim((string) ($_POST['nombre'] ?? '')),
            'descripcion' => trim((string) ($_POST['descripcion'] ?? '')),
        ];

        if ($datos['nombre'] === '') {
            echo '<div class="alert alert-warning mt-3">El nombre de la categoría es obligatorio.</div>';
            return;
        }

        $categoriaModel = new CategoriaModel();
        $respuesta = $categoriaModel->registrarCategoriaModel('categorias', $datos);

        if ($respuesta) {
            echo '<div class="alert alert-success mt-3">Categoría registrada correctamente.</div>';
        } else {
            echo '<div class="alert alert-danger mt-3">Error al registrar la categoría (verifique si ya existe).</div>';
        }
    }

    public static function listarCategoriasActivasController(): array
    {
        $categoriaModel = new CategoriaModel();
        return $categoriaModel->obtenerCategoriasModel();
    }
}
