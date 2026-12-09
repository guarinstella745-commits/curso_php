<?php

declare(strict_types=1);

/**
 * Calcula el total a facturar por consumo de peticiones API según el día
 * y el acumulado iterado de peticiones.
 *
 * Reglas:
 * - Lunes a viernes: tarifa base $0.10 por petición.
 * - Sábado: 20% de descuento sobre la tarifa base ($0.08 por petición).
 * - Domingo: tarifa plana con 50% de descuento sobre la tarifa base ($0.05 por petición).
 * - Si el acumulado de peticiones supera 1,000 mediante iteración, se aplica
 *   un 5% de descuento adicional sobre el subtotal calculado.
 *
 * @param string $diaSemana Día de la semana en minúsculas (ej. 'lunes', 'sábado', 'domingo').
 * @param int $peticiones Cantidad de peticiones del cliente actual.
 * @param int $peticionesAcumuladas Acumulado de peticiones en el lote.
 * @return float Total final a facturar para el cliente.
 */
function calcularTarifaServicioWeb(
    string $diaSemana,
    int $peticiones,
    int $peticionesAcumuladas
): float {
    if ($peticiones <= 0) {
        return 0.0;
    }

    $tarifaBase = 0.10;
    $diaNormalizado = mb_strtolower(trim($diaSemana), 'UTF-8');

    $tarifaUnitaria = match ($diaNormalizado) {
        'lunes', 'martes', 'miércoles', 'miercoles', 'jueves', 'viernes' => $tarifaBase,
        'sábado', 'sabado' => $tarifaBase * 0.80,
        'domingo' => $tarifaBase * 0.50,
        default => $tarifaBase,
    };

    $subtotal = $peticiones * $tarifaUnitaria;

    // Iteración condicional para acumular peticiones y detectar volumen > 1,000
    $acumuladoActual = $peticionesAcumuladas;
    $superaUmbral = false;
    $pasos = $peticiones;

    while ($pasos > 0) {
        $acumuladoActual++;
        if ($acumuladoActual > 1000) {
            $superaUmbral = true;
        }
        $pasos--;
    }

    if ($superaUmbral) {
        $subtotal *= 0.95; // 5% de descuento adicional por volumen > 1,000 peticiones
    }

    return round($subtotal, 4);
}

// Simulación de facturación en lote para 10 clientes con consumo variable
$loteClientes = [
    ['cliente' => 'Cliente 01', 'dia' => 'lunes', 'peticiones' => 180],
    ['cliente' => 'Cliente 02', 'dia' => 'martes', 'peticiones' => 220],
    ['cliente' => 'Cliente 03', 'dia' => 'miércoles', 'peticiones' => 150],
    ['cliente' => 'Cliente 04', 'dia' => 'jueves', 'peticiones' => 240],
    ['cliente' => 'Cliente 05', 'dia' => 'viernes', 'peticiones' => 190],
    ['cliente' => 'Cliente 06', 'dia' => 'sábado', 'peticiones' => 160],
    ['cliente' => 'Cliente 07', 'dia' => 'domingo', 'peticiones' => 210],
    ['cliente' => 'Cliente 08', 'dia' => 'lunes', 'peticiones' => 140],
    ['cliente' => 'Cliente 09', 'dia' => 'sábado', 'peticiones' => 170],
    ['cliente' => 'Cliente 10', 'dia' => 'domingo', 'peticiones' => 150],
];

$totalPeticiones = 0;
$totalFacturado = 0.0;
$esCli = PHP_SAPI === 'cli';
$saltoLinea = $esCli ? PHP_EOL : '<br>' . PHP_EOL;

for ($i = 0; $i < count($loteClientes); $i++) {
    $registro = $loteClientes[$i];
    $peticionesCliente = (int) $registro['peticiones'];
    $diaCliente = (string) $registro['dia'];

    $montoCliente = calcularTarifaServicioWeb($diaCliente, $peticionesCliente, $totalPeticiones);
    $totalPeticiones += $peticionesCliente;
    $totalFacturado += $montoCliente;

    echo sprintf(
        "%s | Día: %s | Peticiones: %d | Acumulado: %d | Total: $%.4f",
        $registro['cliente'],
        $diaCliente,
        $peticionesCliente,
        $totalPeticiones,
        $montoCliente
    ) . $saltoLinea;
}

echo str_repeat('-', 70) . $saltoLinea;
echo sprintf("Total peticiones del lote: %d | Total facturado: $%.4f", $totalPeticiones, $totalFacturado) . $saltoLinea;