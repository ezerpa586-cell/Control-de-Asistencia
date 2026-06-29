<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['usuario'])) {
    header("Location: ../Vista/Login.php");
    exit();
}
require_once "../Modelo/Reporte.php";
require_once __DIR__ . "/../../librerias/dompdf/autoload.inc.php";

use Dompdf\Dompdf;
use Dompdf\Options;

$accion = $_GET['accion'] ?? '';

// La acción 'filtrar' por POST ya no es estrictamente necesaria porque la Vista usa formularios GET directo a sí misma,
// pero la dejamos intacta por si tienes otra sección usándola.
if ($accion == 'filtrar') {
    $fecha_inicio = $_POST['fecha_inicio'] ?? '';
    $fecha_fin = $_POST['fecha_fin'] ?? '';
    header("Location: ../Controlador/ReportesControlador.php?fecha_inicio=$fecha_inicio&fecha_fin=$fecha_fin");
    exit();
}

// Acción para descargar PDF del Rango con TODOS los filtros aplicados
if ($accion == 'descargar_pdf') {
    $fecha_inicio = $_GET['fecha_inicio'] ?? null;
    $fecha_fin    = $_GET['fecha_fin'] ?? null;
    $cargo        = $_GET['cargo'] ?? null;
    $estado       = $_GET['estado'] ?? null;
    $busqueda     = $_GET['busqueda'] ?? null;

    // 1. Obtener datos totalmente filtrados para inyectar en el PDF
    $historial = ReporteModelo::obtenerHistorial($fecha_inicio, $fecha_fin, $cargo, $estado, $busqueda);
    $stats     = ReporteModelo::obtenerEstadisticas($fecha_inicio, $fecha_fin, $cargo, $estado, $busqueda);

    // Configurar Dompdf
    $options = new Options();
    $options->set('isRemoteEnabled', true); 
    $dompdf = new Dompdf($options);

    // Capturar la Vista del PDF
    ob_start();
    include "../Vista/pdf_asistencia.php"; 
    $html = ob_get_clean();

    // Renderizar
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    // Descargar el archivo con un nombre dinámico descriptivo
    $dompdf->stream("Reporte_Asistencia_Filtrado.pdf", ["Attachment" => true]);
    exit();
}