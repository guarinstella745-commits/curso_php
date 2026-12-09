<?php

declare(strict_types=1);

use App\Controllers\UsuarioController;

UsuarioController::registrarUsuario();
?>
<div>
    <h2>Registro de Usuario</h2>
    <form method="POST">
        <div class="form-row">
            <label for="usuario">Nombre de Usuario:</label>
            <input type="text" id="usuario" name="usuario" required>
        </div>
        <div class="form-row">
            <label for="email">Correo Electrónico:</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div class="form-row">
            <label for="password">Contraseña:</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="form-row">
            <label for="rol">Rol:</label>
            <select id="rol" name="rol">
                <option value="USUARIO">USUARIO</option>
                <option value="ADMIN">ADMIN</option>
            </select>
        </div>
        <button type="submit" name="registrar" value="1">Registrar</button>
    </form>
</div>
