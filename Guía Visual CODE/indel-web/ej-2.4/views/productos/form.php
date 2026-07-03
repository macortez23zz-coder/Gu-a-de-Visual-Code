<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $producto ? 'Editar' : 'Nuevo' ?> producto · INDEL</title>
    <link rel="stylesheet" href="public/styles.css">
</head>
<body>

    <main class="tarjeta">
        <h1><?= $producto ? 'Editar producto' : 'Nuevo producto' ?></h1>

        <form method="POST" action="">
            <label>Nombre</label>
            <input type="text" name="nombre" value="<?= htmlspecialchars($producto['nombre'] ?? '') ?>" required>

            <label>Descripción</label>
            <textarea name="descripcion" rows="3"><?= htmlspecialchars($producto['descripcion'] ?? '') ?></textarea>

            <label>Precio</label>
            <input type="number" step="0.01" min="0" name="precio" value="<?= $producto['precio'] ?? '' ?>" required>

            <label>Stock</label>
            <input type="number" min="0" name="stock" value="<?= $producto['stock'] ?? '' ?>" required>

            <button type="submit"><?= $producto ? 'Actualizar' : 'Guardar' ?></button>
        </form>

        <a class="volver" href="index.php">&larr; Volver al inventario</a>
    </main>

</body>
</html>
