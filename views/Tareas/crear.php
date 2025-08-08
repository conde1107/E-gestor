<h2 style="color: #2c3e50;">Crear Nueva Tarea</h2>

<form method="POST" action="/Gestor/index.php?c=Tarea&a=store" style="background-color: #f4f4f4; padding: 20px; border-radius: 10px; width: 100%; max-width: 500px;">
    <label><strong>Título:</strong></label><br>
    <input type="text" name="titulo" required style="width: 100%; padding: 8px;"><br><br>

    <label><strong>Descripción:</strong></label><br>
    <textarea name="descripcion" required style="width: 100%; padding: 8px;" rows="4"></textarea><br><br>

    <label><strong>Proyecto:</strong></label><br>
    <select name="proyecto_id" required style="width: 100%; padding: 8px;">
        <option value="">-- Selecciona un proyecto --</option>
        <?php foreach ($proyectos as $proyecto): ?>
            <option value="<?= $proyecto['id'] ?>"><?= htmlspecialchars($proyecto['nombre']) ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <label><strong>Asignar a usuario:</strong></label><br>
    <select name="usuario_id" style="width: 100%; padding: 8px;">
        <option value="">-- Sin asignar --</option>
        <?php foreach ($usuarios as $usuario): ?>
            <option value="<?= $usuario['id'] ?>"><?= htmlspecialchars($usuario['nombre']) ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <button type="submit" style="background-color: #3498db; color: white; padding: 10px 20px; border: none; border-radius: 5px; font-weight: bold;">Crear Tarea</button>
</form>
