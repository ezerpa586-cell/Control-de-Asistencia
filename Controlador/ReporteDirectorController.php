<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario_rol'] !== 'Director') {
    header("Location: ../Vista/Login.php");
    exit();
}

require_once "../Modelo/ReporteDirector.php";
require_once __DIR__ . "/../../librerias/dompdf/autoload.inc.php";
    use Dompdf\Dompdf;
    use Dompdf\Options;

$accion = $_GET['accion'] ?? '';

if ($accion == 'pdf') {
    $fecha_inicio = $_GET['fecha_inicio'] ?? '';
    $fecha_fin    = $_GET['fecha_fin'] ?? '';
    
    $data = ReporteDirectorModelo::obtenerHistorialCompleto($fecha_inicio, $fecha_fin);
    $stats = ReporteDirectorModelo::obtenerEstadisticas($fecha_inicio, $fecha_fin);

    $options = new Options();
    $options->set('isRemoteEnabled', true);
    $dompdf = new Dompdf($options);

    ob_start();
    include "../Vista/pdf_justificativos.php";
    $html = ob_get_clean();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'landscape');
    $dompdf->render();
    $dompdf->stream("Reporte_Director.pdf", ["Attachment" => true]);
    exit();
}
