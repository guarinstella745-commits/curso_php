<?php

declare(strict_types=1);

// 1. Declaración de la Clase (Modelo / Plantilla)
class Automovil
{
    public string $marca;
    public string $modelo;

    public function mostrar(): void
    {
        echo "<p>Hola, soy un {$this->marca} modelo {$this->modelo}</p>";
    }
}

// 2. Instanciación del primer objeto
$a = new Automovil();
$a->marca = 'Toyota';
$a->modelo = 'Corolla';
$a->mostrar();

// 3. Instanciación del segundo objeto
$b = new Automovil();
$b->marca = 'Hyundai';
$b->modelo = 'Accent Vision';
$b->mostrar();

// 4. Instanciación del tercer objeto
$c = new Automovil();
$c->marca = 'Mazda';
$c->modelo = 'Mazda 2';
$c->mostrar();