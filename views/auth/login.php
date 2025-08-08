<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Login | Gestor de Proyectos</title>
  <style>
    body {
      background: #1e1e2f;
      font-family: 'Segoe UI', sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .login-container {
      background: #2a2a40;
      padding: 30px 40px;
      border-radius: 10px;
      box-shadow: 0 0 20px rgba(0,0,0,0.4);
      width: 100%;
      max-width: 400px;
      color: #ffffff;
    }

    .login-container h2 {
      text-align: center;
      margin-bottom: 20px;
    }

    .form-group {
      margin-bottom: 15px;
    }

    label {
      display: block;
      margin-bottom: 6px;
      color: #bbb;
    }

    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 10px;
      background: #3a3a50;
      border: none;
      border-radius: 5px;
      color: white;
      font-size: 15px;
    }

    input:focus {
      outline: none;
      background: #444460;
    }

    button {
      width: 100%;
      padding: 12px;
      background-color: #3f51b5;
      border: none;
      color: white;
      font-weight: bold;
      border-radius: 5px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    button:hover {
      background-color: #5c6bc0;
    }

    .error {
      background: #ff5f5f;
      color: white;
      padding: 10px;
      margin-bottom: 15px;
      border-radius: 5px;
      text-align: center;
    }

    .link {
      text-align: center;
      margin-top: 15px;
      color: #aaa;
    }

    .link a {
      color: #5c6bc0;
      text-decoration: none;
    }

    .link a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<div class="login-container">
  <h2>Iniciar Sesión</h2>

  <?php if (isset($_SESSION['error'])): ?>
    <div class="error"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
  <?php endif; ?>

  <form method="POST" action="/gestor/controllers/AuthController.php?action=login">
    <div class="form-group">
      <label>Email</label>
      <input type="email" name="email" required placeholder="correo@ejemplo.com">
    </div>

    <div class="form-group">
      <label>Contraseña</label>
      <input type="password" name="password" required placeholder="••••••••">
    </div>

    <button type="submit">Ingresar</button>
  </form>

  <p class="link">¿No tienes cuenta? <a href="/gestor/views/auth/register.php">Regístrate</a></p>
</div>

</body>
</html>
