<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['usuario'])) {
    header("Location: ../Vista/Login.php");
    exit();
}
require_once "../Modelo/HorarioModelo.php";
require_once __DIR__ . "/../librerias/csrf_helper.php";

$accion = $_GET['accion'] ?? '';

if ($accion == 'registrar_bloque') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !validarTokenCSRF($_POST['csrf_token'] ?? '')) {
        header("Location: ../Controlador/GestionarBloquesControlador.php?status=csrf");
        exit();
    }
    if (HorarioModelo::registrarBloque($_POST['nombre_horario'], $_POST['hora_entrada'], $_POST['hora_salida'])) {
        header("Location: ../Controlador/GestionarBloquesControlador.php?status=success");
    } else {
        header("Location: ../Controlador/GestionarBloquesControlador.php?status=error");
    }
    exit();
}

if ($accion == 'asignar_jornada') {
    if (!validarTokenCSRF($_POST['csrf_token'] ?? '')) {
        header("Location: ../Controlador/AsignarJornadaControlador.php?status=csrf");
        exit();
    }
    $cedula = $_POST['cedula'];
    $db = HorarioModelo::conectar();
    $stmt = $db->prepare("SELECT id_personal FROM personal WHERE cedula LIKE ?");
    $stmt->execute(['%' . $cedula]);
    $personal = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($personal) {
        $id_personal = $personal['id_personal'];
        foreach ($_POST['horario'] as $dia => $id_h) {
            if (!empty($id_h)) {
                $db->prepare("INSERT INTO asignaciones_personal (id_personal, id_horario, dia_semana) VALUES (?, ?, ?)")
                   ->execute([$id_personal, $id_h, $dia]);
            }
        }
    }
    header("Location: ../Controlador/AsignarJornadaControlador.php?status=success");
    exit();
}
?>
