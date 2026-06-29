<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['usuario'])) {
    header("Location: ../Vista/Login.php");
    exit();
}

require_once "../Modelo/Hora.php";

$reporte = HoraModelo::listarHorasHoy();

include_once "../Vista/Horas.php";
