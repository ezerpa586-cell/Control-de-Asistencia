<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['usuario'])) {
    header("Location: ../Vista/Login.php");
    exit();
}
require_once __DIR__ . '/../Modelo/CargaFamiliar.php';
require_once __DIR__ . "/../librerias/csrf_helper.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validarTokenCSRF($_POST['csrf_token'] ?? '')) {
        header("Location: ../Vista/Login.php?error=csrf");
        exit();
    }
}

if (isset($_GET["accion"])) {
    $accion = $_GET["accion"];

    // ACCIÓN: REGISTRAR FAMILIAR
    if ($accion == "registrar") {
        $id_personal       = $_POST["id_personal"] ?? '';
        $cedula_familiar   = trim($_POST["cedula_familiar"] ?? '');
        $nombre            = trim($_POST["nombre"] ?? '');
        $apellido          = trim($_POST["apellido"] ?? '');
        $parentesco        = $_POST["parentesco"] ?? '';
        $fecha_nacimiento  = $_POST["fecha_nacimiento"] ?? '';
        $sexo              = $_POST["sexo"] ?? '';
        $condicion_special = $_POST["condicion_especial"] ?? 'Ninguna';

        if (empty($cedula_familiar)) {
            $cedula_familiar = null;
        } elseif (!preg_match('/^\d{6,8}$/', $cedula_familiar)) {
            header("Location: ../Controlador/GestionarCargaControlador.php?id_personal=" . urlencode($id_personal) . "&status=error");
            exit();
        }
        if (empty($nombre) || empty($apellido) || !preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/', $nombre) || !preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/', $apellido)) {
            header("Location: ../Controlador/GestionarCargaControlador.php?id_personal=" . urlencode($id_personal) . "&status=error");
            exit();
        }
        $parentescos_permitidos = ['Hijo/a', 'Cónyuge', 'Madre', 'Padre', 'Otros'];
        if (!in_array($parentesco, $parentescos_permitidos)) {
            header("Location: ../Controlador/GestionarCargaControlador.php?id_personal=" . urlencode($id_personal) . "&status=error");
            exit();
        }
        if (!strtotime($fecha_nacimiento)) {
            header("Location: ../Controlador/GestionarCargaControlador.php?id_personal=" . urlencode($id_personal) . "&status=error");
            exit();
        }
        $sexos_permitidos = ['Masculino', 'Femenino', 'Otro'];
        if (!in_array($sexo, $sexos_permitidos)) {
            header("Location: ../Controlador/GestionarCargaControlador.php?id_personal=" . urlencode($id_personal) . "&status=error");
            exit();
        }

        if (empty($cedula_familiar)) {
            $cedula_familiar = null;
        }

        $res = CargaFamiliarModelo::registrar($id_personal, $cedula_familiar, $nombre, $apellido, $parentesco, $fecha_nacimiento, $sexo, $condicion_special);

        $status = $res ? 'success' : 'error';
        header("Location: ../Controlador/GestionarCargaControlador.php?id_personal=" . urlencode($id_personal) . "&status=" . $status);
        exit();
    }
}

    // NUEVO -> ACCIÓN: ACTUALIZAR / MODIFICAR FAMILIAR
    if ($accion == "actualizar") {
        $id_familiar       = $_POST["id_familiar"] ?? '';
        $id_personal       = $_POST["id_personal"] ?? '';
        $cedula_familiar   = trim($_POST["cedula_familiar"] ?? '');
        $nombre            = trim($_POST["nombre"] ?? '');
        $apellido          = trim($_POST["apellido"] ?? '');
        $parentesco        = $_POST["parentesco"] ?? '';
        $fecha_nacimiento  = $_POST["fecha_nacimiento"] ?? '';
        $sexo              = $_POST["sexo"] ?? '';
        $condicion_special = $_POST["condicion_especial"] ?? 'Ninguna';

        if (empty($cedula_familiar)) {
            $cedula_familiar = null;
        }

        $res = CargaFamiliarModelo::actualizar($id_familiar, $cedula_familiar, $nombre, $apellido, $parentesco, $fecha_nacimiento, $sexo, $condicion_special);

        $status = $res ? 'success' : 'error';
        header("Location: ../Controlador/GestionarCargaControlador.php?id_personal=" . urlencode($id_personal) . "&status=" . $status);
        exit();
    }

    // ACCIÓN: ELIMINAR FAMILIAR
    if ($accion == "eliminar") {
        $id_familiar = $_GET["id"] ?? '';
        $id_personal = $_GET["id_personal"] ?? '';

        $res = CargaFamiliarModelo::eliminar($id_familiar);

        $status = $res ? 'deleted' : 'error';
        header("Location: ../Controlador/GestionarCargaControlador.php?id_personal=" . urlencode($id_personal) . "&status=" . $status);
        exit();
    }