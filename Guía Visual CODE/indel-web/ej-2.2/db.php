<?php
// Conexión única a la base de datos (patrón singleton simple)

function getDB(): PDO
{
    static $conexion = null;

    if ($conexion === null) {
        $conexion = new PDO(
            'mysql:host=localhost;dbname=indel_inventario;charset=utf8mb4',
            'root',
            '', // en XAMPP por defecto root no tiene contraseña
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]
        );
    }

    return $conexion;
}
