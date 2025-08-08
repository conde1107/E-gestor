
<?php die("✅ Este es el editar.php correcto"); ?>

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Tarea</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            padding: 20px;
        }
        form {
            background: white;
            padding: 20px;
            max-width: 500px;
            margin: auto;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        label {
            font-weight: bold;
            display: block;
            margin-top: 10px;
        }
        input[type="text"], textarea, select {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }
        button {
            margin-top: 20px;
            background-color: #3498db;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #2980b9;
        }
        a {
            display: inline-block;
            margin-top: 10px;
            color: #555;
            text-decoration: none;
        }
    </style>
</head>
<body>

<h2 style="text-align:center;">Editar Tarea</h2>

<form method="POST" action="/Gestor/index.php?c=Tarea&a=update">
    <input type="hidden" name="id" value="<?= $tarea['id'] ?>">

    <label>Título:</label>
    <input type="text" name="titulo" value="<?= htmlspecialchars($tarea['titulo']) ?>" required>

    <label>Descripción:</label>
    <textarea name="descripcion" required><?= htmlspecialchars($tarea['descripcion']) ?></textarea>

    <label>Proyecto:</label>
    <select name="proyecto_id" required>
        <option value="">-- Selecciona un proyecto --</option>
        <?php foreach ($proyectos as $proyecto): ?>
            <option value="<?= $proyecto['id'] ?>" <?= $proyecto['id'] == $tarea['proyecto_id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($proyecto['nombre']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Asignar a usuario:</label>
    <select name="usuario_id">
        <option value="">-- Sin asignar --</option>
        <?php foreach ($usuarios as $usuario): ?>
            <option value="<?= $usuario['id'] ?>" <?= $usuario['id'] == $tarea['usuario_id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($usuario['nombre']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Actualizar Tarea</button>
</form>

</body>
</html>
