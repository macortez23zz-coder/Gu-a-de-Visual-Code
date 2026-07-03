<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis apuntes · INDEL</title>
    <link rel="stylesheet" href="public/css/styles.css">
</head>
<body>

    <header class="barra">
        <span class="marca">Apuntes INDEL</span>
        <div class="usuario">
            <span>👤 <?= htmlspecialchars($usuario['nombre']) ?></span>
            <a href="index.php?accion=logout">Cerrar sesión</a>
        </div>
    </header>

    <main class="contenedor">
        <div class="encabezado">
            <h1>Mis apuntes · <?= count($apuntes) ?> entradas</h1>
            <a class="boton" href="index.php?accion=crear-apunte">+ Nuevo apunte</a>
        </div>

        <input type="text" id="buscador" class="buscador" placeholder="Buscar en mis apuntes..." value="<?= htmlspecialchars($busqueda) ?>">

        <div id="lista-apuntes">
            <?php if (count($apuntes) === 0): ?>
                <p class="vacio">Todavía no tienes apuntes guardados.</p>
            <?php endif; ?>

            <?php foreach ($apuntes as $a): ?>
                <a class="fila-apunte" href="index.php?accion=editar-apunte&id=<?= $a['id'] ?>">
                    <div>
                        <strong><?= htmlspecialchars($a['titulo']) ?></strong>
                        <p><?= htmlspecialchars($a['materia']) ?> · actualizado <?= date('d/m/Y', strtotime($a['actualizado'])) ?></p>
                    </div>
                    <span class="borrar" onclick="event.preventDefault(); confirmarBorrado(<?= $a['id'] ?>)">✕</span>
                </a>
            <?php endforeach; ?>
        </div>
    </main>

    <script src="public/js/app.js"></script>
</body>
</html>
