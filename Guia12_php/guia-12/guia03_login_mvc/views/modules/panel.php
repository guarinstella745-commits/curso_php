<?php

use App\Middleware\SessionGuard;

// Solo CLIENTE y ADMIN
SessionGuard::protegerPorRol(['CLIENTE', 'ADMIN']);
?>
<h2>Panel del cliente</h2>
<p>Vista permitida para los roles <strong>CLIENTE</strong> y <strong>ADMIN</strong>.</p>
<p>Su rol actual: <strong><?= htmlspecialchars(SessionGuard::rolActual() ?? '', ENT_QUOTES, 'UTF-8') ?></strong></p>
