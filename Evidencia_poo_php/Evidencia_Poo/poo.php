<?php

declare(strict_types=1);

class AutomovilBase
{
    public string $marca;
    public string $modelo;

    public function mostrar(): void
    {
        echo "<p>Hola, soy un {$this->marca} modelo {$this->modelo}</p>";
    }
}

$a = new AutomovilBase();
$a->marca = 'Toyota';
$a->modelo = 'Corolla';
$a->mostrar();

$b = new AutomovilBase();
$b->marca = 'Hyundai';
$b->modelo = 'Accent Vision';
$b->mostrar();

$c = new AutomovilBase();
$c->marca = 'Mazda';
$c->modelo = 'Mazda 2';
$c->mostrar();
