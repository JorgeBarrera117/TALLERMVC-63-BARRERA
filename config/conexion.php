<?php
class Conexion{
    private string $host = "localhost";
        private string $db = "world";
    private string $port = "3307";
    private string $user = "root";
    private string $pass = "";
    private $conexion;
    public function conectar(): PDO{
        try {
            $dsn="mysql:host={$this->host};dbname={$this->db};port={$this->port}";
            $this->conexion = new PDO($dsn, $this->user, $this->pass);
            $this->conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $this->conexion;
        } catch (PDOException $e) {
            echo "Error de conexión: " . $e->getMessage();
            exit;
        }
    }
}
?>