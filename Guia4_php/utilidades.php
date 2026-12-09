<?php
declare(strict_types=1);

/**
 * Calcula el valor del IVA a partir de un monto y una tasa (por defecto 19%).
 */
function calcularIVA(float $monto, float $tasa = 0.19): float
{
    return $monto * $tasa;
}

/**
 * Formatea una cantidad numérica con símbolo de moneda.
 */
function formatearMoneda(float $cantidad): string
{
    return '$' . number_format($cantidad, 2, ',', '.');
}

// --- Ejemplo de uso / prueba ---
$subtotal = 150000.0;
$iva = calcularIVA($subtotal);
$total = $subtotal + $iva;

echo "Subtotal: " . formatearMoneda($subtotal) . "<br>";
echo "IVA (19%): " . formatearMoneda($iva) . "<br>";
echo "Total: " . formatearMoneda($total) . "<br>";