# Ej 1.1 — Preguntas

**¿Qué hace el atajo `!` + Tab?**
Es un snippet de Emmet. Al escribir `!` dentro de un archivo `.html` y presionar Tab, VS Code expande automáticamente el esqueleto básico de un documento HTML5: `<!DOCTYPE html>`, `<html lang="en">`, `<head>` con `<meta charset>` y `<meta viewport>`, `<title>` y `<body>` vacío listo para escribir. Ahorra tener que escribir esa estructura repetitiva a mano cada vez.

**¿Por qué Live Server recarga automáticamente?**
Live Server levanta un pequeño servidor local (en `127.0.0.1:5500`) e inyecta un script en la página que abre una conexión WebSocket con el editor. Cuando VS Code detecta que guardaste un cambio en un archivo del proyecto, avisa a esa conexión y el navegador recibe la señal para recargar la página sin que tengas que hacerlo manualmente (esto se llama "live reload").
