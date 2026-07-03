<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro · Apuntes INDEL</title>
    <link rel="stylesheet" href="public/css/styles.css">
</head>
<body>

    <main class="tarjeta">
        <h1>Crear cuenta</h1>

        <?php if ($error): ?>
            <div class="aviso aviso-error"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" action="index.php?accion=registro">
            <label>Nombre</label>
            <input type="text" name="nombre" required>

            <label>Correo</label>
            <input type="email" name="email" required>

            <label>Contraseña</label>
            <input type="password" name="password" minlength="8" required>

            <button type="submit">Registrarme</button>
        </form>

        <a class="volver" href="index.php?accion=login">Ya tengo cuenta &rarr;</a>
    </main>

</body>
</html>
