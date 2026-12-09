<?php
declare(strict_types=1);

// Oferta Turística de Girardot
$empresa = "Girardot Travel & Tours";
$fundacion = 2018;

$servicio = [
    "nombre" => "Paseo Náutico por el Río Magdalena",
    "precio_cop" => 85000,
    "disponible" => true,
    "categoria" => "Ecoturismo"
];

// Casting a objeto stdClass
$servicioObj = (object) $servicio;

echo "<h2>Ficha Técnica del Servicio - {$empresa} (Fundada en {$fundacion})</h2>";
echo "<b>Servicio:</b> " . $servicioObj->nombre . "<br>";
echo "<b>Precio COP:</b> $" . number_format($servicioObj->precio_cop, 2) . "<br>";
echo "<b>Categoría:</b> " . $servicioObj->categoria . "<br>";
echo "<b>Estado:</b> " . ($servicioObj->disponible ? "Disponible" : "Agotado") . "<br><br>";

echo "<h3>Inspección Diagnóstica de Memoria:</h3>";
var_dump($servicioObj);
?>