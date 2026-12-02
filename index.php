<?php 
session_start();
// Aquí conecto este archivo con la base de datos y las partes que manejan usuarios.
require_once __DIR__ . '/config/conexion.php';
require_once __DIR__ . '/models/mdlogin.php';
require_once __DIR__ . '/controllers/ctrlogin.php';
$modelo = new MdLogin();
$controlador = new CtrLogin($modelo);
// Aquí uso la vista pedida para decidir qué página debo mostrar.
$vista = isset($_GET['vista']) ? trim((string) $_GET['vista']) : 'inicio';
$controlador->procesarAcciones($vista);
$flash = CtrLogin::consumirFlash();
switch ($vista) {
    case 'login':
        include __DIR__ . '/views/login.php';
        break;
    case 'registro':
        include __DIR__ . '/views/registro.php';
        break;
    case 'cliente':
        include __DIR__ . '/views/cliente.php';
        break;
    case 'publicar':
        include __DIR__ . '/views/publicar.php';
        break;
    case 'admin':
        include __DIR__ . '/views/administrador.php';
        break;
    default:
        include __DIR__ . '/views/inicio.php';
        break;
}
