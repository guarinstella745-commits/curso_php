<?php

declare(strict_types=1);

use App\Controllers\UsuarioController;
use App\Middleware\SessionGuard;
use function Views\e;

SessionGuard::proteger();

$id = isset($_POST['id']) ? (int) $_POST['id'] : (isset($_GET['id']) ? (int) $_GET['id'] : 0);

UsuarioController::actualizarUsuario();

$usuario = UsuarioController::obtenerUsuarioPorId($id);

if (!$usuario) {
    echo '<div>Usuario no encontrado o inactivo.</div>';
    return;
}
?>

<div>
    <h2>Actualizar Usuario</h2>

    <form method="POST">
        <input type="hidden" name="id" value="<?= e((string) $usuario['id']) ?>">

        <div>
            <label for="usuario">Nombre de Usuario</label>
            <input type="text" id="usuario" name="usuario" value="<?= e($usuario['usuario']) ?>" required>
        </div>

        <div>
            <label for="email">Correo Electrónico</label>
            <input type="email" id="email" name="email" value="<?= e($usuario['email']) ?>" required>
        </div>

        <button type="submit">Actualizar Usuario</button>
        <a href="index.php?action=usuarios">Cancelar</a>
    </form>
</div>
