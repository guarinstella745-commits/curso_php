<header>
    <h1>SENA · ADSO · Autenticación y control de sesiones (MVC · PHP 8.x)</h1>
    <nav>
        <ul>
            <li><a href="index.php?action=inicio">Inicio</a></li>
            <li><a href="index.php?action=registro">Registro</a></li>
            <?php if ($autenticado): ?>
                <li><a href="index.php?action=dashboard">Dashboard</a></li>
                <li><a href="index.php?action=panel">Panel cliente</a></li>
                <li><a href="index.php?action=usuarios">Usuarios</a></li>
                <li><a href="index.php?action=admin">Administración</a></li>
                <li><a href="index.php?action=salir">Cerrar sesión</a></li>
            <?php else: ?>
                <li><a href="index.php?action=login">Login</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>
