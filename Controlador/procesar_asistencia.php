<?php
require_once __DIR__ . '/AsistController.php';

date_default_timezone_set('America/Caracas');

if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST['cedula'])) {
    $controlador = new AsistController();
    $controlador->registrar();
} else {
    header("Location: ../Vista/asistencia_vista.php");
    exit();
}
