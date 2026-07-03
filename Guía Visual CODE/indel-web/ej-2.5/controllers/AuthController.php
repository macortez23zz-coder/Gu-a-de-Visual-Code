<?php
class AuthController
{
    private Usuario $modelo;

    public function __construct()
    {
        $this->modelo = new Usuario();
    }

    public function mostrarRegistro(): void
    {
        $error = null;
        require __DIR__ . '/../views/auth/registro.php';
    }

    public function registrar(): void
    {
        $email  = trim($_POST['email'] ?? '');
        $clave  = $_POST['password'] ?? '';
        $nombre = trim($_POST['nombre'] ?? '');
        $error  = null;

        if (strlen($clave) < 8) {
            $error = 'La contraseña necesita al menos 8 caracteres.';
            require __DIR__ . '/../views/auth/registro.php';
            return;
        }

        try {
            $this->modelo->registrar($email, $clave, $nombre);
            header('Location: index.php?accion=login&registrado=1');
            exit;
        } catch (PDOException $e) {
            $error = 'Ese correo ya está registrado.';
            require __DIR__ . '/../views/auth/registro.php';
        }
    }

    public function mostrarLogin(): void
    {
        $error = null;
        $recienRegistrado = isset($_GET['registrado']);
        require __DIR__ . '/../views/auth/login.php';
    }

    public function login(): void
    {
        $email = trim($_POST['email'] ?? '');
        $clave = $_POST['password'] ?? '';

        $usuario = $this->modelo->buscarPorEmail($email);

        if ($usuario && password_verify($clave, $usuario['password_hash'])) {
            $_SESSION['user_id'] = $usuario['id'];
            $_SESSION['nombre']  = $usuario['nombre'];
            $this->modelo->registrarLogin($usuario['id']);

            header('Location: index.php?accion=apuntes');
            exit;
        }

        $error = 'Correo o contraseña incorrectos.';
        $recienRegistrado = false;
        require __DIR__ . '/../views/auth/login.php';
    }

    public function logout(): void
    {
        session_destroy();
        header('Location: index.php');
        exit;
    }
}
