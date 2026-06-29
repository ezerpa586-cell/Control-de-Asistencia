<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../Vista/Login.php");
    exit();
}

require_once "../Modelo/HorarioModelo.php";

$cedula      = $_GET['cedula'] ?? '';
$id_periodo  = $_GET['id_periodo'] ?? '';
$id_grado    = $_GET['id_grado'] ?? '';
$grado_nom   = $_GET['grado_nom'] ?? 'Grado/Sección';
$periodo_nom = $_GET['periodo_nom'] ?? 'Periodo';

$db = HorarioModelo::conectar();

$stmtDocente = $db->prepare("SELECT nombre, apellido FROM personal WHERE cedula LIKE ?");
$stmtDocente->execute(['%' . $cedula]);
$docente = $stmtDocente->fetch(PDO::FETCH_ASSOC);
$docente_nombre = $docente ? strtoupper($docente['nombre'] . " " . $docente['apellido']) : 'DOCENTE';

$horarios = HorarioModelo::listarHorarios();
if (empty($horarios)) {
    $horarios = [
        ['id_horario' => 1, 'hora_entrada' => '07:00:00', 'hora_salida' => '07:45:00'],
        ['id_horario' => 2, 'hora_entrada' => '07:45:00', 'hora_salida' => '08:30:00'],
        ['id_horario' => 3, 'hora_entrada' => '08:30:00', 'hora_salida' => '09:15:00'],
        ['id_horario' => 4, 'hora_entrada' => '09:15:00', 'hora_salida' => '10:00:00'],
        ['id_horario' => 5, 'hora_entrada' => '10:15:00', 'hora_salida' => '11:00:00'],
        ['id_horario' => 6, 'hora_entrada' => '11:00:00', 'hora_salida' => '11:45:00'],
        ['id_horario' => 7, 'hora_entrada' => '11:45:00', 'hora_salida' => '12:30:00']
    ];
}

$dias = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes'];

$agenda = [];
if (!empty($id_grado) && !empty($id_periodo)) {
    $sqlAgenda = "SELECT a.id_horario, a.dia_semana, m.nombre_materia, g.grado_nombre, g.seccion
                  FROM asignaciones_personal a
                  JOIN materias m ON a.id_materia = m.id_materia
                  JOIN grados g ON a.id_grado = g.id_grado
                  WHERE a.id_grado = ? AND a.id_periodo = ?";
    $stmtAgenda = $db->prepare($sqlAgenda);
    $stmtAgenda->execute([$id_grado, $id_periodo]);
    $registros = $stmtAgenda->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($registros as $r) {
        $agenda[$r['id_horario']][$r['dia_semana']] = $r;
    }
}

include_once '../Vista/VerHorarioDetallado.php';
