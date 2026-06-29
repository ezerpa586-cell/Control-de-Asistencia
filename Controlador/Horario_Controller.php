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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validarTokenCSRF($_POST['csrf_token'] ?? '')) {
        $cedula = urlencode($_POST['cedula_retorno'] ?? '');
        $id_periodo = urlencode($_POST['id_periodo'] ?? '');
        header("Location: ../Controlador/HorarioControlador.php?cedula=$cedula&id_periodo=$id_periodo&status=csrf");
        exit();
    }
}

$accion = $_GET['accion'] ?? '';

if ($accion == 'guardar_asignacion') {
    $id_personal = $_POST['id_personal'] ?? '';
    $cedula      = $_POST['cedula_retorno'] ?? '';
    $id_materia  = !empty($_POST['id_materia']) ? $_POST['id_materia'] : null;
    $dia         = $_POST['dia'];
    $id_horario  = $_POST['id_horario'];
    $id_grado    = !empty($_POST['id_grado']) ? $_POST['id_grado'] : null;
    $id_periodo  = $_POST['id_periodo'];

    $db = HorarioModelo::conectar();
    $stmt = $db->prepare("SELECT p.id_personal, r.nombre_rol FROM personal p 
                          INNER JOIN roles_personal r ON p.id_rol = r.id_rol 
                          WHERE p.id_personal = ?");
    $stmt->execute([$id_personal]);
    $personal_info = $stmt->fetch(PDO::FETCH_ASSOC);

    $es_docente = ($personal_info && $personal_info['nombre_rol'] === 'Docente');
    $materia_valida = $es_docente ? !empty($id_materia) : true;
    $grado_valido   = $es_docente ? !empty($id_grado) : true;

    if (!empty($id_personal) && $materia_valida && $grado_valido && !empty($id_periodo) && !empty($id_horario)) {
        $resultado = HorarioModelo::guardarAsignacion($id_personal, $id_materia, $dia, $id_horario, $id_grado, $id_periodo);
        
        if ($resultado === 'conflicto') {
            header("Location: ../Controlador/HorarioControlador.php?cedula=$cedula&id_periodo=$id_periodo&status=conflicto");
        } elseif ($resultado) {
            header("Location: ../Controlador/HorarioControlador.php?cedula=$cedula&id_periodo=$id_periodo&status=ok");
        } else {
            header("Location: ../Controlador/HorarioControlador.php?cedula=$cedula&id_periodo=$id_periodo&status=error");
        }
    } else {
        header("Location: ../Controlador/HorarioControlador.php?cedula=$cedula&id_periodo=$id_periodo&status=incompleto");
    }
    exit();
}

if ($accion == 'eliminar_asig') {
    $id         = $_GET['id'] ?? '';
    $cedula      = $_GET['cedula'] ?? ''; // Retorno con cédula
    $id_periodo  = $_GET['id_periodo'] ?? '';

    if (!empty($id)) {
        HorarioModelo::eliminarAsignacion($id);
        header("Location: ../Controlador/HorarioControlador.php?cedula=$cedula&id_periodo=$id_periodo&status=del_ok");
    } else {
        header("Location: ../Controlador/HorarioControlador.php?cedula=$cedula&id_periodo=$id_periodo&status=error");
    }
    exit();
}