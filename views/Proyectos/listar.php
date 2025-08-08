<h2 style="text-align:center; color:#2c3e50;">Listado de Proyectos</h2>

<div style="max-width:1000px; margin:auto; background:white; padding:20px; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.1); font-family:sans-serif;">

    <div style="text-align:right; margin-bottom:20px;">
        <a href="/Gestor/index.php?c=Proyecto&a=create" style="background-color:#3498db; color:white; padding:10px 20px; border-radius:6px; text-decoration:none; font-weight:bold;">Crear Proyecto</a>
    </div>

    <table style="width:100%; border-collapse:collapse;">
        <thead>
            <tr style="background-color:#f1f1f1; color:#34495e;">
                <th style="padding:12px; text-align:left;">ID</th>
                <th style="padding:12px; text-align:left;">Nombre</th>
                <th style="padding:12px; text-align:left;">Descripción</th>
                <th style="padding:12px; text-align:left;">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($proyectos as $proyecto): ?>
                <tr style="border-bottom:1px solid #ddd;">
                    <td style="padding:12px;"><?= htmlspecialchars($proyecto['id']) ?></td>
                    <td style="padding:12px;"><?= htmlspecialchars($proyecto['nombre']) ?></td>
                    <td style="padding:12px;"><?= htmlspecialchars($proyecto['descripcion']) ?></td>
                    <td style="padding:12px;">
                        <a href="/Gestor/index.php?c=Proyecto&a=delete&id=<?= $proyecto['id'] ?>"
                           onclick="return confirm('¿Estás seguro de eliminar este proyecto?')"
                           style="background-color:#e74c3c; color:white; padding:6px 12px; border-radius:5px; text-decoration:none; font-weight:bold;">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
