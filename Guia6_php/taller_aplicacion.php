<?php

declare(strict_types=1);

/**
 * Clase base abstracta que modela una cuenta bancaria genérica.
 */
abstract class CuentaBancaria
{
    private string $numeroCuenta;
    private float $saldo;
    private string $titular;

    /**
     * @param string $numeroCuenta Número identificador de la cuenta.
     * @param float $saldoInicial Saldo inicial (no puede ser negativo).
     * @param string $titular Nombre completo del titular.
     */
    public function __construct(string $numeroCuenta, float $saldoInicial, string $titular)
    {
        if (trim($numeroCuenta) === '') {
            throw new InvalidArgumentException('El número de cuenta no puede estar vacío.');
        }

        if (trim($titular) === '') {
            throw new InvalidArgumentException('El titular de la cuenta no puede estar vacío.');
        }

        if ($saldoInicial < 0.0) {
            throw new InvalidArgumentException('El saldo inicial no puede ser negativo.');
        }

        $this->numeroCuenta = $numeroCuenta;
        $this->saldo = $saldoInicial;
        $this->titular = $titular;
    }

    public function getNumeroCuenta(): string
    {
        return $this->numeroCuenta;
    }

    public function getTitular(): string
    {
        return $this->titular;
    }

    /**
     * Deposita un monto positivo en la cuenta.
     *
     * @param float $monto Valor a depositar.
     */
    public function depositar(float $monto): void
    {
        if ($monto <= 0.0) {
            throw new InvalidArgumentException('El monto a depositar debe ser mayor que cero.');
        }

        $this->saldo += $monto;
    }

    /**
     * Retorna el saldo actual de la cuenta.
     */
    public function consultarSaldo(): float
    {
        return $this->saldo;
    }

    /**
     * Permite a las clases hijas actualizar el saldo de forma controlada.
     */
    protected function actualizarSaldo(float $nuevoSaldo): void
    {
        $this->saldo = $nuevoSaldo;
    }

    /**
     * Retira un monto según las reglas específicas de cada tipo de cuenta.
     *
     * @param float $monto Valor a retirar.
     */
    abstract public function retirar(float $monto): void;
}

/**
 * Cuenta de ahorros que permite aplicar un interés mensual del 0.5%
 * y no permite saldos por debajo de cero.
 */
class CuentaAhorros extends CuentaBancaria
{
    private const TASA_INTERES_MENSUAL = 0.005; // 0.5%

    public function retirar(float $monto): void
    {
        if ($monto <= 0.0) {
            throw new InvalidArgumentException('El monto a retirar debe ser mayor que cero.');
        }

        $saldoActual = $this->consultarSaldo();
        if ($monto > $saldoActual) {
            throw new Exception('Fondos insuficientes en la cuenta de ahorros.');
        }

        $this->actualizarSaldo($saldoActual - $monto);
    }

    /**
     * Aplica un interés mensual del 0.5% sobre el saldo actual.
     */
    public function aplicarInteresMensual(): void
    {
        $saldoActual = $this->consultarSaldo();
        $interes = $saldoActual * self::TASA_INTERES_MENSUAL;
        $this->actualizarSaldo($saldoActual + $interes);
    }
}

/**
 * Cuenta corriente que permite sobregiro hasta de $500.000.
 */
class CuentaCorriente extends CuentaBancaria
{
    private const LIMITE_SOBREGIRO = 500000.0;

    public function getLimiteSobregiro(): float
    {
        return self::LIMITE_SOBREGIRO;
    }

    public function retirar(float $monto): void
    {
        if ($monto <= 0.0) {
            throw new InvalidArgumentException('El monto a retirar debe ser mayor que cero.');
        }

        $saldoActual = $this->consultarSaldo();
        $nuevoSaldo = $saldoActual - $monto;

        if ($nuevoSaldo < -self::LIMITE_SOBREGIRO) {
            throw new Exception('El retiro excede el límite de sobregiro permitido ($500.000).');
        }

        $this->actualizarSaldo($nuevoSaldo);
    }
}

// --- Pruebas de funcionamiento ---
try {
    $ahorros = new CuentaAhorros('AH-001', 1000000.0, 'Laura Martínez');
    $ahorros->depositar(200000.0);
    $ahorros->aplicarInteresMensual();
    $ahorros->retirar(300000.0);
    echo sprintf(
        "Cuenta Ahorros (%s) - %s: Saldo $%.2f%s",
        $ahorros->getNumeroCuenta(),
        $ahorros->getTitular(),
        $ahorros->consultarSaldo(),
        PHP_EOL
    );

    $corriente = new CuentaCorriente('CC-001', 200000.0, 'Andrés Gómez');
    $corriente->retirar(550000.0); // Usa $350.000 de sobregiro (dentro del límite de $500.000)
    echo sprintf(
        "Cuenta Corriente (%s) - %s: Saldo $%.2f%s",
        $corriente->getNumeroCuenta(),
        $corriente->getTitular(),
        $corriente->consultarSaldo(),
        PHP_EOL
    );
} catch (InvalidArgumentException | Exception $e) {
    echo 'Error en operación bancaria: ' . $e->getMessage() . PHP_EOL;
}