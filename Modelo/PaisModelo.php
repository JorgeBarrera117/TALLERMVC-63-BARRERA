<?php
require_once __DIR__ . "/../config/conexion.php";
class PaisModelo{
    private PDO $conexion;
    public function __construct(){
        $this->conexion = (new Conexion())->conectar();
    }
    public function obtenerPaises(): array{
        $sql = "SELECT code, name , continent FROM country ORDER BY NAME";
        $consulta = $this->conexion->query($sql);
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }
    public function actualizarPais(string $code, string $name, string $continent): bool{
        $sql = "UPDATE country SET name = :name, continent = :continent WHERE code = :code";
        $consulta = $this->conexion->prepare($sql);
        $consulta->bindParam(':name', $name);
        $consulta->bindParam(':continent', $continent);
        $consulta->bindParam(':code', $code);
        return $consulta->execute();
    }

    public function agregarPais(string $code, string $name, string $continent): bool{
        $sql = "INSERT INTO country (code, name, continent) VALUES (:code, :name, :continent)";
        try {
            $consulta = $this->conexion->prepare($sql);
            $consulta->bindParam(':code', $code);
            $consulta->bindParam(':name', $name);
            $consulta->bindParam(':continent', $continent);
            return $consulta->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    public function eliminarPais(string $code): bool{
        $sql = "DELETE FROM country WHERE code = :code";
        try {
            $consulta = $this->conexion->prepare($sql);
            $consulta->bindParam(':code', $code);
            return $consulta->execute();
        } catch (PDOException $e) {
            return false;
        }
    }
}
?>