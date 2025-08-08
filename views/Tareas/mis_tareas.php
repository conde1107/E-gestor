<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Tareas</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 20px;
        }
        h1 {
            color: #2c3e50;
            text-align: center;
        }
        .tarea {
            background: #fff;
            border-radius: 10px;
            padding: 15px 20px;
            margin: 15px auto;
            max-width: 700px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .tarea h3 {
            margin: 0 0 5px;
            color: #34495e;
        }
        .tarea p {
            margin: 5px 0;
            color: #555;
        }
        .proyecto {
            font-size: 0.9em;
            color: #888;
            margin-top: 10px;
        }
        .estado {
            font-weight: bold;
            color: #27ae60;
        }
        .incompleta {
            color: #e74c3c;
        }
        form {
            margin-top: 10px;
        }
        button {
            padding: 5px 10px;
            border: none;
            border-radius: 5px;
            background-color: #3498db;
            color: white;
            cursor: pointer;
        }
        button:hover {
            background-color: #2980b9;
        }
        .no-tareas {
            text-align: center;
            color: #777;
            font-style: italic;
        }
    </style>
</head>
<body>

<h1>Mis Tareas</h1>

<?php if (!empty($tareas)): ?>
    <?php foreach ($tareas as $tarea): ?>
        <div class="tarea">
            <h3><?= htmlspecialchars($tarea['titulo']) ?></h3>
            <p><?= nl2br(htmlspecialchars($tarea['descripcion'])) ?></p>
            <p class="proyecto">Proyecto: <strong><?= htmlspecialchars($tarea['nombre_proyecto'] ?? 'No asignado') ?></strong></p>
            <p>Estado: 
                <span class="<?= $tarea['estado'] === 'completa' ? 'estado' : 'incompleta' ?>">
                    <?= ucfirst($tarea['estado']) ?>
                </span>
            </p>
            <p>Fecha inicio: <?= $tarea['fecha_inicio'] ?></p>
            <p>Fecha fin: <?= $tarea['fecha_fin'] ?? '---' ?></p>

            <!-- Botón para cambiar el estado -->
            <form method="POST" action="/Gestor/index.php?c=Tarea&a=cambiarEstado">
                <input type="hidden" name="id" value="<?= $tarea['id'] ?>">
                <input type="hidden" name="estado" value="<?= $tarea['estado'] === 'completa' ? 'incompleta' : 'completa' ?>">
                <button type="submit">
                    Marcar como <?= $tarea['estado'] === 'completa' ? 'Incompleta' : 'Completa' ?>
                </button>
            </form>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p class="no-tareas">No tienes tareas asignadas.</p>
<?php endif; ?>

</body>
</html>
