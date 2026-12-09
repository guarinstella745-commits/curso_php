<?php

declare(strict_types=1);

/**
 * Representa un automóvil con propiedades privadas, validación en setters
 * y métodos para mostrar su estado, acelerar y frenar.
 */
class Automovil
{
    private string $marca;
    private string $modelo;
    private string $color;
    private float $velocidadInicial;
    private float $velocidadActual;

    public function __construct(
        string $marca,
        string $modelo,
        string $color = 'Blanco',
        float $velocidadInicial = 0.0
    ) {
        $this->setMarca($marca);
        $this->setModelo($modelo);
        $this->setColor($color);
        $this->velocidadInicial = max(0.0, $velocidadInicial);
        $this->velocidadActual = $this->velocidadInicial;
    }

    public function getMarca(): string
    {
        return $this->marca;
    }

    public function setMarca(string $marca): void
    {
        $limpia = trim($marca);
        if ($limpia === '') {
            throw new InvalidArgumentException('La marca no puede estar vacía.');
        }
        $this->marca = $limpia;
    }

    public function getModelo(): string
    {
        return $this->modelo;
    }

    public function setModelo(string $modelo): void
    {
        $limpia = trim($modelo);
        if ($limpia === '') {
            throw new InvalidArgumentException('El modelo no puede estar vacío.');
        }
        $this->modelo = $limpia;
    }

    public function getColor(): string
    {
        return $this->color;
    }

    public function setColor(string $color): void
    {
        $limpia = trim($color);
        if ($limpia === '') {
            throw new InvalidArgumentException('El color no puede estar vacío.');
        }
        $this->color = $limpia;
    }

    public function getVelocidadInicial(): float
    {
        return $this->velocidadInicial;
    }

    public function getVelocidadActual(): float
    {
        return $this->velocidadActual;
    }

    public function mostrar(): void
    {
        echo "<p>Vehículo: <strong>{$this->marca} {$this->modelo}</strong> | Color: {$this->color} | Velocidad actual: {$this->velocidadActual} km/h</p>";
    }

    public function acelerar(float $incremento): void
    {
        if ($incremento < 0.0) {
            throw new InvalidArgumentException('El incremento de velocidad no puede ser negativo.');
        }

        $this->velocidadActual += $incremento;
        echo "<p>{$this->marca} {$this->modelo} aceleró y ahora va a {$this->velocidadActual} km/h.</p>";
    }

    public function frenar(): void
    {
        $this->velocidadActual = 0.0;
        echo "<p>{$this->marca} {$this->modelo} se ha detenido completamente.</p>";
    }
}
?>