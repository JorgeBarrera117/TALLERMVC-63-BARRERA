<?php
session_start();

require_once __DIR__ . "/Controlador/paisControlador.php";
require_once __DIR__ . "/Controlador/usuarioControlador.php";

$paisControlador = new PaisControlador();
$usuarioControlador = new UsuarioControlador();

$action = $_GET['action'] ?? 'index';

// Función para verificar si el usuario está logueado
function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: index.php?action=login");
        exit();
    }
}

switch ($action) {
    // Rutas de Usuario (Públicas)
    case 'login':
        $usuarioControlador->mostrarLogin();
        break;
    case 'procesar_login':
        $usuarioControlador->procesarLogin();
        break;
    case 'registro':
        $usuarioControlador->mostrarRegistro();
        break;
    case 'procesar_registro':
        $usuarioControlador->procesarRegistro();
        break;
    case 'logout':
        $usuarioControlador->cerrarSesion();
        break;

    // Rutas de Países (Privadas)
    case 'agregar':
        requireLogin();
        $paisControlador->agregarPais();
        break;
    case 'actualizar':
        requireLogin();
        $paisControlador->actualizarPais();
        break;
    case 'eliminar':
        requireLogin();
        $paisControlador->eliminarPais();
        break;
    case 'index':
    default:
        requireLogin();
        $paisControlador->obtenerPaises();
        break;
}