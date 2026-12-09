<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Empresas Clientes - Región Girardot</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 820px; margin: 30px auto; padding: 0 16px; color: #1e293b; }
        h2 { color: #003366; }
        form { background: #f8fafc; border: 1px solid #cbd5e1; padding: 20px; border-radius: 8px; margin-bottom: 24px; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        label { display: block; font-weight: bold; margin-bottom: 4px; font-size: 14px; }
        input, select { width: 100%; padding: 8px; border: 1px solid #94a3b8; border-radius: 4px; box-sizing: border-box; }
        button { margin-top: 16px; padding: 10px 20px; background: #003366; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
        button:hover { background: #002244; }
        .alerta-ok { background: #dcfce7; border: 1px solid #16a34a; color: #14532d; padding: 12px; border-radius: 6px; margin-bottom: 16px; }
        .alerta-err { background: #fee2e2; border: 1px solid #dc2626; color: #7f1d1d; padding: 12px; border-radius: 6px; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 14px; }
        th, td { border: 1px solid #cbd5e1; padding: 8px; text-align: left; }
        th { background: #003366; color: #fff; }
    </style>
    <script>
        // Primer Filtro: Validación del lado del cliente (JavaScript)
        function validarFormularioEmpresa(event) {
            const nit = document.getElementById('nit').value.trim();
            const razonSocial = document.getElementById('razon_social').value.trim();
            const municipio = document.getElementById('municipio').value;
            const direccion = document.getElementById('direccion').value.trim();
            const telefono = document.getElementById('telefono').value.trim();
            const correo = document.getElementById('correo').value.trim();

            const regexNit = /^[0-9]{6,12}(-[0-9])?$/;
            const regexTel = /^[0-9]{7,10}$/;
            const regexEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (!regexNit.test(nit)) {
                alert('Filtro Vista (Cliente): Ingrese un NIT válido (ej. 900123456-1).');
                event.preventDefault();
                return false;
            }
            if (razonSocial.length < 3) {
                alert('Filtro Vista (Cliente): La razón social debe tener al menos 3 caracteres.');
                event.preventDefault();
                return false;
            }
            if (municipio === '') {
                alert('Filtro Vista (Cliente): Seleccione un municipio de la región.');
                event.preventDefault();
                return false;
            }
            if (direccion.length < 5) {
                alert('Filtro Vista (Cliente): Ingrese una dirección válida.');
                event.preventDefault();
                return false;
            }
            if (!regexTel.test(telefono)) {
                alert('Filtro Vista (Cliente): El teléfono debe contener entre 7 y 10 dígitos numéricos.');
                event.preventDefault();
                return false;
            }
            if (!regexEmail.test(correo)) {
                alert('Filtro Vista (Cliente): Ingrese un correo electrónico válido.');
                event.preventDefault();
                return false;
            }
            return true;
        }
    </script>
</head>
<body>
    <h2>Registro de Empresas Clientes — Región de Girardot</h2>

    <?php if (!empty($mensajeExito)): ?>
        <div class="alerta-ok"><?= htmlspecialchars($mensajeExito, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <?php if (!empty($mensajeError)): ?>
        <div class="alerta-err"><?= htmlspecialchars($mensajeError, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <form action="index.php?action=registrar" method="POST" onsubmit="return validarFormularioEmpresa(event)">
        <div class="grid">
            <div>
                <label for="nit">NIT:</label>
                <input type="text" id="nit" name="nit" placeholder="Ej. 900123456-1" required>
            </div>
            <div>
                <label for="razon_social">Razón Social:</label>
                <input type="text" id="razon_social" name="razon_social" placeholder="Ej. Inversiones del Magdalena S.A.S." required>
            </div>
            <div>
                <label for="municipio">Municipio (Área de influencia):</label>
                <select id="municipio" name="municipio" required>
                    <option value="Girardot" selected>Girardot</option>
                    <option value="Ricaurte">Ricaurte</option>
                    <option value="Flandes">Flandes</option>
                    <option value="Nilo">Nilo</option>
                    <option value="Agua de Dios">Agua de Dios</option>
                    <option value="Tocaima">Tocaima</option>
                </select>
            </div>
            <div>
                <label for="direccion">Dirección:</label>
                <input type="text" id="direccion" name="direccion" placeholder="Ej. Calle 16 # 10-45 Centro" required>
            </div>
            <div>
                <label for="telefono">Teléfono:</label>
                <input type="text" id="telefono" name="telefono" placeholder="Ej. 3101234567" required>
            </div>
            <div>
                <label for="correo">Correo Electrónico:</label>
                <input type="email" id="correo" name="correo" placeholder="contacto@empresa.com" required>
            </div>
        </div>
        <button type="submit">Registrar Empresa</button>
    </form>

    <?php if (!empty($empresas)): ?>
        <h3>Empresas Clientes Registradas</h3>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>NIT</th>
                    <th>Razón Social</th>
                    <th>Municipio</th>
                    <th>Dirección</th>
                    <th>Teléfono</th>
                    <th>Correo</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($empresas as $empresa): ?>
                    <tr>
                        <td><?= htmlspecialchars((string) $empresa['id_empresa'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($empresa['nit'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($empresa['razon_social'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($empresa['municipio'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($empresa['direccion'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($empresa['telefono'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($empresa['correo'], ENT_QUOTES, 'UTF-8') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>