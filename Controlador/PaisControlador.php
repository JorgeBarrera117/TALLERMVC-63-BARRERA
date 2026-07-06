<?php
require_once __DIR__ . "/../Modelo/paisModelo.php";
class PaisControlador{
    private PaisModelo $paisModelo;
    public function __construct(){
        $this->paisModelo = new PaisModelo();
    }
    public function obtenerPaises(): void{
        $paises = $this->paisModelo->obtenerPaises();
        $cantidad=count($paises);
        require_once __DIR__ . "/../Vista/layout/header.php";
        require_once __DIR__ . "/../Vista/pais/pais.php";
        require_once __DIR__ . "/../Vista/layout/footer.php";
    }
    public function actualizarPais(): void{
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $code = $_POST['codigo']??'';
            $name = $_POST['nombre']??'';
            $continent = $_POST['continente']??'';
            if($code !== '' && $name !== '' && $continent !== ''){
                $this->paisModelo->actualizarPais($code, $name, $continent);
            }
        }
        header("Location: index.php");
        exit();
    }

    public function agregarPais(): void{
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $code = strtoupper(trim($_POST['codigo']??''));
            $name = trim($_POST['nombre']??'');
            $continent = trim($_POST['continente']??'');
            if($code !== '' && $name !== '' && $continent !== ''){
                $this->paisModelo->agregarPais($code, $name, $continent);
            }
        }
        header("Location: index.php");
        exit();
    }

    public function eliminarPais(): void{
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $code = trim($_POST['codigo']??'');
            if($code !== ''){
                $this->paisModelo->eliminarPais($code);
            }
        }
        header("Location: index.php");
        exit();
    }
}