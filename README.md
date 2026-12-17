# Anaquel

E-commerce de libros. Proyecto de aprendizaje, en desarrollo.

> **Estado:** documento provisional. Las decisiones de diseño y arquitectura pueden cambiar a medida que avanza el proyecto.

## Objetivo

Construir una tienda online de libros para practicar y consolidar:

-   Laravel como framework backend
-   Eloquent como ORM para modelar libros, autores, categorías, pedidos y pagos
-   Integración de pagos con Mercado Pago en el entorno Sandbox

El ritmo es pausado, sin fechas límite, priorizando entender cada parte antes de avanzar.

## Stack tecnológico

| Capa      | Tecnología             |
| --------- | ---------------------- |
| Framework | Laravel                |
| ORM       | Eloquent               |
| Pagos     | Mercado Pago (Sandbox) |

## Identidad visual

### Tipografías

| Uso               | Fuente                | Notas                                                     |
| ----------------- | --------------------- | --------------------------------------------------------- |
| Títulos           | Fraunces              | Serif editorial (Google Fonts)                            |
| Cuerpo e interfaz | Inter o Source Sans 3 | Legibles en pantalla; para precios, botones y formularios |

### Paleta de colores

| Rol              | Nombre             | Hex       | Uso                                                   |
| ---------------- | ------------------ | --------- | ----------------------------------------------------- |
| Primario         | Tinta profunda     | `#2B2A4C` | Encabezados, navegación                               |
| Acción           | Terracota oscuro   | `#9A4E35` | Botones principales, enlaces, íconos, texto destacado |
| Decorativo       | Terracota original | `#B5654A` | Bordes, fondos de banners, ilustraciones (sin texto)  |
| Fondo            | Crema              | `#F7F3EC` | Fondo general                                         |
| Superficie       | Blanco             | `#FFFFFF` | Tarjetas y paneles                                    |
| Texto principal  | Negro azulado      | `#1F1E2E` | Cuerpo de texto                                       |
| Texto secundario | Gris violáceo      | `#6B6878` | Metadatos, descripciones secundarias                  |
| Éxito            | Verde bosque       | `#3F6E4D` | Stock disponible, compra confirmada                   |
| Error            | Rojo ladrillo      | `#B03A2E` | Alertas y errores de validación                       |

### Iconografía

-   **Familia:** Lucide Icons (estilo línea).
-   **Regla:** un solo estilo (línea) y grosor consistente en toda la aplicación.
