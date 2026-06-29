<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../Vista/Login.php");
    exit();
}

require_once "../Modelo/HorarioModelo.php";

$cedula    = $_GET['cedula'] ?? '';
$id_periodo = $_GET['id_periodo'] ?? '';
$nombre_p  = $_GET['nombre_p'] ?? 'Periodo Académico';
$docente_info = null;
$bloques   = [];
$mapa      = [];

if (!empty($cedula)) {
    $db = HorarioModelo::conectar();
    $stmt = $db->prepare("SELECT p.id_personal, p.nombre, p.apellido FROM personal p WHERE p.cedula LIKE ? AND p.id_rol = 1");
    $stmt->execute(['%' . $cedula]);
    $docente_info = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($docente_info && !empty($id_periodo)) {
        $id_personal = $docente_info['id_personal'];
        $bloques = HorarioModelo::listarHorarios();

        $stmtAsig = $db->prepare("SELECT a.*, m.nombre_materia, g.grado_nombre, g.seccion 
                                  FROM asignaciones_personal a
                                  JOIN materias m ON a.id_materia = m.id_materia
                                  JOIN grados g ON a.id_grado = g.id_grado
                                  WHERE a.id_personal = ? AND a.id_periodo = ?");
        $stmtAsig->execute([$id_personal, $id_periodo]);
        $asignaciones = $stmtAsig->fetchAll(PDO::FETCH_ASSOC);

        foreach ($asignaciones as $asig) {
            $mapa[$asig['id_horario']][$asig['dia_semana']] = $asig;
        }
    }
}

include_once "../Vista/VerHorarioPeriodo.php";
