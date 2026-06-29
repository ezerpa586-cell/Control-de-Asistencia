<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['usuario'])) {
    header("Location: ../Vista/Login.php");
    exit();
}
require_once "../Modelo/Hora.php";
require_once "../Modelo/conexion.php";

if (isset($_GET["accion"]) && $_GET["accion"] == "registrar") {
    $cedula = $_POST["cedula"];
    $hora_actual = date('H:i:s');
    $fecha_hoy = date('Y-m-d');

    $db = HoraModelo::conectar();

    $stmtPer = $db->prepare("SELECT id_personal FROM personal WHERE cedula LIKE ?");
    $stmtPer->execute(['%' . $cedula]);
    $personal = $stmtPer->fetch(PDO::FETCH_ASSOC);

    if (!$personal) {
        header("Location: ../Controlador/HorasViewController.php?status=error");
        exit();
    }

    $id_personal = $personal['id_personal'];

    $check = $db->prepare("SELECT id_hora, hora_entrada FROM horas_trabajadas WHERE id_personal = ? AND fecha = ? AND hora_salida IS NULL");
    $check->execute([$id_personal, $fecha_hoy]);
    $registro = $check->fetch();

    if ($registro) {
        $entrada = new DateTime($registro['hora_entrada']);
        $salida = new DateTime($hora_actual);
        $intervalo = $entrada->diff($salida);
        $horas_totales = $intervalo->h + ($intervalo->i / 60);

        $sql = "UPDATE horas_trabajadas SET hora_salida = ?, total_horas = ? WHERE id_hora = ?";
        $db->prepare($sql)->execute([$hora_actual, round($horas_totales, 2), $registro['id_hora']]);
    } else {
        $sql = "INSERT INTO horas_trabajadas (id_personal, fecha, hora_entrada) VALUES (?, ?, ?)";
        $db->prepare($sql)->execute([$id_personal, $fecha_hoy, $hora_actual]);
    }

    header("Location: ../Controlador/HorasViewController.php?status=success");
    exit();
}
