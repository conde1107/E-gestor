<?php
// Siempre inicia sesión si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../models/Usuario.php';

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'register':
        $nombre     = trim($_POST['nombre'] ?? '');
        $email      = trim($_POST['email'] ?? '');
        $password   = $_POST['password'] ?? '';
        $confirmar  = $_POST['confirmar_password'] ?? '';
        $rol        = $_POST['rol'] ?? 'usuario';

        // Validación
        if (empty($nombre) || empty($email) || empty($password) || empty($confirmar)) {
            die("Todos los campos son obligatorios.");
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            die("Email no válido.");
        }

        if ($password !== $confirmar) {
            die("Las contraseñas no coinciden.");
        }

        $usuarioModel = new Usuario();

        if ($usuarioModel->existeEmail($email)) {
            die("Ya existe un usuario con ese correo.");
        }

        // Crear usuario
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $usuarioModel->crear($nombre, $email, $hash, $rol);

        // Redirigir al login
        header('Location: /Gestor/views/auth/login.php?registro=exitoso');
        exit;

    case 'login':
        // Limpia sesión anterior si existe
        session_unset();
        session_destroy();
        session_start(); // iniciar sesión limpia

        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $_SESSION['error'] = "Completa todos los campos.";
            header('Location: /Gestor/views/auth/login.php');
            exit;
        }

        $usuarioModel = new Usuario();
        $usuario = $usuarioModel->buscarPorEmail($email);

        if (!$usuario || !password_verify($password, $usuario['password'])) {
            $_SESSION['error'] = "Usuario o contraseña incorrectos.";
            header('Location: /Gestor/views/auth/login.php');
            exit;
        }

        // Guardar datos en sesión
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['nombre']     = $usuario['nombre'];
        $_SESSION['rol']        = $usuario['rol'];

        // Redirigir al dashboard
        header('Location: /Gestor/views/dashboard/index.php');
        exit;

    case 'logout':
        session_unset();
        session_destroy();
        header('Location: /Gestor/views/auth/login.php');
        exit;

    default:
        http_response_code(400);
        echo "Acción no válida.";
        exit;
}
