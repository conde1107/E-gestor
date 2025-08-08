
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

$stmt = $conn->prepare("SELECT nombre, descripcion FROM proyectos WHERE usuario_id = ?");
$stmt->execute([$usuarioId]);
$proyectos = $stmt->fetchAll(PDO::FETCH_ASSOC);

$html = "<h1>Mis Proyectos</h1><table border='1' cellpadding='5'><tr><th>Nombre</th><th>Descripción</th></tr>";
foreach ($proyectos as $p) {
    $html .= "<tr><td>{$p['nombre']}</td><td>{$p['descripcion']}</td></tr>";
}
$html .= "</table>";

$dompdf = new Dompdf(new Options());
$dompdf->loadHtml($html);
$dompdf->render();
$dompdf->stream("mis_proyectos.pdf", ["Attachment" => true]);
