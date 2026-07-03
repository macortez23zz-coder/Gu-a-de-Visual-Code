<?php
require 'db.php';

$id = (int) ($_GET['id'] ?? 0);

$stmt = getDB()->prepare('SELECT * FROM productos WHERE id = ?');
$stmt->execute([$id]);
$producto = $stmt->fetch();

if (!$producto) {
    http_response_code(404);
    echo 'Producto no encontrado.';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = getDB()->prepare(
        'UPDATE productos SET nombre = ?, descripcion = ?, precio = ?, stock = ? WHERE id = ?'
    );
    $stmt->execute([
        $_POST['nombre'],
        $_POST['descripcion'],
        $_POST['precio'],
        $_POST['stock'],
        $id,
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
    <title>Editar producto · INDEL</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <main class="tarjeta">
        <h1>Editar producto</h1>

        <form method="POST" action="">
            <label>Nombre</label>
            <input type="text" name="nombre" value="<?= htmlspecialchars($producto['nombre']) ?>" required>

            <label>Descripción</label>
            <textarea name="descripcion" rows="3"><?= htmlspecialchars($producto['descripcion']) ?></textarea>

            <label>Precio</label>
            <input type="number" step="0.01" min="0" name="precio" value="<?= $producto['precio'] ?>" required>

            <label>Stock</label>
            <input type="number" min="0" name="stock" value="<?= $producto['stock'] ?>" required>

            <button type="submit">Actualizar</button>
        </form>

        <a class="volver" href="index.php">&larr; Volver al inventario</a>
    </main>

</body>
</html>
