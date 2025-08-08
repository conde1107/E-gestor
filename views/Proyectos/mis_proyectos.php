<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Mis Proyectos</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #ecf0f3;
      margin: 0;
      padding: 30px;
    }

    h1 {
      text-align: center;
      color: #2c3e50;
      margin-bottom: 40px;
    }

    .container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 25px;
      max-width: 1100px;
      margin: auto;
    }

    .proyecto-card {
      background: linear-gradient(145deg, #ffffff, #dfe6ec);
      border-radius: 16px;
      box-shadow: 4px 4px 15px rgba(0, 0, 0, 0.1);
      padding: 25px;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .proyecto-card:hover {
      transform: translateY(-5px);
      box-shadow: 6px 6px 20px rgba(0, 0, 0, 0.15);
    }

    .proyecto-card h3 {
      margin: 0;
      color: #1f2d3d;
      font-size: 20px;
    }

    .proyecto-card p {
      margin-top: 12px;
      color: #566573;
      font-size: 15px;
    }

    .export-btn {
      display: block;
      margin: 50px auto 0 auto;
      padding: 14px 30px;
      background-color: #2c3e50;
      color: #fff;
      font-weight: 600;
      border: none;
      border-radius: 10px;
      cursor: pointer;
      font-size: 16px;
      transition: background-color 0.3s ease, transform 0.2s;
    }

    .export-btn:hover {
      background-color: #1a252f;
      transform: scale(1.03);
    }

    .no-proyectos {
      text-align: center;
      color: #999;
      font-size: 16px;
    }
  </style>
</head>
<body>

<h1>📁 Mis Proyectos</h1>

<div class="container">
  <?php if (!empty($proyectos)): ?>
    <?php foreach ($proyectos as $proyecto): ?>
      <div class="proyecto-card">
        <h3><?= htmlspecialchars($proyecto['nombre']) ?></h3>
        <p><?= htmlspecialchars($proyecto['descripcion']) ?></p>
      </div>
    <?php endforeach; ?>
  <?php else: ?>
    <p class="no-proyectos">🚫 No tienes proyectos asignados por ahora.</p>
  <?php endif; ?>
</div>

<form action="/Gestor/index.php?c=Proyecto&a=exportarPDF" method="post">
  <button type="submit" class="export-btn">📄 Descargar PDF</button>
</form>

</body>
</html>
