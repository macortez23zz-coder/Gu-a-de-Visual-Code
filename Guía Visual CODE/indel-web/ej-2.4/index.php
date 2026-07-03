<?php
// Punto de entrada único: todo pasa por aquí

require_once 'config/database.php';
require_once 'models/Producto.php';
require_once 'controllers/ProductoController.php';

$accion = $_GET['accion'] ?? 'index';
$controlador = new ProductoController();

match ($accion) {
    'index'    => $controlador->index(),
    'crear'    => $controlador->crear(),
    'editar'   => $controlador->editar($_GET['id'] ?? 0),
    'eliminar' => $controlador->eliminar($_GET['id'] ?? 0),
    default    => http_response_code(404),
};
