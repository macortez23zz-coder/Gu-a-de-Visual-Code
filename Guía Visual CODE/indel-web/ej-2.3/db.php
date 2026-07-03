<?php
function getDB(): PDO
{
    static $conexion = null;

    if ($conexion === null) {
        $conexion = new PDO(
            'mysql:host=localhost;dbname=indel_inventario;charset=utf8mb4',
            'root',
            '',
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]
        );
    }

    return $conexion;
}
