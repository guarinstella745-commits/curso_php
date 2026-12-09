<?php
declare(strict_types=1);

// Componente Backend con Strict Types en PHP 8.x
function calcularValorStock(int $cantidad, float $precioUnitario): float
{
    return $cantidad * $precioUnitario;
}

$producto = [
    "sku" => "PROD-GIR-104",
    "descripcion" => "Aire Acondicionado Inverter 12000 BTU",
    "stock" => 15,
    "precio_costo" => 1450000.50,
    "activo" => true
];

// Casting explícito a stdClass
$prodObj = (object) $producto;

// Cálculo con tipado estricto
$totalStock = calcularValorStock($prodObj->stock, $prodObj->precio_costo);

echo "<h1>REPORTE DE INVENTARIO SUCURSAL GIRARDOT</h1>";
echo "SKU: " . $prodObj->sku . "<br>";
echo "Producto: " . $prodObj->descripcion . "<br>";
echo "Unidades en Stock: " . $prodObj->stock . "<br>";
echo "Valor Total Stock: $" . number_format($totalStock, 2) . " COP<br><hr>";

echo "<h3>Auditoría de Memoria del Objeto de Dominio:</h3>";
var_dump($prodObj);
?>