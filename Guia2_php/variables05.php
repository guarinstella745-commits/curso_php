<?php
declare(strict_types=1);

// 1. Arreglo asociativo con clave => valor
$verduras = [
    "verdura1" => "lechuga",
    "verdura2" => "cebolla"
];

echo "Esto es una variable arreglo con propiedades: " . $verduras["verdura1"] . "<br>";

// 2. Conversion explícita (casting) a objeto stdClass
$frutas = (object) [
    "fruta1" => "pera",
    "fruta2" => "manzana"
];

// Acceso a propiedad mediante flecha simple (->)
echo "Esto es una variable objeto: " . $frutas->fruta1 . "<br>";
?>