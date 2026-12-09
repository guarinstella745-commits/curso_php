<h2>Iniciar sesión</h2>

<?php
$error  = isset($_GET['error']) && is_string($_GET['error']) ? $_GET['error'] : '';
$status = isset($_GET['status']) && is_string($_GET['status']) ? $_GET['status'] : '';
?>

<?php if ($error === 'invalid_credentials'): ?>
    <div class="alerta error">Credenciales incorrectas. Verifique su correo y contraseña.</div>
<?php elseif ($error === 'unauthorized'): ?>
    <div class="alerta error">Acceso denegado. Debe iniciar sesión para acceder al panel.</div>
<?php elseif ($error === 'empty_fields'): ?>
    <div class="alerta error">Ingrese un correo válido y su contraseña.</div>
<?php elseif ($error === 'server_error'): ?>
    <div class="alerta error">Ocurrió un problema en el servidor. Intente de nuevo más tarde.</div>
<?php endif; ?>

<?php if ($status === 'logged_out'): ?>
    <div class="alerta exito">Ha cerrado sesión correctamente.</div>
<?php elseif ($status === 'registered'): ?>
    <div class="alerta exito">Registro exitoso. Ya puede iniciar sesión.</div>
<?php endif; ?>

<form action="index.php?action=validarLogin" method="POST">
    <label for="email">Correo electrónico</label>
    <input type="email" id="email" name="email" required placeholder="correo@ejemplo.com">

    <label for="password">Contraseña</label>
    <input type="password" id="password" name="password" required placeholder="••••••••">

    <button type="submit">Ingresar al sistema</button>
</form>
