<?php
class ApunteController
{
    private Apunte $modelo;

    public function __construct()
    {
        $this->modelo = new Apunte();
    }

    public function index(): void
    {
        requireLogin();
        $usuario = currentUser();
        $busqueda = trim($_GET['q'] ?? '');
        $apuntes = $this->modelo->deUsuario($usuario['id'], $busqueda);

        require __DIR__ . '/../views/apuntes/index.php';
    }

    public function crear(): void
    {
        requireLogin();
        $usuario = currentUser();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->modelo->crear($usuario['id'], $_POST);
            header('Location: index.php?accion=apuntes');
            exit;
        }

        $apunte = null;
        require __DIR__ . '/../views/apuntes/form.php';
    }

    public function editar($id): void
    {
        requireLogin();
        $usuario = currentUser();
        $id = (int) $id;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->modelo->actualizar($id, $usuario['id'], $_POST);
            header('Location: index.php?accion=apuntes');
            exit;
        }

        $apunte = $this->modelo->buscar($id, $usuario['id']);

        if (!$apunte) {
            http_response_code(404);
            echo 'Apunte no encontrado.';
            return;
        }

        require __DIR__ . '/../views/apuntes/form.php';
    }

    public function eliminar($id): void
    {
        requireLogin();
        $usuario = currentUser();
        $this->modelo->eliminar((int) $id, $usuario['id']);

        header('Location: index.php?accion=apuntes');
        exit;
    }
}
