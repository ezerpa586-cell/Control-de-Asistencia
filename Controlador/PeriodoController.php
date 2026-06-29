<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['usuario'])) {
    header("Location: ../Vista/Login.php");
    exit();
}

require_once "../Modelo/Periodo.php";

$accion = $_GET["accion"] ?? "";

if ($accion == "crear") {
    $nombre = trim($_POST["nombre_periodo"]);
    $inicio = $_POST["fecha_inicio"];
    $fin = $_POST["fecha_fin"];

    if (!empty($nombre) && !empty($inicio) && !empty($fin)) {
        if (!preg_match('/^\d{4}\s*-\s*\d{4}$/', $nombre)) {
            header("Location: ../Controlador/GestionPeriodosControlador.php?status=formato_invalido");
            exit();
        }
        if ($inicio >= $fin) {
            header("Location: ../Controlador/GestionPeriodosControlador.php?status=fechas_invalidas");
            exit();
        }
        if (PeriodoModelo::verificarDuplicado($nombre)) {
            header("Location: ../Controlador/GestionPeriodosControlador.php?status=duplicado");
            exit();
        }
        $anoInicioPeriodo = (int) substr($nombre, 0, 4);
        $anoActual = (int) date('Y');
        if ($anoInicioPeriodo < $anoActual) {
            header("Location: ../Controlador/GestionPeriodosControlador.php?status=periodo_pasado");
            exit();
        }

        if (PeriodoModelo::crearPeriodo($nombre, $inicio, $fin)) {
            header("Location: ../Controlador/GestionPeriodosControlador.php?status=success");
        } else {
            header("Location: ../Controlador/GestionPeriodosControlador.php?status=error");
        }
    } else {
        header("Location: ../Controlador/GestionPeriodosControlador.php?status=incompleto");
    }
    exit();
}

// ==========================================
// TAREA 5: Acción para Editar el Periodo
// ==========================================
else if ($accion == "editar") {
    $id = $_POST["id_periodo"] ?? "";
    $nombre = trim($_POST["nombre_periodo"]);
    $inicio = $_POST["fecha_inicio"];
    $fin = $_POST["fecha_fin"];

    if (!empty($id) && !empty($nombre) && !empty($inicio) && !empty($fin)) {
        // Validaciones idénticas para asegurar la integridad de los datos modificados
        if (!preg_match('/^\d{4}\s*-\s*\d{4}$/', $nombre)) {
            header("Location: ../Controlador/GestionPeriodosControlador.php?status=formato_invalido");
            exit();
        }
        if ($inicio >= $fin) {
            header("Location: ../Controlador/GestionPeriodosControlador.php?status=fechas_invalidas");
            exit();
        }
        $anoInicioPeriodo = (int) substr($nombre, 0, 4);
        $anoActual = (int) date('Y');
        if ($anoInicioPeriodo < $anoActual) {
            header("Location: ../Controlador/GestionPeriodosControlador.php?status=periodo_pasado");
            exit();
        }

        if (PeriodoModelo::modificarPeriodo($id, $nombre, $inicio, $fin)) {
            header("Location: ../Controlador/GestionPeriodosControlador.php?status=updated");
        } else {
            header("Location: ../Controlador/GestionPeriodosControlador.php?status=error");
        }
    } else {
        header("Location: ../Controlador/GestionPeriodosControlador.php?status=incompleto");
    }
    exit();
}

else if ($accion == "eliminar") {
    $id = $_GET["id"] ?? "";
    if (!empty($id)) {
        if (PeriodoModelo::eliminarPeriodo($id)) {
            header("Location: ../Controlador/GestionPeriodosControlador.php?status=deleted");
        } else {
            header("Location: ../Controlador/GestionPeriodosControlador.php?status=error");
        }
    }
    exit();
}
?>