<?php

declare(strict_types=1);

use App\Controllers\UsuarioController;
?>
<section>
    <h2>Registro de Nuevo Usuario</h2>
    <form method="POST">
        <div class="form-group">
            <label for="usuario">Nombre de Usuario (soporta prueba XSS):</label>
            <input type="text" id="usuario" name="usuario" maxlength="50" required placeholder="Ej: &lt;b onmouseover=&quot;alert('Prueba XSS')&quot;&gt;Usuario Prueba&lt;/b&gt;">
        </div>
        <div class="form-group">
            <label for="email">Correo Electrónico:</label>
            <input type="email" id="email" name="email" maxlength="150" required>
        </div>
        <div class="form-group">
            <label for="rol">Rol:</label>
            <select id="rol" name="rol">
                <option value="CLIENTE" selected>CLIENTE</option>
                <option value="ADMIN">ADMIN</option>
            </select>
        </div>
        <div class="form-group">
            <label for="password">Contraseña:</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary">Registrar</button>
    </form>

    <?php
    UsuarioController::registrarUsuario();
    ?>
</section>
