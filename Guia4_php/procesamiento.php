<?php
declare(strict_types=1);

/**
 * Recibe el nombre completo e imprime un mensaje de bienvenida en mayúsculas con <br>.
 */
function mostrarBienvenida(string $nombreCompleto): void
{
    $nombreMayusculas = mb_strtoupper(trim($nombreCompleto), 'UTF-8');
    echo "BIENVENIDO/A, " . $nombreMayusculas . "<br>";
}

/**
 * Calcula la edad a partir del año de nacimiento y retorna un entero (int).
 */
function calcularEdad(int $anioNacimiento): int
{
    $anioActual = (int) date('Y');
    return $anioActual - $anioNacimiento;
}

// --- Ejemplo de uso / prueba ---
mostrarBienvenida("Sebastian Herrera Guarin");
$edad = calcularEdad(2008);
echo "Edad calculada: " . $edad . " años<br>";