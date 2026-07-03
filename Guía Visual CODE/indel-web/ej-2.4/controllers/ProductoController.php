<?php
// El controlador orquesta: recibe la petición, usa el modelo, carga la vista

class ProductoController
{
    private Producto $modelo;

    public function __construct()
    {
        $this->modelo = new Producto();
    }

    public function index(): void
    {
        $productos = $this->modelo->todos();
        require __DIR__ . '/../views/productos/index.php';
    }

    public function crear(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->modelo->crear($_POST);
            header('Location: index.php');
            exit;
        }

        $producto = null; // formulario vacío
        require __DIR__ . '/../views/productos/form.php';
    }

    public function editar($id): void
    {
        $id = (int) $id;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->modelo->actualizar($id, $_POST);
            header('Location: index.php');
            exit;
        }

        $producto = $this->modelo->buscar($id);

        if (!$producto) {
            http_response_code(404);
            echo 'Producto no encontrado.';
            return;
        }

        require __DIR__ . '/../views/productos/form.php';
    }

    public function eliminar($id): void
    {
        $this->modelo->eliminar((int) $id);
        header('Location: index.php');
        exit;
    }
}
