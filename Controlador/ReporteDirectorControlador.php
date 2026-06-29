<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario_rol'] !== 'Director') {
    header("Location: ../Vista/Login.php");
    exit();
}

require_once "../Modelo/ReporteDirector.php";

$fecha_inicio = $_GET['fecha_inicio'] ?? '';
$fecha_fin    = $_GET['fecha_fin'] ?? '';

$historial = ReporteDirectorModelo::obtenerHistorialCompleto($fecha_inicio, $fecha_fin);
$stats     = ReporteDirectorModelo::obtenerEstadisticas($fecha_inicio, $fecha_fin);

include_once "../Vista/ReporteDirectorVista.php";
