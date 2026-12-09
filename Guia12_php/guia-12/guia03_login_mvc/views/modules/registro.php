<h2>Registro de usuario</h2>

<?php
$errores = [
    'datos_invalidos'   => 'Verifique el nombre de usuario y el correo electrónico.',
    'password_corta'    => 'La contraseña debe tener al menos 8 caracteres.',
    'password_distinta' => 'Las contraseñas no coinciden.',
    'duplicado'         => 'No fue posible registrar: el correo ya existe.',
];
$codigo = $_GET['error'] ?? '';
if (is_string($codigo) && isset($errores[$codigo])): ?>
    <div class="alerta error"><?= htmlspecialchars($errores[$codigo], ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<form action="index.php?action=registrarUsuario" method="POST">
    <label for="usuario">Usuario</label>
    <input type="text" id="usuario" name="usuario" required maxlength="50">

    <label for="email">Correo electrónico</label>
    <input type="email" id="email" name="email" required>

    <label for="password">Contraseña (mínimo 8 caracteres)</label>
    <input type="password" id="password" name="password" required minlength="8">

    <label for="password_confirm">Confirmar contraseña</label>
    <input type="password" id="password_confirm" name="password_confirm" required minlength="8">

    <button type="submit">Registrarme</button>
</form>
