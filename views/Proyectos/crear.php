<h2 style="text-align:center; color:#2c3e50;">Crear Nuevo Proyecto</h2>

<div style="max-width:600px; margin:auto; background:#fff; padding:30px; border-radius:12px; box-shadow:0 0 15px rgba(0,0,0,0.1); font-family:sans-serif;">
    <form method="POST" action="/Gestor/index.php?c=Proyecto&a=store">
        <label style="font-weight:bold; color:#34495e;">Nombre del Proyecto:</label><br>
        <input type="text" name="nombre" required style="width:100%; padding:10px; margin-top:5px; margin-bottom:20px; border:1px solid #ccc; border-radius:6px;"><br>

        <label style="font-weight:bold; color:#34495e;">Descripción:</label><br>
        <textarea name="descripcion" required style="width:100%; padding:10px; margin-top:5px; margin-bottom:20px; border:1px solid #ccc; border-radius:6px; min-height:100px;"></textarea><br>

        <label style="font-weight:bold; color:#34495e;">Asignar a Usuarios:</label><br>
        <select name="usuarios[]" multiple size="5" required style="width:100%; padding:10px; margin-top:5px; margin-bottom:20px; border:1px solid #ccc; border-radius:6px;">
            <?php foreach ($usuarios as $usuario): ?>
                <option value="<?= $usuario['id'] ?>">
                    <?= htmlspecialchars($usuario['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <small style="color:gray;">(Mantén Ctrl/Cmd para seleccionar varios usuarios)</small><br><br>

        <button type="submit" style="background-color:#27ae60; color:white; padding:12px 20px; border:none; border-radius:6px; font-weight:bold; cursor:pointer; width:100%;">
             Crear Proyecto
        </button>
    </form>
</div>
