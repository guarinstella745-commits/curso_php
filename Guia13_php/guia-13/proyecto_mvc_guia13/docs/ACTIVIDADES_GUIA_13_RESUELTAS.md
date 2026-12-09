# Desarrollo Completo - Guía de Aprendizaje 13 (SENA ADSO)
**Tema:** Lectura Multirregistro (`READ`), Iteración Dinámica en Vistas y Desinfección de Datos en la Arquitectura MVC con PHP 8.x

---

## 3.1. Actividades de Reflexión Inicial: Preguntas Orientadoras para Debate

1. **¿Por qué concatenar etiquetas HTML dentro del código del Controlador o del Modelo viola el principio de separación de responsabilidades del patrón MVC?**
   - Porque cada capa tiene una única responsabilidad bien definida (Principio de Responsabilidad Única - SRP): el **Modelo** gestiona el acceso y reglas de datos, el **Controlador** coordina el flujo de entrada/salida y la lógica de aplicación, y la **Vista** se encarga exclusivamente de la presentación e interfaz de usuario. Incrustar HTML mediante `echo` en el Modelo o Controlador genera alto acoplamiento, dificulta el mantenimiento por parte de diseñadores frontend, impide reutilizar la lógica de negocio en otros formatos (como APIs JSON) y vuelve el código propenso a errores de sintaxis.

2. **¿Qué diferencia conceptual y de rendimiento existe entre recuperar un registro individual con `fetch()` y recuperar una colección masiva de datos con `fetchAll()`?**
   - **Conceptual:** `fetch()` extrae una única fila del cursor de resultados en cada llamada (ideal para búsquedas por llave primaria como `WHERE id = :id`), mientras que `fetchAll()` recupera de una sola vez todas las filas coincidentes y las estructura en un arreglo bidimensional (matriz de arreglos asociativos).
   - **Rendimiento:** Para listados administrativos, tablas paginadas o catálogos de tamaño moderado, `fetchAll(PDO::FETCH_ASSOC)` evita múltiples idas y vueltas de iteración en la capa de acceso a datos y entrega la colección lista para la vista. En cambio, si se procesan millones de registros en procesos batch, `fetch()` en un ciclo `while` consume menos memoria RAM porque no carga todo el conjunto simultáneamente en memoria.

3. **¿De qué manera la desinfección de caracteres especiales HTML previene que el navegador interprete texto almacenado en la base de datos como código ejecutable?**
   - Funciones como `htmlspecialchars($valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')` transforman los caracteres con significado sintáctico en HTML (`<`, `>`, `&`, `"`, `'`) en sus entidades HTML equivalentes (`&lt;`, `&gt;`, `&amp;`, `&quot;`, `&#039;`). De este modo, el navegador renderiza el texto literalmente como caracteres visibles en pantalla en lugar de interpretarlo como etiquetas `<script>` o atributos de eventos (`onmouseover`, `onerror`), neutralizando ataques **XSS (Cross-Site Scripting)**.

---

## 3.2. Actividades de Apropiación del Conocimiento: Análisis del Diagrama de Actividades UML

- **¿Qué componente es responsable de consultar la base de datos?**
  El **Modelo** (`UsuarioModel` a través del método `obtenerTodosUsuarios()`, apoyado en la clase `Conexion` con PDO).

- **¿Por qué la vista no ejecuta directamente la consulta SQL?**
  Para mantener el desacoplamiento arquitectónico, evitar duplicación de consultas SQL en archivos de interfaz, centralizar el uso de sentencias preparadas contra inyección SQL y garantizar que la vista solo reciba datos ya procesados listos para renderizar.

- **¿Qué ocurriría si el controlador no existiera?**
  La vista tendría que comunicarse directamente con el modelo y procesar parámetros HTTP (`$_GET`, `$_POST`), degenerando en una arquitectura espagueti ("Script View") sin control de flujo, sin validación centralizada y difícil de escalar o depurar.

- **¿Qué ventajas aporta separar las responsabilidades en MVC?**
  Facilita el trabajo colaborativo en equipo (backend y frontend en paralelo), mejora la escalabilidad al evitar "Controladores Dios" (`FormularioController` vs `UsuarioController` vs `AuthController`), simplifica las pruebas unitarias, reutiliza modelos y refuerza la seguridad al centralizar validaciones y escapes de salida.

---

## 3.3. Configuración Aplicada a tu Base de Datos (`curso_php_mvc`)

- **Base de datos:** `curso_php_mvc` (`config/Database.php`)
- **Tabla:** `usuarios`
- **Columnas mapeadas:** `id`, `usuario`, `email`, `password`, `rol` (`ADMIN` / `CLIENTE`), `creado_en`
