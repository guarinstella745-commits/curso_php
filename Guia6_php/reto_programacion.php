<?php

declare(strict_types=1);

/**
 * Contrato común para componentes de registro de eventos (logs).
 */
interface LoggerInterface
{
    /**
     * Registra un mensaje de log.
     *
     * @param string $mensaje Contenido del evento a registrar.
     */
    public function log(string $mensaje): void;
}

/**
 * Escribe los mensajes de log en un archivo de texto.
 */
class FileLogger implements LoggerInterface
{
    private string $archivoRuta;

    public function __construct(string $archivoRuta)
    {
        if (trim($archivoRuta) === '') {
            throw new InvalidArgumentException('La ruta del archivo de log no puede estar vacía.');
        }

        $this->archivoRuta = $archivoRuta;
    }

    public function log(string $mensaje): void
    {
        $linea = '[' . date('Y-m-d H:i:s') . '] [FILE] ' . $mensaje . PHP_EOL;
        file_put_contents($this->archivoRuta, $linea, FILE_APPEND | LOCK_EX);
    }
}

/**
 * Imprime los mensajes de log directamente en pantalla/consola.
 */
class ConsoleLogger implements LoggerInterface
{
    public function log(string $mensaje): void
    {
        echo '[' . date('Y-m-d H:i:s') . '] [CONSOLE] ' . $mensaje . PHP_EOL;
    }
}

/**
 * Simula la inserción del registro de log en una base de datos.
 */
class DatabaseLogger implements LoggerInterface
{
    private string $tabla;

    public function __construct(string $tabla = 'system_logs')
    {
        if (trim($tabla) === '') {
            throw new InvalidArgumentException('El nombre de la tabla no puede estar vacío.');
        }

        $this->tabla = $tabla;
    }

    public function log(string $mensaje): void
    {
        $fecha = date('Y-m-d H:i:s');
        echo "[DATABASE -> INSERT INTO {$this->tabla} (fecha, mensaje) VALUES ('{$fecha}', '{$mensaje}')]" . PHP_EOL;
    }
}

/**
 * Envía un mensaje a múltiples implementaciones de LoggerInterface
 * aplicando polimorfismo.
 *
 * @param array<int, LoggerInterface> $loggers Lista de loggers activos.
 * @param string $mensaje Mensaje a registrar.
 */
function registrarEventoEnLoggers(array $loggers, string $mensaje): void
{
    foreach ($loggers as $logger) {
        if (!$logger instanceof LoggerInterface) {
            throw new InvalidArgumentException('Todos los elementos deben implementar LoggerInterface.');
        }

        $logger->log($mensaje);
    }
}

// --- Demostración de polimorfismo ---
$loggers = [
    new ConsoleLogger(),
    new FileLogger(__DIR__ . '/app.log'),
    new DatabaseLogger('auditoria_logs'),
];

registrarEventoEnLoggers($loggers, 'Usuario autenticado en el sistema.');