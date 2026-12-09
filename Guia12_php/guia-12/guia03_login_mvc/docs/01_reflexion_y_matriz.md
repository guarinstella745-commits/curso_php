# Guía 12 · Reflexión inicial y matriz conceptual

## 3.1 Preguntas orientadoras

**1. ¿Qué fallas estructurales presenta la validación basada solo en parámetros visibles en la URL?**
- La URL la controla el cliente: cualquiera puede escribirla, copiarla o compartirla (`panel.php?modulo=inventarios`).
- No existe ninguna verificación de identidad en el servidor; el parámetro solo indica *qué* ver, no *quién* lo ve.
- Es predecible y manipulable (fuerza bruta de nombres de módulo, enlaces compartidos, historial del navegador).
- Los parámetros quedan en logs del servidor, del proxy y en el historial.
- Falla el principio de «denegar por defecto»: se muestra todo salvo que algo lo impida.

**2. ¿Por qué HTTP es «sin estado» y cómo `$_SESSION` simula persistencia?**
HTTP trata cada petición como independiente: el servidor no recuerda que la petición anterior fue un login exitoso.
PHP genera un identificador de sesión, lo envía al navegador en una cookie (`PHPSESSID`) y guarda en el servidor
los datos asociados en `$_SESSION`. En cada petición el navegador devuelve la cookie, `session_start()` reanuda la
sesión con ese ID y los datos vuelven a estar disponibles. El estado vive en el servidor; el cliente solo guarda el ID.

**3. ¿Por qué `if ($claveInput == $claveBD)` es inviable con `password_hash`?**
`password_hash()` no cifra de forma reversible: calcula un hash lento (bcrypt) con una *sal* aleatoria distinta en
cada llamada, así que el mismo texto produce hashes diferentes. La contraseña escrita ("PasswordDemo2026!") nunca
será igual, como cadena, al hash guardado (`$2y$10$...`). Por eso se usa `password_verify($claveInput, $hashBD)`,
que extrae la sal y el costo del hash, recalcula y compara en tiempo constante. Además, si alguien roba la base de
datos, solo obtiene hashes lentos de atacar y no las contraseñas.

## 3.2 Matriz de diagnóstico

> Las columnas «Estado de dominio» y «Necesidad de refuerzo» son una autoevaluación: complételas usted.

| Concepto / componente técnico | Descripción del funcionamiento | Estado de dominio (Alto/Medio/Bajo) | Necesidad de refuerzo |
|---|---|---|---|
| Sentencia SQL `SELECT ... WHERE` | Consulta condicional que recupera únicamente el registro que coincida con una llave o criterio (ej. `email = :email`). | | |
| Método `PDOStatement::fetch()` | Obtiene la siguiente fila de un conjunto de resultados como arreglo asociativo u objeto; `false` si no hay más. | | |
| Función `password_verify()` | Comprueba que una contraseña en texto plano coincida con un hash generado por `password_hash()`. | | |
| Mecanismo `session_start()` | Inicia una sesión nueva o reanuda la existente a partir del ID enviado en la cookie `PHPSESSID`. | | |
| Superglobal `$_SESSION` | Arreglo asociativo con las variables persistentes de la sesión del usuario activo, almacenadas en el servidor. | | |
| `session_regenerate_id()` | Reemplaza el ID de sesión por uno nuevo aleatorio, conservando los datos; evita la fijación de sesión. | | |
