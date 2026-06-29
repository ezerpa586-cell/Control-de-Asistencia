<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['usuario'])) {
    header("Location: ../Vista/Login.php");
    exit();
}
// Controlador/GestionarCargaControlador.php

require_once '../Modelo/CargaFamiliar.php';
require_once '../Modelo/PersonalModelo.php'; 

$id_personal = $_GET['id_personal'] ?? '';
$trabajador_nombre = "";
$cedula_trabajador = "";
$familiares = [];

if (!empty($id_personal)) {
    $db = CargaFamiliarModelo::conectar();
    
    // Extraído de la Vista: Obtención unificada en Tercera Forma Normal (3FN)
    $stmt = $db->prepare("SELECT p.nombre, p.apellido, p.cedula, r.nombre_rol AS tipo_personal
                          FROM personal p
                          INNER JOIN roles_personal r ON p.id_rol = r.id_rol
                          WHERE p.id_personal = ?");
    $stmt->execute([$id_personal]);
    $personal = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($personal) {
        // Formateo estético de nombres de trabajadores
        $arrN = explode(' ', trim($personal['nombre']));
        $arrA = explode(' ', trim($personal['apellido']));
        
        $trabajador_nombre = $arrN[0] . " " . $arrA[0] . " (" . $personal['tipo_personal'] . ")";
        $cedula_trabajador = $personal['cedula'];
        
        // Listamos la carga familiar del modelo correspondiente
        $familiares = CargaFamiliarModelo::listarPorPersonal($id_personal);
    }
}

$status = $_GET['status'] ?? '';

include_once "../Vista/GestionarCarga.php";