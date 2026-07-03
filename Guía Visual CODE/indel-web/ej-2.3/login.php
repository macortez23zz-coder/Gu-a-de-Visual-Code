<?php
session_start();
require 'db.php';

$error = null;
$recienRegistrado = isset($_GET['registrado']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $clave = $_POST['password'] ?? '';

    $stmt = getDB()->prepare('SELECT * FROM usuarios WHERE email = ?');
    $stmt->execute([$email]);
    $usuario = $stmt->fetch();

    if ($usuario && password_verify($clave, $usuario['password_hash'])) {
        $_SESSION['user_id'] = $usuario['id'];
        $_SESSION['nombre']  = $usuario['nombre'];

        getDB()->prepare('UPDATE usuarios SET ultimo_login = NOW() WHERE id = ?')
                ->execute([$usuario['id']]);

        header('Location: panel.php');
        exit;
    }

    $error = 'Correo o contraseña incorrectos.';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión · INDEL</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <main class="tarjeta">
        <h1>Iniciar sesión</h1>

        <?php if ($recienRegistrado): ?>
            <div class="aviso aviso-ok">Cuenta creada, ya puedes iniciar sesión.</div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="aviso aviso-error"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <label>Correo</label>
            <input type="email" name="email" required>

            <label>Contraseña</label>
            <input type="password" name="password" required>

            <button type="submit">Entrar</button>
        </form>

        <a class="volver" href="registro.php">Crear una cuenta &rarr;</a>
    </main>

</body>
</html>
