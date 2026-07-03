<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $apunte ? 'Editar apunte' : 'Nuevo apunte' ?> · INDEL</title>
    <link rel="stylesheet" href="public/css/styles.css">
</head>
<body>

    <main class="tarjeta tarjeta-ancha">
        <h1><?= $apunte ? 'Editar apunte' : 'Nuevo apunte' ?></h1>

        <form method="POST" action="">
            <label>Título</label>
            <input type="text" name="titulo" value="<?= htmlspecialchars($apunte['titulo'] ?? '') ?>" required>

            <label>Materia</label>
            <input type="text" name="materia" value="<?= htmlspecialchars($apunte['materia'] ?? '') ?>">

            <label>Contenido</label>
            <textarea id="contenido" name="contenido" rows="8" required><?= htmlspecialchars($apunte['contenido'] ?? '') ?></textarea>
            <span id="contador" class="contador">0 caracteres</span>

            <button type="submit"><?= $apunte ? 'Actualizar' : 'Guardar' ?></button>
        </form>

        <?php if ($apunte): ?>
            <a class="link-borrar-form" href="index.php?accion=eliminar-apunte&id=<?= $apunte['id'] ?>" onclick="return confirm('¿Eliminar este apunte para siempre?')">Eliminar apunte</a>
        <?php endif; ?>

        <a class="volver" href="index.php?accion=apuntes">&larr; Volver a mis apuntes</a>
    </main>

    <script src="public/js/app.js"></script>
</body>
</html>
