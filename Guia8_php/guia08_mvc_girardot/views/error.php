<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Error - Validación MVC</title>
</head>
<body>
    <h2>Error en el Proceso</h2>
    <p><?= htmlspecialchars($mensajeError ?? 'Error en la solicitud.', ENT_QUOTES, 'UTF-8') ?></p>
    <a href="index.php">Volver al formulario</a>
</body>
</html>
