<?php

declare(strict_types=1);

class Automovil
{
    public string $marca;
    public string $modelo;
    public string $color;
    public float $velocidadInicial;
    private float $velocidadActual;

    public function __construct(
        string $marca,
        string $modelo,
        string $color = 'Blanco',
        float $velocidadInicial = 0.0
    ) {
        $this->marca = $marca;
        $this->modelo = $modelo;
        $this->color = $color;
        $this->velocidadInicial = max(0.0, $velocidadInicial);
        $this->velocidadActual = $this->velocidadInicial;
    }

    public function mostrar(): void
    {
        echo "<p>Hola, soy un {$this->marca} modelo {$this->modelo} de color {$this->color} (velocidad inicial: {$this->velocidadInicial} km/h, velocidad actual: {$this->velocidadActual} km/h)</p>";
    }

    public function acelerar(float $incremento): void
    {
        if ($incremento < 0.0) {
            throw new InvalidArgumentException('El incremento de velocidad no puede ser negativo.');
        }

        $this->velocidadActual += $incremento;
        echo "<p>El {$this->marca} {$this->modelo} aceleró (+{$incremento} km/h) y alcanzó una velocidad de {$this->velocidadActual} km/h.</p>";
    }

    public function frenar(): void
    {
        $this->velocidadActual = 0.0;
        echo "<p>El {$this->marca} {$this->modelo} se ha detenido completamente (0 km/h).</p>";
    }
}

$auto = new Automovil('Toyota', 'Corolla', 'Gris', 20.0);
$auto->mostrar();
$auto->acelerar(40.0);
$auto->frenar();