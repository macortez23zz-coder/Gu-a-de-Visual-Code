<?php
require 'db.php';

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email  = trim($_POST['email'] ?? '');
    $clave  = $_POST['password'] ?? '';
    $nombre = trim($_POST['nombre'] ?? '');

    if (strlen($clave) < 8) {
        $error = 'La contraseña necesita al menos 8 caracteres.';
    } else {
        try {
            $hash = password_hash($clave, PASSWORD_DEFAULT);

            $stmt = getDB()->prepare(
                'INSERT INTO usuarios (email, password_hash, nombre) VALUES (?, ?, ?)'
            );
            $stmt->execute([$email, $hash, $nombre]);

            header('Location: login.php?registrado=1');
            exit;
        } catch (PDOException $e) {
            $error = 'Ese correo ya está registrado.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro · INDEL</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <main class="tarjeta">
        <h1>Crear cuenta</h1>

        <?php if ($error): ?>
            <div class="aviso aviso-error"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <label>Nombre</label>
            <input type="text" name="nombre" required>

            <label>Correo</label>
            <input type="email" name="email" required>

            <label>Contraseña</label>
            <input type="password" name="password" minlength="8" required>

            <button type="submit">Registrarme</button>
        </form>

        <a class="volver" href="login.php">Ya tengo cuenta &rarr;</a>
    </main>

</body>
</html>
