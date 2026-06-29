<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../Vista/Login.php");
    exit();
}

require_once "../Modelo/Reporte.php";

$fecha_inicio = $_GET['fecha_inicio'] ?? null;
$fecha_fin    = $_GET['fecha_fin'] ?? null;
$cargo        = $_GET['cargo'] ?? null;
$estado       = $_GET['estado'] ?? null;
$busqueda     = $_GET['busqueda'] ?? null;

$historial = ReporteModelo::obtenerHistorial($fecha_inicio, $fecha_fin, $cargo, $estado, $busqueda);
$stats     = ReporteModelo::obtenerEstadisticas($fecha_inicio, $fecha_fin, $cargo, $estado, $busqueda);

include_once "../Vista/Reportes.php";
