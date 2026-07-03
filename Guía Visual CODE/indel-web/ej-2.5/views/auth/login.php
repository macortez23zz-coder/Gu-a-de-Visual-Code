<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión · Apuntes INDEL</title>
    <link rel="stylesheet" href="public/css/styles.css">
</head>
<body>

    <main class="tarjeta">
        <h1>Iniciar sesión</h1>

        <?php if (!empty($recienRegistrado)): ?>
            <div class="aviso aviso-ok">Cuenta creada, ya puedes iniciar sesión.</div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="aviso aviso-error"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" action="index.php?accion=login">
            <label>Correo</label>
            <input type="email" name="email" required>

            <label>Contraseña</label>
            <input type="password" name="password" required>

            <button type="submit">Entrar</button>
        </form>

        <a class="volver" href="index.php?accion=registro">Crear una cuenta &rarr;</a>
    </main>

</body>
</html>
