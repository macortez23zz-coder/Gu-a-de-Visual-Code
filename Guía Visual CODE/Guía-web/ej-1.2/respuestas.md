# Ej 1.2 — Preguntas

**¿Qué diferencia hay entre `<article>` y `<section>`? ¿Cuándo usarías una sobre la otra?**

`<article>` representa un bloque de contenido que tiene sentido por sí solo, independiente del resto de la página: podría sacarse y publicarse aparte (por ejemplo, una entrada de blog, una noticia, o —como en este portafolio— cada proyecto individual) y seguiría siendo comprensible.

`<section>` agrupa contenido relacionado temáticamente dentro de un documento, pero no necesariamente tiene sentido fuera de ese contexto (por ejemplo, "Educación" o "Habilidades" en la página "Sobre mí"): son secciones de una misma historia, no piezas independientes.

Regla práctica: si el contenido podría vivir solo en un feed RSS o compartirse de forma aislada, es `<article>`. Si es un agrupador temático dentro de una página más grande, es `<section>`.
