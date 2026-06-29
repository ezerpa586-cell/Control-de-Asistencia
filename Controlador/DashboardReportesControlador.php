<?php
// Controlador/DashboardReportesControlador.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar autenticación antes de servir el panel
if (!isset($_SESSION['usuario'])) {
    header("Location: ../Vista/Login.php");
    exit();
}

// En el futuro, aquí puedes cargar estadísticas globales:
// $totalAsistenciasHoy = ReporteModelo::contarAsistenciasHoy();

// Invocamos el contenedor visual estructurado
include_once "../Vista/DashboardReportes.php";