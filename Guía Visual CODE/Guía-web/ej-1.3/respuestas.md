# Ej 1.3 — Preguntas

**¿Qué diferencia hay entre `display:grid` y `display:flex`? Da un ejemplo concreto de cuándo usarías cada uno.**

`display:flex` organiza elementos en **una sola dimensión** (fila o columna) y es ideal cuando el contenido debe fluir y ajustarse de forma flexible, como una barra de navegación cuyos enlaces se acomodan en una fila, o una fila de tarjetas de proyecto que se envuelven según el espacio disponible.

`display:grid` organiza elementos en **dos dimensiones** (filas y columnas a la vez) y es ideal cuando necesitas un layout estructurado, como el `main` de este portafolio: una columna principal de contenido + un sidebar, definidos explícitamente con `grid-template-columns: 2fr 1fr`.

Regla práctica: si solo te importa cómo se acomodan los elementos en una línea, usa Flexbox. Si necesitas controlar filas y columnas simultáneamente (el "esqueleto" de la página), usa Grid.
