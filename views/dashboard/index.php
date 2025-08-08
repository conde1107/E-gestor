<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    // Redirección absoluta al login
    header('Location: /Gestor/views/auth/login.php');
    exit;
}

$nombreUsuario = $_SESSION['nombre'] ?? 'Usuario';
$rol = $_SESSION['rol'] ?? 'usuario';
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Dashboard | Gestor de Proyectos</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f5f7fa;
      margin: 0;
      padding: 30px;
      text-align: center;
    }
    h1 {
      color: #34495e;
    }
    nav {
      margin-top: 40px;
    }
    nav a {
      text-decoration: none;
      background: #3f51b5;
      color: white;
      padding: 12px 24px;
      border-radius: 6px;
      margin: 0 10px;
      font-weight: bold;
      transition: background-color 0.3s ease;
    }
    nav a:hover {
      background: #5c6bc0;
    }
    .logout {
      margin-top: 50px;
      display: block;
      color: #888;
      font-size: 14px;
      cursor: pointer;
    }
  </style>
</head>
<body>

  <h1>Bienvenido, <?php echo htmlspecialchars($nombreUsuario); ?>!</h1>

  <nav>
    <?php if ($rol === 'admin'): ?>
     <a href="/Gestor/index.php?c=Proyecto&a=index">Gestionar Proyectos</a>
      <a href="/Gestor/index.php?c=Usuario&a=index">Gestionar Usuarios</a>
      <a href="/Gestor/index.php?c=Tarea&a=index">Gestionar Tareas</a>
    <?php else: ?>
      <a href="/Gestor/index.php?c=Proyecto&a=misProyectos">Mis Proyectos</a>
      <a href="/Gestor/index.php?c=Tarea&a=misTareas">Mis Tareas</a>
    <?php endif; ?>
  </nav>

  <a class="logout" href="/Gestor/index.php?c=Auth&a=logout">Cerrar sesión</a>

</body>
</html>
