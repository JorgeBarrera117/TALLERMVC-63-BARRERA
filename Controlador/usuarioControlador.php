<?php
require_once __DIR__ . "/../Modelo/usuarioModelo.php";

class UsuarioControlador {
    private UsuarioModelo $usuarioModelo;

    public function __construct() {
        $this->usuarioModelo = new UsuarioModelo();
    }

    public function mostrarLogin($error = ''): void {
        require_once __DIR__ . "/../Vista/layout/header.php";
        require_once __DIR__ . "/../Vista/usuario/login.php";
        require_once __DIR__ . "/../Vista/layout/footer.php";
    }

    public function procesarLogin(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            
            $usuario = $this->usuarioModelo->verificarUsuario($username, $password);
            
            if ($usuario) {
                // Iniciar sesión guardando datos en $_SESSION
                $_SESSION['user_id'] = $usuario['id'];
                $_SESSION['username'] = $usuario['username'];
                header("Location: index.php");
                exit();
            } else {
                $this->mostrarLogin("Usuario o contraseña incorrectos.");
            }
        }
    }

    public function mostrarRegistro($error = '', $success = ''): void {
        require_once __DIR__ . "/../Vista/layout/header.php";
        require_once __DIR__ . "/../Vista/usuario/registro.php";
        require_once __DIR__ . "/../Vista/layout/footer.php";
    }

    public function procesarRegistro(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $edad = (int)($_POST['edad'] ?? 0);
            $cedula = trim($_POST['cedula'] ?? '');
            $correo = trim($_POST['correo'] ?? '');
            $password = trim($_POST['password'] ?? '');
            $confirm_password = trim($_POST['confirm_password'] ?? '');
            
            if ($username !== '' && $password !== '' && $edad > 0 && $cedula !== '' && $correo !== '' && $confirm_password !== '') {
                if ($password !== $confirm_password) {
                    $this->mostrarRegistro("Las contraseñas no coinciden. Por favor, intenta de nuevo.");
                    return;
                }

                $registrado = $this->usuarioModelo->registrarUsuario($username, $password, $edad, $cedula, $correo);
                if ($registrado) {
                    // Iniciar sesión automáticamente tras el registro
                    $usuario = $this->usuarioModelo->verificarUsuario($username, $password);
                    if ($usuario) {
                        $_SESSION['user_id'] = $usuario['id'];
                        $_SESSION['username'] = $usuario['username'];
                        header("Location: index.php");
                        exit();
                    } else {
                        $this->mostrarRegistro('', "Registro exitoso. ¡Ahora puedes iniciar sesión!");
                    }
                } else {
                    $this->mostrarRegistro("Error al registrar. Es posible que el usuario, correo o cédula ya estén registrados.");
                }
            } else {
                $this->mostrarRegistro("Por favor, completa todos los campos correctamente.");
            }
        }
    }

    public function cerrarSesion(): void {
        session_unset();
        session_destroy();
        header("Location: index.php?action=login");
        exit();
    }
}
?>
