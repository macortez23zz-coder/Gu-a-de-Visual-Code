<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = getDB()->prepare(
        'INSERT INTO productos (nombre, descripcion, precio, stock) VALUES (?, ?, ?, ?)'
    );
    $stmt->execute([
        $_POST['nombre'],
        $_POST['descripcion'],
        $_POST['precio'],
        $_POST['stock'],
    ]);

    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo producto · INDEL</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <main class="tarjeta">
        <h1>Nuevo producto</h1>

        <form method="POST" action="">
            <label>Nombre</label>
            <input type="text" name="nombre" required>

            <label>Descripción</label>
            <textarea name="descripcion" rows="3"></textarea>

            <label>Precio</label>
            <input type="number" step="0.01" min="0" name="precio" required>

            <label>Stock</label>
            <input type="number" min="0" name="stock" required>

            <button type="submit">Guardar</button>
        </form>

        <a class="volver" href="index.php">&larr; Volver al inventario</a>
    </main>

</body>
</html>
