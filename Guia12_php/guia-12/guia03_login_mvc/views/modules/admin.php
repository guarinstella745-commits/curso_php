<?php

use App\Middleware\SessionGuard;

// Solo ADMIN
SessionGuard::protegerPorRol(['ADMIN']);
?>
<h2>Administración del sistema</h2>
<p>Vista exclusiva del rol <strong>ADMIN</strong>.</p>
