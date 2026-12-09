<?php

declare(strict_types=1);

use App\Controllers\UsuarioController;
use App\Middleware\SessionGuard;
use function Views\e;

SessionGuard::proteger();

$usuarios = UsuarioController::listarUsuarios();
?>
<div>
    <h2>Listado de Usuarios Activos</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Usuario</th>
                <th>Correo electrónico</th>
                <th>Rol</th>
                <th>Creado en</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($usuarios)): ?>
                <tr>
                    <td colspan="6">No hay usuarios activos registrados.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($usuarios as $usuario): ?>
                    <tr>
                        <td><?= e((string) $usuario['id']) ?></td>
                        <td><?= e((string) $usuario['usuario']) ?></td>
                        <td><?= e((string) $usuario['email']) ?></td>
                        <td><?= e((string) ($usuario['rol'] ?? '')) ?></td>
                        <td><?= e((string) ($usuario['creado_en'] ?? '')) ?></td>
                        <td>
                            <a href="index.php?action=editar&id=<?= e((string) $usuario['id']) ?>">Editar</a> |
                            <a href="index.php?action=borrar&id=<?= e((string) $usuario['id']) ?>"
                               onclick="return confirm('¿Está seguro de eliminar este usuario?');">Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
