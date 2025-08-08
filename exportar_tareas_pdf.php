<?php
require 'vendor/autoload.php';
use Dompdf\Dompdf;
use Dompdf\Options;

session_start();
require_once 'config/database.php';

if (!isset($_SESSION['usuario_id'])) {
    exit("Acceso denegado.");
}

$usuarioId = $_SESSION['usuario_id'];
$conn = getDatabaseConnection();

$stmt = $conn->prepare("SELECT titulo, descripcion, estado, fecha_inicio, fecha_fin FROM tareas WHERE usuario_id = ?");
$stmt->execute([$usuarioId]);
$tareas = $stmt->fetchAll(PDO::FETCH_ASSOC);

$html = "<h1>Mis Tareas</h1><table border='1' cellpadding='5'>
<tr><th>Título</th><th>Descripción</th><th>Estado</th><th>Fecha Inicio</th><th>Fecha Fin</th></tr>";
foreach ($tareas as $t) {
    $html .= "<tr>
        <td>{$t['titulo']}</td>
        <td>{$t['descripcion']}</td>
        <td>{$t['estado']}</td>
        <td>{$t['fecha_inicio']}</td>
        <td>{$t['fecha_fin']}</td>
    </tr>";
}
$html .= "</table>";

$dompdf = new Dompdf(new Options());
$dompdf->loadHtml($html);
$dompdf->render();
$dompdf->stream("mis_tareas.pdf", ["Attachment" => true]);
