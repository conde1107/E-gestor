<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../models/Proyecto.php';
require_once __DIR__ . '/../models/Usuario.php';

if (session_status() === PHP_SESSION_NONE) session_start();

$action = $_GET['a'] ?? 'index';

$proyectoModel = new Proyecto();
$usuarioModel = new Usuario();

switch ($action) {

    case 'index':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'admin') {
            header('Location: /Gestor/views/auth/login.php');
            exit;
        }

        $proyectos = $proyectoModel->obtenerTodos();
        $usuarios = $usuarioModel->obtenerTodos();
        include __DIR__ . '/../views/proyectos/listar.php';
        break;

    case 'create':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'admin') {
            header('Location: /Gestor/views/auth/login.php');
            exit;
        }

        $usuarios = $usuarioModel->obtenerTodos();
        include __DIR__ . '/../views/proyectos/crear.php';
        break;

    case 'store':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'admin') {
            header('Location: /Gestor/views/auth/login.php');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = trim($_POST['nombre'] ?? '');
            $descripcion = trim($_POST['descripcion'] ?? '');
            $usuarioIds = $_POST['usuarios'] ?? [];

            if ($nombre === '' || $descripcion === '') {
                die("Nombre y descripción son obligatorios.");
            }

            $nuevoId = $proyectoModel->crear($nombre, $descripcion);

            foreach ($usuarioIds as $uid) {
                if (is_numeric($uid)) {
                    $proyectoModel->asignarUsuario($nuevoId, $uid);
                }
            }

            header('Location: /Gestor/index.php?c=Proyecto&a=index');
            exit;
        } else {
            http_response_code(405);
            echo "Método no permitido";
            exit;
        }
        break;

    case 'edit':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'admin') {
            header('Location: /Gestor/views/auth/login.php');
            exit;
        }

        $id = $_GET['id'] ?? null;

        if (!$id || !is_numeric($id)) {
            die("ID inválido.");
        }

        $proyecto = $proyectoModel->obtenerPorId($id);
        $usuariosAsignados = $proyectoModel->obtenerUsuariosAsignados($id);
        $usuarios = $usuarioModel->obtenerTodos();

     include __DIR__ . '/../views/Proyectos/editar.php';  // ✅ CORRECTO


        break;

    case 'update':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'admin') {
            header('Location: /Gestor/views/auth/login.php');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? null;
            $nombre = trim($_POST['nombre'] ?? '');
            $descripcion = trim($_POST['descripcion'] ?? '');
            $usuarioIds = $_POST['usuarios'] ?? [];

            if (!$id || $nombre === '' || $descripcion === '') {
                die("Todos los campos son obligatorios.");
            }

            $proyectoModel->actualizar($id, $nombre, $descripcion);
            $proyectoModel->eliminarAsignaciones($id);

            foreach ($usuarioIds as $uid) {
                if (is_numeric($uid)) {
                    $proyectoModel->asignarUsuario($id, $uid);
                }
            }

            header('Location: /Gestor/index.php?c=Proyecto&a=index');
            exit;
        } else {
            http_response_code(405);
            echo "Método no permitido";
            exit;
        }
        break;

    case 'delete':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'admin') {
            header('Location: /Gestor/views/auth/login.php');
            exit;
        }

        $id = $_GET['id'] ?? null;

        if ($id && is_numeric($id)) {
            $proyectoModel->eliminar($id);
        }

        header('Location: /Gestor/index.php?c=Proyecto&a=index');
        exit;
        break;

    case 'misProyectos':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'usuario') {
            header('Location: /Gestor/views/auth/login.php');
            exit;
        }

        $usuario_id = $_SESSION['usuario_id'];
        $proyectos = $proyectoModel->obtenerPorUsuario($usuario_id);
        include __DIR__ . '/../views/proyectos/mis_proyectos.php';
        break;

    default:
        http_response_code(400);
        echo "Acción inválida.";
        break;
}
