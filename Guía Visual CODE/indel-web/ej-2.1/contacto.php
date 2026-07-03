<?php
// Formulario de contacto - procesa sus propios datos (action="")

$errores = [];
$datos = ['nombre' => '', 'email' => '', 'asunto' => 'General', 'mensaje' => ''];
$mensajeEnviado = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Nunca confío en lo que llega del navegador, así que limpio todo primero
    $datos['nombre']  = htmlspecialchars(trim($_POST['nombre'] ?? ''));
    $datos['email']   = htmlspecialchars(trim($_POST['email'] ?? ''));
    $datos['asunto']  = htmlspecialchars(trim($_POST['asunto'] ?? ''));
    $datos['mensaje'] = htmlspecialchars(trim($_POST['mensaje'] ?? ''));

    if (strlen($datos['nombre']) < 2) {
        $errores[] = 'Escribe un nombre de al menos 2 letras.';
    }

    if (!filter_var($datos['email'], FILTER_VALIDATE_EMAIL)) {
        $errores[] = 'El correo no tiene un formato válido.';
    }

    if ($datos['mensaje'] === '') {
        $errores[] = 'No puedes enviar un mensaje vacío.';
    }

    if (count($errores) === 0) {
        $linea = date('Y-m-d H:i:s') . " | {$datos['nombre']} <{$datos['email']}> | {$datos['asunto']} | {$datos['mensaje']}" . PHP_EOL;
        file_put_contents(__DIR__ . '/mensajes.txt', $linea, FILE_APPEND);

        $mensajeEnviado = true;
        $datos = ['nombre' => '', 'email' => '', 'asunto' => 'General', 'mensaje' => ''];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto · INDEL</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <main class="tarjeta">
        <h1>Contáctanos</h1>

        <?php if ($mensajeEnviado): ?>
            <div class="aviso aviso-ok">Tu mensaje fue recibido, gracias.</div>
        <?php endif; ?>

        <?php if (count($errores) > 0): ?>
            <div class="aviso aviso-error">
                <strong>Revisa lo siguiente:</strong>
                <ul>
                    <?php foreach ($errores as $err): ?>
                        <li><?= $err ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <label for="nombre">Nombre</label>
            <input type="text" id="nombre" name="nombre" value="<?= $datos['nombre'] ?>" required>

            <label for="email">Correo</label>
            <input type="email" id="email" name="email" value="<?= $datos['email'] ?>" required>

            <label for="asunto">Asunto</label>
            <select id="asunto" name="asunto">
                <option <?= $datos['asunto'] === 'General' ? 'selected' : '' ?>>General</option>
                <option <?= $datos['asunto'] === 'Soporte' ? 'selected' : '' ?>>Soporte</option>
                <option <?= $datos['asunto'] === 'Sugerencia' ? 'selected' : '' ?>>Sugerencia</option>
            </select>

            <label for="mensaje">Mensaje</label>
            <textarea id="mensaje" name="mensaje" rows="5" required><?= $datos['mensaje'] ?></textarea>

            <button type="submit">Enviar</button>
        </form>
    </main>

</body>
</html>
