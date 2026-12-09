<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Enlaces;
use App\Models\ProductoModel;

class ProductoController
{
    public function cargarPlantilla(): void
    {
        include dirname(__DIR__) . '/views/template.php';
    }

    public function traerPaginaController(): void
    {
        $action = $_GET['action'] ?? 'registro_producto';
        $respuesta = Enlaces::obtenerRutaModulo($action);
        $rutaModulo = dirname(__DIR__) . DIRECTORY_SEPARATOR . $respuesta;

        include $rutaModulo;
    }

    public static function registrarProductoController(): void
    {
        if (!isset($_POST['codigo'])) {
            return;
        }

        $codigo = filter_input(INPUT_POST, 'codigo', FILTER_SANITIZE_SPECIAL_CHARS);
        $nombre = filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_SPECIAL_CHARS);
        $precio = filter_input(INPUT_POST, 'precio', FILTER_VALIDATE_FLOAT);
        $stock  = filter_input(INPUT_POST, 'stock', FILTER_VALIDATE_INT);

        if (empty($codigo) || empty($nombre) || $precio === false || $precio < 0 || $stock === false || $stock < 0) {
            echo '<div class="alerta-error">Verifique que los datos ingresados sean válidos.</div>';
            return;
        }

        $datos = [
            'codigo' => trim((string) $codigo),
            'nombre' => trim((string) $nombre),
            'precio' => (string) $precio,
            'stock'  => (int) $stock,
        ];

        $respuesta = ProductoModel::registrarProductoModel('productos', $datos);

        if ($respuesta) {
            header('Location: index.php?action=ok');
            exit();
        } else {
            echo '<div class="alerta-error">Error al registrar el producto (el código ya existe).</div>';
        }
    }
}
