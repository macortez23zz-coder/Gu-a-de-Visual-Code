<?php
session_start();

require_once 'config/database.php';
require_once 'helpers/auth.php';
require_once 'models/Usuario.php';
require_once 'models/Apunte.php';
require_once 'controllers/AuthController.php';
require_once 'controllers/ApunteController.php';

$accion = $_GET['accion'] ?? 'home';

$auth = new AuthController();
$apuntes = new ApunteController();
$esPost = $_SERVER['REQUEST_METHOD'] === 'POST';

match ($accion) {
    'home'            => require __DIR__ . '/views/home.php',
    'registro'        => $esPost ? $auth->registrar() : $auth->mostrarRegistro(),
    'login'           => $esPost ? $auth->login() : $auth->mostrarLogin(),
    'logout'          => $auth->logout(),
    'apuntes'         => $apuntes->index(),
    'crear-apunte'    => $apuntes->crear(),
    'editar-apunte'   => $apuntes->editar($_GET['id'] ?? 0),
    'eliminar-apunte' => $apuntes->eliminar($_GET['id'] ?? 0),
    default           => http_response_code(404),
};
