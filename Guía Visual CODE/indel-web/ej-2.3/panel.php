<?php
require 'auth.php';
require 'db.php';

requireLogin();
$usuario = currentUser();

$stmt = getDB()->prepare('SELECT ultimo_login FROM usuarios WHERE id = ?');
$stmt->execute([$usuario['id']]);
$fila = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi panel · INDEL</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <main class="tarjeta">
        <h1>Hola, <?= htmlspecialchars($usuario['nombre']) ?> 👋</h1>
        <p class="detalle">Último acceso: <?= $fila['ultimo_login'] ?? 'este es tu primer ingreso' ?></p>
        <a class="boton-salir" href="logout.php">Cerrar sesión</a>
    </main>

</body>
</html>
