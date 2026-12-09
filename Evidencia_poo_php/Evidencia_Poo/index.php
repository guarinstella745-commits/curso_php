<?php

declare(strict_types=1);

require_once 'clases/Automovil.php';

try {
    $auto1 = new Automovil('Toyota', 'Corolla', 'Plata', 15.0);
    $auto2 = new Automovil('Hyundai', 'Accent Vision', 'Azul', 0.0);
    $auto3 = new Automovil('Mazda', 'Mazda 2', 'Rojo', 25.0);

    $auto1->mostrar();
    $auto1->acelerar(35.0);
    $auto1->frenar();

    echo '<hr>';

    $auto2->mostrar();
    $auto2->acelerar(50.0);
    $auto2->frenar();

    echo '<hr>';

    $auto3->mostrar();
    $auto3->acelerar(30.0);
    $auto3->frenar();
} catch (InvalidArgumentException $e) {
    echo '<p>Error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</p>';
}
