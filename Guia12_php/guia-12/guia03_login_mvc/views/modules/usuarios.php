<?php

use App\Middleware\SessionGuard;
use App\Models\UsuarioModel;

// Solo ADMIN y OPERADOR
SessionGuard::protegerPorRol(['ADMIN', 'OPERADOR']);

$usuarios = (new UsuarioModel())->listarUsuarios();
?>
<h2>Usuarios registrados</h2>
<p>Vista permitida para los roles <strong>ADMIN</strong> y <strong>OPERADOR</strong>.</p>

<table>
    <thead>
        <tr><th>ID</th><th>Usuario</th><th>Correo</th><th>Rol</th><th>Creado</th></tr>
    </thead>
    <tbody>
    <?php foreach ($usuarios as $u): ?>
        <tr>
            <td><?= htmlspecialchars((string) $u['id'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars((string) $u['usuario'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars((string) $u['email'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars((string) $u['rol'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars((string) $u['creado_en'], ENT_QUOTES, 'UTF-8') ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
