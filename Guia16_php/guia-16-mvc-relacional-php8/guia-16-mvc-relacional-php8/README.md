# Guía 16 - Gestión de Relaciones Uno a Muchos (1:N) en MVC con PHP 8.x

## Base de datos configurada
- Base de datos: `curso_php_mvc`
- Tablas relacionadas: `categorias` (1) -> `productos` (N) mediante `fk_productos_categorias` (`categoria_id` -> `categorias.id`, `ON DELETE RESTRICT ON UPDATE CASCADE`).

## Preguntas de Reflexión Inicial (3.1)
1. **¿Qué problemas de integridad y rendimiento genera el almacenamiento repetido de cadenas de texto libres para clasificar registros?**
   Genera inconsistencias (mayúsculas/minúsculas o variantes como "Bebidas", "bebida" y "Refrescos"), reportes inexactos o fragmentados, mayor consumo de espacio y actualizaciones masivas propensas a error cuando cambia un nombre.
2. **¿De qué manera la normalización relacional y el uso de la relación Uno a Muchos (1:N) resuelve la duplicación de datos?**
   Separa las categorías en una tabla padre (`categorias`) con clave primaria `id` y enlaza `productos` mediante la llave foránea `categoria_id`, centralizando el nombre y permitiendo actualizarlo en un solo lugar.
3. **¿Cómo debe interactuar el Controlador en la arquitectura MVC cuando un formulario necesita datos de dos modelos distintos?**
   El controlador coordina ambos modelos: consulta `CategoriaModel::obtenerCategoriasModel()` para llenar el `<select>` dinámico del formulario y luego envía los datos validados del producto a `ProductoModel::registrarProductoModel()`.
