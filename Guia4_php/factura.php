<?php
declare(strict_types=1);

/**
 * Itera sobre los productos del carrito, calcula el subtotal,
 * aplica el porcentaje de descuento y retorna el total a pagar.
 *
 * @param array<int, array{nombre: string, precio: float, cantidad: int}> $productos
 * @param float $descuento Porcentaje de descuento (ej. 10.0 = 10%)
 */
function procesarPedido(array $productos, float $descuento): float
{
    $subtotal = 0.0;

    foreach ($productos as $producto) {
        $precio = (float) ($producto['precio'] ?? 0.0);
        $cantidad = (int) ($producto['cantidad'] ?? 0);
        $subtotal += $precio * $cantidad;
    }

    $descuentoLimitado = max(0.0, min(100.0, $descuento));
    $montoDescuento = $subtotal * ($descuentoLimitado / 100.0);
    $totalPagar = $subtotal - $montoDescuento;

    return max(0.0, $totalPagar);
}

/**
 * Formatea un valor numérico como moneda local.
 */
function formatearPrecio(float $valor): string
{
    return '$' . number_format($valor, 2, ',', '.');
}

// --- Datos de ejemplo del carrito ---
$carrito = [
    ['nombre' => 'Teclado Mecánico', 'precio' => 180000.0, 'cantidad' => 1],
    ['nombre' => 'Mouse Inalámbrico', 'precio' => 65000.0, 'cantidad' => 2],
    ['nombre' => 'Cable USB-C', 'precio' => 25000.0, 'cantidad' => 1],
];

$porcentajeDescuento = 10.0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Factura - Sistema de Facturación</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 24px;
        }
        .factura {
            max-width: 640px;
            margin: 0 auto;
            background: #ffffff;
            padding: 24px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }
        h1 {
            margin-top: 0;
            font-size: 1.4rem;
            color: #1f2937;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 16px 0;
        }
        th, td {
            padding: 10px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
        }
        th {
            background-color: #f9fafb;
            color: #374151;
        }
        .resumen p {
            margin: 6px 0;
            text-align: right;
        }
        .total {
            font-size: 1.15rem;
            font-weight: bold;
            color: #111827;
        }
    </style>
</head>
<body>
    <div class="factura">
        <h1>Resumen de Factura</h1>
        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Cant.</th>
                    <th>Precio Unit.</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($carrito as $item): ?>
                    <?php $itemSubtotal = ((float) $item['precio']) * ((int) $item['cantidad']); ?>
                    <tr>
                        <td><?= htmlspecialchars((string) $item['nombre'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= (int) $item['cantidad'] ?></td>
                        <td><?= formatearPrecio((float) $item['precio']) ?></td>
                        <td><?= formatearPrecio($itemSubtotal) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="resumen">
            <p>Descuento aplicado: <?= number_format($porcentajeDescuento, 1) ?>%</p>
            <p class="total">Total a pagar: <?= formatearPrecio(procesarPedido($carrito, $porcentajeDescuento)) ?></p>
        </div>
    </div>
</body>
</html>