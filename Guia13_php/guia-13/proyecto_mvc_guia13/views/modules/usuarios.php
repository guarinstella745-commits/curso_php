<?php

declare(strict_types=1);

use App\Controllers\UsuarioController;
use function Views\e;

$usuarios = UsuarioController::listarUsuarios();
?>

<h2>Listado General de Usuarios Registrados</h2>

<?php if (empty($usuarios)): ?>
    <p>No se encontraron registros de usuarios en la base de datos.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre Usuario</th>
                <th>Correo Electrónico</th>
                <th>Rol</th>
                <th>Fecha Creación</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($usuarios as $usuario): ?>
                <tr>
                    <td><?= e((string)$usuario['id']) ?></td>
                    <td><?= e($usuario['usuario']) ?></td>
                    <td><?= e($usuario['email']) ?></td>
                    <td><span class="badge"><?= e($usuario['rol']) ?></span></td>
                    <td><?= e($usuario['creado_en']) ?></td>
                    <td>
                        <a href="index.php?action=editar&id=<?= e((string)$usuario['id']) ?>">Editar</a> |
                        <a href="index.php?action=borrar&id=<?= e((string)$usuario['id']) ?>">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
