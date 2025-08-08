
<?php
require_once __DIR__ . '/../models/Usuario.php';
$usuarioModel = new Usuario();

$action = $_GET['a'] ?? 'index';

switch ($action) {
    case 'index':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'admin') {
            header('Location: /Gestor/views/auth/login.php');
            exit;
        }

        $usuarios = $usuarioModel->obtenerTodos();
        include __DIR__ . '/../views/usuarios/listar.php';
        break;
}
