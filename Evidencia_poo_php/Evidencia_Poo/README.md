# Evidencia POO en PHP 8.x — Guía de Aprendizaje 07 (SENA ADSO)

Proyecto modular en PHP 8.x aplicando Programación Orientada a Objetos (abstracción, encapsulamiento, visibilidad, getters/setters y separación de responsabilidades).

## Estructura del proyecto

```text
ADSO_Evidencia_POO/
├── clases/
│   └── Automovil.php          # Clase principal encapsulada (Actividad 3.4.3)
├── index.php                  # Script ejecutable principal en raíz (Actividad 3.4.3)
├── automovil_dinamica.php     # Taller práctico con color, velocidadInicial, acelerar y frenar (Actividad 3.4.2)
├── 01_codigo_imperativo.php   # Caso de estudio imperativo (Actividad 3.3.1)
├── poo.php                    # Caso de estudio POO inicial (Actividad 3.3.2)
└── README.md
```

## Diagrama de Clase UML (`Automovil`)

```text
+---------------------------------------------------------------+
|                           Automovil                           |
+---------------------------------------------------------------+
| - marca : string                                              |
| - modelo : string                                             |
| - color : string                                              |
| - velocidadInicial : float                                    |
| - velocidadActual : float                                     |
+---------------------------------------------------------------+
| + __construct(marca: string, modelo: string,                  |
|                 color: string = 'Blanco',                     |
|                 velocidadInicial: float = 0.0)                |
| + getMarca() : string                                         |
| + setMarca(marca: string) : void                              |
| + getModelo() : string                                        |
| + setModelo(modelo: string) : void                            |
| + getColor() : string                                         |
| + setColor(color: string) : void                              |
| + getVelocidadInicial() : float                               |
| + getVelocidadActual() : float                                |
| + mostrar() : void                                            |
| + acelerar(incremento: float) : void                          |
| + frenar() : void                                             |
+---------------------------------------------------------------+
```

## Ejecución local

1. Copiar la carpeta dentro del directorio público de tu servidor local (`www` en Laragon o `htdocs` en XAMPP).
2. Abrir en el navegador `http://localhost/ADSO_Evidencia_POO/index.php` o ejecutar por consola `php index.php`.
