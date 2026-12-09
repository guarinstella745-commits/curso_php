<?php

// CODIGO IMPERATIVO O TECNICA DE CODIGO ESPAGUETI
// Archivo: 01_codigo_imperativo.php

// 1. Declaración de variables de tipo objeto (stdClass genérico)
$automovil1 = (object) ['marca' => 'Toyota', 'modelo' => 'Corolla'];
$automovil2 = (object) ['marca' => 'Hyundai', 'modelo' => 'Accent Vision'];

// 2. Definición de función global con parámetro
function mostrar($automovil): void
{
    echo "<p>Hola, soy un {$automovil->marca} modelo {$automovil->modelo}</p>";
}

// 3. Invocación de la función pasando cada objeto
mostrar($automovil1);
mostrar($automovil2);