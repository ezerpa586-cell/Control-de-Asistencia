<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['usuario'])) {
    header("Location: ../Vista/Login.php");
    exit();
}

require_once "../Modelo/Periodo.php";
require_once __DIR__ . "/../librerias/csrf_helper.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validarTokenCSRF($_POST['csrf_token'] ?? '')) {
        header("Location: ../Vista/Login.php?error=csrf");
        exit();
    }
}

$accion = $_GET['accion'] ?? 'listar';

if ($accion === 'crear' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['periodo_nombre'] ?? '';
    $inicio = $_POST['fecha_inicio'] ?? '';
    $fin    = $_POST['fecha_fin'] ?? '';

    if (!empty($nombre) && !empty($inicio) && !empty($fin)) {
        if (!preg_match('/^\d{4}\s*-\s*\d{4}$/', $nombre)) {
            header("Location: ../Controlador/GestionPeriodosControlador.php?status=formato_invalido");
            exit();
        }
        $anios = explode(' - ', $nombre);
        $anoInicio = (int) $anios[0];
        $anoFin    = (int) $anios[1];
        if ($anoFin !== $anoInicio + 1) {
            header("Location: ../Controlador/GestionPeriodosControlador.php?status=formato_invalido");
            exit();
        }
        $anoActual = (int) date('Y');
        if ($anoInicio < $anoActual) {
            header("Location: ../Controlador/GestionPeriodosControlador.php?status=periodo_pasado");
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
        $activo = PeriodoModelo::obtenerActivo();
        $confirmado = $_POST['confirmar'] ?? '0';
        if ($activo && $confirmado !== '1') {
            $_SESSION['pendiente_periodo'] = $_POST;
            header("Location: ../Controlador/GestionPeriodosControlador.php?status=pendiente_activo&periodo=" . urlencode($activo['nombre_periodo']));
            exit();
        }
        if ($activo && $confirmado === '1') {
            PeriodoModelo::deshabilitarTodos();
        }
        if (PeriodoModelo::crearPeriodo($nombre, $inicio, $fin)) {
            unset($_SESSION['pendiente_periodo']);
            header("Location: ../Controlador/GestionPeriodosControlador.php?status=success");
        } else {
            header("Location: ../Controlador/GestionPeriodosControlador.php?status=error");
        }
    } else {
        header("Location: ../Controlador/GestionPeriodosControlador.php?status=incompleto");
    }
    exit();
}

if ($accion === 'editar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id     = $_POST['id_periodo'] ?? '';
    $nombre = $_POST['periodo_nombre'] ?? '';
    $inicio = $_POST['fecha_inicio'] ?? '';
    $fin    = $_POST['fecha_fin'] ?? '';

    if (!empty($id) && !empty($nombre) && !empty($inicio) && !empty($fin)) {
        if (!preg_match('/^\d{4}\s*-\s*\d{4}$/', $nombre)) {
            header("Location: ../Controlador/GestionPeriodosControlador.php?status=formato_invalido");
            exit();
        }
        $anios = explode(' - ', $nombre);
        $anoInicio = (int) $anios[0];
        $anoFin    = (int) $anios[1];
        if ($anoFin !== $anoInicio + 1) {
            header("Location: ../Controlador/GestionPeriodosControlador.php?status=formato_invalido");
            exit();
        }
        $anoActual = (int) date('Y');
        if ($anoInicio < $anoActual) {
            header("Location: ../Controlador/GestionPeriodosControlador.php?status=periodo_pasado");
            exit();
        }
        if ($inicio >= $fin) {
            header("Location: ../Controlador/GestionPeriodosControlador.php?status=fechas_invalidas");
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

$periodos = PeriodoModelo::listarPeriodos();
$status = $_GET['status'] ?? '';
include_once "../Vista/GestionPeriodos.php";
