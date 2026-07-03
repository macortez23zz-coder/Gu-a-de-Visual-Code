<?php
require 'db.php';

$id = (int) ($_GET['id'] ?? 0);

if ($id > 0) {
    $stmt = getDB()->prepare('DELETE FROM productos WHERE id = ?');
    $stmt->execute([$id]);
}

header('Location: index.php');
exit;
