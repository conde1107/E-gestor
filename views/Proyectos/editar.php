

<h2>Editar Proyecto</h2>

<form method="post" action="index.php?c=Proyecto&a=update">
    <input type="hidden" name="id" value="<?= safe($proyecto['id'] ?? '') ?>">
    <label for="nombre">Nombre:</label><br>
    <input type="text" id="nombre" name="nombre" value="<?= safe($proyecto['nombre'] ?? '') ?>" required><br><br>

    <label for="descripcion">Descripción:</label><br>
    <textarea id="descripcion" name="descripcion" rows="4" cols="40"><?= safe($proyecto['descripcion'] ?? '') ?></textarea><br><br>

    <button type="submit">Actualizar Proyecto</button>
</form>

<br>
<a href="index.php?c=Proyecto&a=index">⬅️ Volver al listado</a>
