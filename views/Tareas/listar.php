<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Listado de Tareas</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #eef1f5;
      margin: 0;
      padding: 20px;
    }

    h2 {
      color: #2c3e50;
    }

    .crear-btn {
      display: inline-block;
      margin-bottom: 20px;
      padding: 10px 20px;
      background-color: #2ecc71;
      color: white;
      text-decoration: none;
      border-radius: 5px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    th, td {
      padding: 12px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }

    th {
      background-color: #3498db;
      color: white;
    }

    tr:hover {
      background-color: #f5f5f5;
    }

    .acciones a {
      margin-right: 10px;
      color: #2980b9;
      text-decoration: none;
    }

    .acciones a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

  <h2>Listado de Tareas</h2>

  <a href="/Gestor/index.php?c=Tarea&a=create" class="crear-btn"> Crear Tarea</a>

  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Título</th>
        <th>Descripción</th>
        <th>Proyecto</th>
        <th>Asignado a</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!empty($tareas)): ?>
        <?php foreach ($tareas as $tarea): ?>
          <tr>
            <td><?= $tarea['id'] ?></td>
            <td><?= htmlspecialchars($tarea['titulo']) ?></td>
            <td><?= htmlspecialchars($tarea['descripcion']) ?></td>
            <td><?= htmlspecialchars($tarea['nombre_proyecto'] ?? 'Sin proyecto') ?></td>
            <td><?= htmlspecialchars($tarea['nombre_usuario'] ?? 'No asignado') ?></td>
            <td class="acciones">
              <a href="/Gestor/index.php?c=Tarea&a=edit&id=<?= $tarea['id'] ?>"> Editar</a>
              <a href="/Gestor/index.php?c=Tarea&a=delete&id=<?= $tarea['id'] ?>" onclick="return confirm('¿Eliminar esta tarea?')"> Eliminar</a>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr>
          <td colspan="6" style="text-align:center; color: #888;">No hay tareas registradas.</td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>

</body>
</html>
