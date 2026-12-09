<?php

declare(strict_types=1);

use App\Controllers\AuthController;
?>
<section>
    <h2>Iniciar Sesión</h2>
    <form method="POST">
        <div class="form-group">
            <label for="login_email">Correo Electrónico:</label>
            <input type="email" id="login_email" name="login_email" required>
        </div>
        <div class="form-group">
            <label for="login_password">Contraseña:</label>
            <input type="password" id="login_password" name="login_password" required>
        </div>
        <button type="submit">Ingresar</button>
    </form>

    <?php
    AuthController::iniciarSesion();
    ?>
</section>
