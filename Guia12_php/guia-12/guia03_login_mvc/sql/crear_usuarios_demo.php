<?php

declare(strict_types=1);

/**
 * Inserta (o actualiza) 3 usuarios de prueba con contraseña cifrada mediante
 * password_hash('PasswordDemo2026!', PASSWORD_BCRYPT).
 *
 * Uso (desde la raíz del proyecto):  php sql/crear_usuarios_demo.php
 */

if (PHP_SAPI !== 'cli') {
    exit('Este script solo se ejecuta por línea de comandos.');
}

require_once __DIR__ . '/../config/Database.php';

$pdo = (new Config\Database())->conectar();

$sql = 'INSERT INTO usuarios (usuario, email, password, rol)
        VALUES (:usuario, :email, :password, :rol)
        ON DUPLICATE KEY UPDATE usuario = VALUES(usuario),
                                password = VALUES(password),
                                rol = VALUES(rol)';
$stmt = $pdo->prepare($sql);

$demo = [
    ['Administrador', 'admin@adso.test',    'ADMIN'],
    ['Operador',      'operador@adso.test', 'OPERADOR'],
    ['Cliente',       'cliente@adso.test',  'CLIENTE'],
];

foreach ($demo as [$usuario, $email, $rol]) {
    $stmt->execute([
        ':usuario'  => $usuario,
        ':email'    => $email,
        ':password' => password_hash('PasswordDemo2026!', PASSWORD_BCRYPT),
        ':rol'      => $rol,
    ]);
    echo "OK  {$rol}: {$email}" . PHP_EOL;
}

echo 'Contraseña de los tres usuarios: PasswordDemo2026!' . PHP_EOL;
