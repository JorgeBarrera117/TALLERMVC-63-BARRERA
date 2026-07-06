<?php
require_once __DIR__ . "/../config/conexion.php";

class UsuarioModelo {
    private PDO $conexion;

    public function __construct() {
        $this->conexion = (new Conexion())->conectar();
    }

    public function registrarUsuario(string $username, string $password): bool {
        // Encriptar la contraseña de forma segura
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        $sql = "INSERT INTO users (username, password) VALUES (:username, :password)";
        try {
            $consulta = $this->conexion->prepare($sql);
            $consulta->bindParam(':username', $username);
            $consulta->bindParam(':password', $hashedPassword);
            return $consulta->execute();
        } catch (PDOException $e) {
            // Error, posiblemente el username ya existe (UNIQUE constraint)
            return false;
        }
    }

    public function verificarUsuario(string $username, string $password): bool|array {
        $sql = "SELECT id, username, password FROM users WHERE username = :username";
        $consulta = $this->conexion->prepare($sql);
        $consulta->bindParam(':username', $username);
        $consulta->execute();
        
        $usuario = $consulta->fetch(PDO::FETCH_ASSOC);
        
        // password_verify comprueba que la contraseña en texto plano coincida con el hash
        if ($usuario && password_verify($password, $usuario['password'])) {
            return $usuario;
        }
        
        return false;
    }
}
?>
