<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['usuario'])) {
    header("Location: ../Vista/Login.php");
    exit();
}
// Controlador/AsignarMateriasControlador.php

require_once "../Modelo/Materia.php";

$id_personal = $_GET['id_personal'] ?? '';
$status = $_GET['status'] ?? '';
$docente_nombre = "";
$cedula_trabajador = "";
$materias_docente = [];
$materias_globales = [];

if (!empty($id_personal)) {
    $db = MateriaModelo::conectar();
    
    // Extraído de la Vista: Busca al docente en la tabla unificada de personal
    $stmt = $db->prepare("SELECT p.nombre, p.apellido, p.cedula, r.nombre_rol 
                          FROM personal p 
                          INNER JOIN roles_personal r ON p.id_rol = r.id_rol 
                          WHERE p.id_personal = ?");
    $stmt->execute([$id_personal]);
    $personal = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($personal) {
        $docente_nombre = $personal['nombre'] . " " . $personal['apellido'];
        $cedula_trabajador = $personal['cedula'];
        
        // Extraído de la Vista: Listar las materias ya asignadas a este id_personal
        $materias_docente = MateriaModelo::listarMateriasPorDocente($id_personal);
    }
    
  // ... Código anterior del controlador donde busca materias_docente y materias_globales ...
    
    // Extraído de la Vista: Obtener catálogo unificado de asignaturas
    $materias_globales = MateriaModelo::obtenerCatalogoMaterias();
}

// === LA UNIFICACIÓN REAL EN MVC ===
// Al hacer este include, la Vista heredará automáticamente $materias_docente, $docente_nombre, etc.
include_once "../Vista/AsignarMaterias.php";