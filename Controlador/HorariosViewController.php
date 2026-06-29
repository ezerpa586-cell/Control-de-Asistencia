<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['usuario'])) {
    header("Location: ../Vista/Login.php");
    exit();
}

require_once "../Modelo/HorarioModelo.php";
require_once __DIR__ . "/../librerias/csrf_helper.php";

$horarios = HorarioModelo::listarHorarios();

include_once "../Vista/Horarios.php";
