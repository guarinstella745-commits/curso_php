<?php

// CODIGO IMPERATIVO O TECNICA DE CODIGO ESPAGUETI
// Archivo: 01_codigo_imperativo.php

$automovil1 = (object) ['marca' => 'Toyota', 'modelo' => 'Corolla'];
$automovil2 = (object) ['marca' => 'Hyundai', 'modelo' => 'Accent Vision'];

function mostrar($automovil): void
{
    echo "<p>Hola, soy un {$automovil->marca} modelo {$automovil->modelo}</p>";
}

mostrar($automovil1);
mostrar($automovil2);
