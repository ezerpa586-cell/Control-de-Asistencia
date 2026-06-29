<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['usuario'])) {
    header("Location: ../Vista/Login.php");
    exit();
}
// Controlador/AsistenciaControlador.php

// Si se recibe una acción de procesar el formulario post, aquí puedes llamar a tu modelo Asist.php
if (isset($_GET['accion']) && $_GET['accion'] == 'procesar') {
    // Aquí iría el llamado a tu modelo de asistencias para guardar, ejemplo:
    // $modelo = new Asist();
    // $resultado = $modelo->guardarAsistencia($_POST['cedula'], ...);
    // (Esto ya lo maneja tu archivo de procesamiento actual, así que no nos complicamos).
}

// Renderiza la vista de asistencia de forma limpia bajo MVC
include_once "../Vista/asistencia_vista.php";