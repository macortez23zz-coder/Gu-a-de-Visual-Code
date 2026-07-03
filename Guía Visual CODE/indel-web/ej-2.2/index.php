<?php
require 'db.php';

$productos = getDB()->query('SELECT * FROM productos ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario · INDEL</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <main class="contenedor">
        <div class="encabezado">
            <h1>Inventario INDEL</h1>
            <a class="boton" href="crear.php">+ Nuevo producto</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($productos as $p): ?>
                    <tr>
                        <td><?= $p['id'] ?></td>
                        <td><?= htmlspecialchars($p['nombre']) ?></td>
                        <td>$<?= number_format($p['precio'], 2) ?></td>
                        <td><?= $p['stock'] ?></td>
                        <td class="acciones">
                            <a class="link-editar" href="editar.php?id=<?= $p['id'] ?>">editar</a>
                            <a class="link-borrar" href="eliminar.php?id=<?= $p['id'] ?>" onclick="return confirm('¿Eliminar este producto?')">borrar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>

</body>
</html>
