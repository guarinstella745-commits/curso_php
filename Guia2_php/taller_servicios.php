<?php
declare(strict_types=1);

$empresa = "Río Magdalena Servicios Digitales";
$fundacion = 2021;

$servicio = [
    "nombre" => "Landing Page y Catálogo Web PYME",
    "precio" => 1200000,
    "disponible" => true,
    "categoria" => "Desarrollo Web"
];

$servicioObj = (object) $servicio;

echo "<h2>Ficha Técnica - {$empresa}</h2>";
echo "Año de fundación: {$fundacion}<br>";
echo "Servicio: {$servicioObj->nombre}<br>";
echo "Categoría: {$servicioObj->categoria}<br>";
echo "Precio: $" . number_format($servicioObj->precio, 0, ",", ".") . " COP<br>";
echo "Disponible: " . ($servicioObj->disponible ? "Sí" : "No") . "<br>";
?>