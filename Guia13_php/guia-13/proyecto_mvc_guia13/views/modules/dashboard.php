<section>
    <h2>Panel Principal - Proyecto MVC PHP 8.x</h2>
    <p>Conectado a la base de datos <code>curso_php_mvc</code> (tabla <code>usuarios</code>) bajo la arquitectura Modelo-Vista-Controlador (MVC) de la <strong>Guía de Aprendizaje 13 - SENA ADSO</strong>.</p>
    <ul>
        <li><strong>Lectura multirregistro:</strong> Implementada con <code>PDOStatement::fetchAll(PDO::FETCH_ASSOC)</code> sobre las columnas <code>id, usuario, email, rol, creado_en</code>.</li>
        <li><strong>Separación de responsabilidades:</strong> Controladores especializados (<code>FormularioController</code>, <code>AuthController</code>, <code>UsuarioController</code>).</li>
        <li><strong>Protección contra XSS:</strong> Desinfección de salidas HTML mediante el helper <code>Views\e()</code> basado en <code>htmlspecialchars()</code>.</li>
    </ul>
</section>
