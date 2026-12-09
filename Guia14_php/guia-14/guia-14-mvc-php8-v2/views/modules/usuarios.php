<?php

declare(strict_types=1);

use App\Controllers\UsuarioController;
use App\Models\UsuarioModel;
use function Views\e;

// Respaldo seguro: si $usuarios no viene desde el controlador, se consulta aqui
if (!isset($usuarios) || !is_array($usuarios)) {
    $usuarios = class_exists(UsuarioController::class) && method_exists(UsuarioController::class, 'listarUsuarios')
        ? UsuarioController::listarUsuarios()
        : (new UsuarioModel())->obtenerTodosUsuarios();
}
?>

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
                    <td><?= e($usuario['usuario']) ?></td>
                    <td><?= e($usuario['email']) ?></td>
                    <td><?= e($usuario['rol'] ?? '') ?></td>
                    <td><?= e($usuario['creado_en']) ?></td>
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
