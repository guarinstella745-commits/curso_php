<?php

declare(strict_types=1);

use function Views\e;

$error = $_SESSION['error_login'] ?? '';
unset($_SESSION['error_login']);
?>
<div>
    <h2>Iniciar Sesión</h2>
    <?php if ($error !== ''): ?>
        <p style="color: red;"><?= e($error) ?></p>
    <?php endif; ?>

    <form method="POST" action="index.php?action=validarLogin">
        <div class="form-row">
            <label for="email">Correo Electrónico:</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div class="form-row">
            <label for="password">Contraseña:</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit">Ingresar</button>
    </form>
</div>
