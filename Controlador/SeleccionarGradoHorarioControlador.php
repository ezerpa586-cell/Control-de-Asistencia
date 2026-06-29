<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../Vista/Login.php");
    exit();
}

require_once "../Modelo/HorarioModelo.php";

$cedula = $_GET['cedula'] ?? '';
$id_periodo = $_GET['id_periodo'] ?? '';
$periodo_nom = $_GET['periodo_nom'] ?? '';
$docente_nombre = "";
$grados_asignados = [];

if (!empty($cedula)) {
    $db = HorarioModelo::conectar();
    
    $stmtDocente = $db->prepare("SELECT id_personal, nombre, apellido FROM personal WHERE cedula LIKE ?");
    $stmtDocente->execute(['%' . $cedula]);
    $docente = $stmtDocente->fetch(PDO::FETCH_ASSOC);

    if ($docente) {
        $id_personal = $docente['id_personal'];
        $docente_nombre = $docente['nombre'] . " " . $docente['apellido'];

        $sql = "SELECT DISTINCT g.id_grado, g.grado_nombre, g.seccion 
                FROM asignaciones_personal a 
                JOIN grados g ON a.id_grado = g.id_grado 
                WHERE a.id_personal = ? AND a.id_periodo = ?
                ORDER BY g.grado_nombre ASC, g.seccion ASC";
        
        $stmt = $db->prepare($sql);
        $stmt->execute([$id_personal, $id_periodo]); 
        $grados_asignados = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

include_once '../Vista/SeleccionarGradoHorario.php';
