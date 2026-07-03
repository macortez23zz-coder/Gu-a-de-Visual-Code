# Apuntes INDEL — Proyecto integrador (Ej 2.5)

Sistema de apuntes de clase con registro, login y un CRUD privado por usuario.

## Cómo instalar

1. Copia esta carpeta a `htdocs/indel-web/ej-2.5/`.
2. Abre phpMyAdmin e importa, en este orden:
   - `usuarios.sql` (del ej. 2.3)
   - `esquema-final.sql` (de esta carpeta)
3. Visita `http://localhost/indel-web/ej-2.5/`.

## Qué hace cada carpeta

- `config/` — conexión a la base de datos (PDO).
- `models/` — clases que hablan con la base de datos (`Usuario`, `Apunte`).
- `controllers/` — la lógica de cada acción (registro, login, CRUD de apuntes).
- `views/` — solo HTML, sin lógica de negocio.
- `public/` — CSS y JS que el navegador sí puede ver directamente.
- `helpers/auth.php` — funciones para proteger páginas y saber quién inició sesión.
- `index.php` — único punto de entrada; todo pasa por `?accion=...`.
