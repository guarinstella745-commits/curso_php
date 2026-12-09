<?php

use App\Middleware\SessionGuard;

// Protección para las vistas privadas (defensa en profundidad: el controlador también la aplica)
SessionGuard::proteger();

$rol = SessionGuard::rolActual() ?? 'SIN ROL';
?>
<h2>Panel privado de control (Dashboard)</h2>

<?php if (($_GET['error'] ?? '') === 'forbidden'): ?>
    <div class="alerta aviso">Su rol no tiene permiso para acceder a esa vista.</div>
<?php endif; ?>

<div class="alerta exito">
    Bienvenido(a), <strong><?= htmlspecialchars((string) $_SESSION['user_name'], ENT_QUOTES, 'UTF-8') ?></strong>.
    Autenticación exitosa.
</div>

<p><strong>Detalles de la sesión activa:</strong></p>
<ul>
    <li><strong>ID de usuario:</strong> <?= htmlspecialchars((string) $_SESSION['user_id'], ENT_QUOTES, 'UTF-8') ?></li>
    <li><strong>Correo registrado:</strong> <?= htmlspecialchars((string) $_SESSION['user_email'], ENT_QUOTES, 'UTF-8') ?></li>
    <li><strong>Rol:</strong> <?= htmlspecialchars($rol, ENT_QUOTES, 'UTF-8') ?></li>
    <li><strong>ID de sesión del servidor:</strong> <?= htmlspecialchars(session_id(), ENT_QUOTES, 'UTF-8') ?></li>
</ul>

<hr>
<a href="index.php?action=salir">Cerrar sesión segura</a>
