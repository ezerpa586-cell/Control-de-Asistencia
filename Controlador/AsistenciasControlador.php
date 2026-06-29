<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['usuario'])) {
    header("Location: ../Vista/Login.php");
    exit();
}
date_default_timezone_set('America/Caracas');
require_once "../Modelo/Asist.php";
require_once "../Modelo/Justificativo.php";

$db = Asist::conectar();
$hoy = date('Y-m-d');

$sql = "SELECT 
            a.id_asistencia,
            p.cedula as cedula_persona,
            a.estado, 
            DATE_FORMAT(a.fecha_registro, '%H:%i %p') as hora_registro,
            DATE_FORMAT(a.hora_salida, '%H:%i %p') as hora_salida,
            CONCAT(p.nombre, ' ', p.apellido) as nombre_completo, 
            r.nombre_rol as tipo
        FROM asistencias a
        INNER JOIN personal p ON a.id_personal = p.id_personal
        INNER JOIN roles_personal r ON p.id_rol = r.id_rol
        WHERE a.fecha = ?
        ORDER BY a.fecha_registro DESC";

$stmt = $db->prepare($sql);
$stmt->execute([$hoy]);
$personalHoy = $stmt->fetchAll(PDO::FETCH_ASSOC);

$justificadoModel = new JustificativoModel();
$justificados = $justificadoModel->obtenerPersonalJustificado($hoy);

$idsJustificados = array_column($justificados, 'id_personal');
foreach ($personalHoy as $k => $p) {
    if (in_array($p['cedula_persona'], array_column($justificados, 'cedula'))) {
        $personalHoy[$k]['estado'] = 'Justificado';
    }
}

foreach ($justificados as $j) {
    $yaEnLista = false;
    foreach ($personalHoy as $p) {
        if ($p['cedula_persona'] === $j['cedula']) {
            $yaEnLista = true;
            break;
        }
    }
    if (!$yaEnLista) {
        $personalHoy[] = [
            'id_asistencia' => null,
            'cedula_persona' => $j['cedula'],
            'estado' => 'Justificado',
            'hora_registro' => '-',
            'hora_salida' => '-',
            'nombre_completo' => $j['nombre'] . ' ' . $j['apellido'],
            'tipo' => $j['tipo']
        ];
    }
}

$status = $_GET['status'] ?? '';

include_once "../Vista/Asistencias.php";
