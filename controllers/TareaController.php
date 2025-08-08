<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../models/Tarea.php';
require_once __DIR__ . '/../models/Proyecto.php';
require_once __DIR__ . '/../models/Usuario.php';

$tareaModel = new Tarea();
$proyectoModel = new Proyecto();
$usuarioModel = new Usuario();

$action = $_GET['a'] ?? 'index';

switch ($action) {
    // Vista administrador - listado general
    case 'index':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'admin') {
            header('Location: /Gestor/views/auth/login.php');
            exit;
        }

        $tareas = $tareaModel->obtenerTodasConRelaciones();
        include __DIR__ . '/../views/tareas/listar.php';
        break;

    // Vista crear tarea
    case 'create':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'admin') {
            header('Location: /Gestor/views/auth/login.php');
            exit;
        }

        $proyectos = $proyectoModel->obtenerTodos();
        $usuarios = $usuarioModel->obtenerTodos();
        include __DIR__ . '/../views/tareas/crear.php';
        break;

    // Almacenar tarea
    case 'store':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titulo = trim($_POST['titulo']);
            $descripcion = trim($_POST['descripcion']);
            $proyecto_id = $_POST['proyecto_id'];
            $usuario_id = $_POST['usuario_id'] ?? null;

            if ($titulo === '' || $descripcion === '' || !$proyecto_id) {
                die("Todos los campos obligatorios deben completarse.");
            }

            $tareaModel->crear($titulo, $descripcion, $proyecto_id, $usuario_id);
            header('Location: /Gestor/index.php?c=Tarea&a=index');
            exit;
        }

        http_response_code(405);
        echo "Método no permitido";
        exit;

    // Vista editar
    case 'edit':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'admin') {
            header('Location: /Gestor/views/auth/login.php');
            exit;
        }

        $id = $_GET['id'] ?? null;
        if (!$id) die("ID no válido.");

        $tarea = $tareaModel->obtenerPorId($id);
        $proyectos = $proyectoModel->obtenerTodos();
        $usuarios = $usuarioModel->obtenerTodos();

        include __DIR__ . '/../views/tareas/editar.php';
        break;

    // Guardar edición
    case 'update':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $titulo = trim($_POST['titulo']);
            $descripcion = trim($_POST['descripcion']);
            $proyecto_id = $_POST['proyecto_id'];
            $usuario_id = $_POST['usuario_id'] ?? null;

            if ($titulo === '' || $descripcion === '' || !$proyecto_id) {
                die("Todos los campos obligatorios deben completarse.");
            }

            $tareaModel->actualizar($id, $titulo, $descripcion, $proyecto_id, $usuario_id);
            header('Location: /Gestor/index.php?c=Tarea&a=index');
            exit;
        }

        http_response_code(405);
        echo "Método no permitido";
        exit;

    // Eliminar tarea
    case 'delete':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'admin') {
            header('Location: /Gestor/views/auth/login.php');
            exit;
        }

        $id = $_GET['id'] ?? null;
        if ($id) {
            $tareaModel->eliminar($id);
        }

        header('Location: /Gestor/index.php?c=Tarea&a=index');
        exit;

    // Vista para el usuario con sus tareas
    case 'misTareas':
        if (!isset($_SESSION['usuario_id'])) {
            header('Location: /Gestor/views/auth/login.php');
            exit;
        }

        $usuario_id = $_SESSION['usuario_id'];
        $tareas = $tareaModel->obtenerPorUsuarioConProyecto($usuario_id);

        include __DIR__ . '/../views/tareas/mis_tareas.php';
        break;

    // Cambiar estado de tarea
    case 'cambiarEstado':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $tarea_id = $_POST['id'] ?? null;
            $nuevo_estado = $_POST['estado'] ?? 'incompleta';

            if ($tarea_id && in_array($nuevo_estado, ['completa', 'incompleta'])) {
                $tareaModel->cambiarEstado($tarea_id, $nuevo_estado);
            }

            header('Location: /Gestor/index.php?c=Tarea&a=misTareas');
            exit;
        }

        http_response_code(405);
        echo "Método no permitido";
        exit;

    default:
        http_response_code(400);
        echo "Acción no válida.";
        exit;
}

