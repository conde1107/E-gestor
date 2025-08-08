<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registro</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(to right, #667eea, #764ba2);
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
    }

    .register-form {
      background-color: #ffffff;
      padding: 2.5rem;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
      width: 100%;
      max-width: 400px;
    }

    .register-form h2 {
      text-align: center;
      margin-bottom: 1.5rem;
      color: #333;
    }

    .register-form label {
      display: block;
      margin-bottom: 0.4rem;
      color: #444;
      font-weight: 500;
    }

    .register-form input,
    .register-form select {
      width: 100%;
      padding: 0.7rem;
      margin-bottom: 1.2rem;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 1rem;
    }

    .register-form button {
      width: 100%;
      padding: 0.8rem;
      background-color: #667eea;
      border: none;
      border-radius: 8px;
      color: white;
      font-size: 1rem;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .register-form button:hover {
      background-color: #5a67d8;
    }

    .register-form p {
      text-align: center;
      margin-top: 1rem;
      font-size: 0.9rem;
    }

    .register-form p a {
      color: #667eea;
      text-decoration: none;
    }

    .register-form p a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

  <form class="register-form" method="POST" action="../../controllers/AuthController.php?action=register">
    <h2>Registro</h2>

    <label for="nombre">Nombre:</label>
    <input type="text" id="nombre" name="nombre" required>

    <label for="email">Email:</label>
    <input type="email" id="email" name="email" required>

    <label for="password">Contraseña:</label>
    <input type="password" id="password" name="password" required>

    <label for="confirmar_password">Confirmar contraseña:</label>
    <input type="password" id="confirmar_password" name="confirmar_password" required>

    <label for="rol">Rol:</label>
    <select id="rol" name="rol">
      <option value="usuario">Usuario</option>
      <option value="admin">Administrador</option>
    </select>

    <button type="submit">Registrarse</button>

    <p>¿Ya tienes una cuenta? <a href="login.php">Inicia sesión</a></p>
  </form>

</body>
</html>
