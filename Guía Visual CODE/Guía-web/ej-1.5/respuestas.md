# Ej 1.5 — Preguntas

**¿Qué es una API REST?**
Es una forma de exponer datos o funcionalidad de un servidor a través de HTTP, organizada alrededor de "recursos" (por ejemplo, un Pokémon) accesibles mediante URLs predecibles, usando los verbos HTTP estándar (GET para leer, POST para crear, PUT/PATCH para actualizar, DELETE para borrar). La comunicación normalmente se hace en formato JSON, y cada petición es independiente: el servidor no guarda "memoria" de peticiones anteriores (es "stateless").

**¿Qué significa el código de estado 200, 404 y 500?**
- **200 OK**: la petición se procesó correctamente y el servidor devuelve los datos solicitados.
- **404 Not Found**: el recurso pedido no existe en el servidor (en este ejercicio, ese Pokémon no existe en la PokéAPI).
- **500 Internal Server Error**: algo falló del lado del servidor mientras procesaba la petición; no es culpa del cliente, sino de un error interno del backend.
