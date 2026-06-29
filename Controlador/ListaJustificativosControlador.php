<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../Vista/Login.php");
    exit();
}

require_once "../Modelo/Justificativo.php";

$fecha_inicio  = $_GET['fecha_inicio'] ?? null;
$fecha_fin     = $_GET['fecha_fin'] ?? null;
$tipo_registro = $_GET['tipo_registro'] ?? null;
$busqueda      = $_GET['busqueda'] ?? null;

$modelo = new JustificativoModel();
$lista_justificativos = $modelo->obtenerTodosJustificativos($fecha_inicio, $fecha_fin, $tipo_registro, $busqueda);

$total_mes = 0;
$faltas = 0;
$retrasos = 0;
$mes_actual = date('Y-m');

foreach ($lista_justificativos as $j) {
    if (strpos($j['fecha_registro'], $mes_actual) !== false) {
        $total_mes++;
    }
    if (strtoupper($j['tipo_registro']) == 'RETRASO') {
        $retrasos++;
    } else {
        $faltas++;
    }
}

$es_director = isset($_SESSION['usuario_rol']) && strtolower($_SESSION['usuario_rol']) === 'director';
$notif_count = $modelo->contarNotificacionesPendientes();
$notificaciones = $modelo->obtenerNotificaciones();
$mostrar_notif = $_GET['notif'] ?? '';

include_once "../Vista/lista_justificativos.php";
