<?php

declare(strict_types=1);

use App\Middleware\SessionGuard;
use function Views\e;

SessionGuard::proteger();
?>
<div>
    <h2>Panel Principal (Dashboard)</h2>
    <p>Bienvenido, <strong><?= e((string) ($_SESSION['usuario_nombre'] ?? 'Usuario')) ?></strong>.</p>
    <p>Rol activo: <?= e((string) ($_SESSION['usuario_rol'] ?? '')) ?></p>
</div>
