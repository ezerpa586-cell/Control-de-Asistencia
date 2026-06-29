<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['usuario'])) {
    header("Location: ../Vista/Login.php");
    exit();
}
require_once "../Modelo/PersonalModelo.php"; 
require_once __DIR__ . "/../../librerias/dompdf/autoload.inc.php";
require_once __DIR__ . "/../librerias/csrf_helper.php";

use Dompdf\Dompdf;
use Dompdf\Options;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validarTokenCSRF($_POST['csrf_token'] ?? '')) {
        header("Location: ../Vista/Login.php?error=csrf");
        exit();
    }
}

$accion = $_GET['accion'] ?? '';

// --- ACCIÓN: EXPORTAR PDF ---
if ($accion == "exportar_nomina_pdf") {
    $nomina_completa = PersonalModelo::obtenerNominaCompleta();
    $options = new Options();
    $options->set('isRemoteEnabled', true);
    $dompdf = new Dompdf($options);

    ob_start();
    include "../Vista/pdf_personal.php"; 
    $html = ob_get_clean();

    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    $dompdf->stream("Nomina_Personal.pdf", array("Attachment" => false));
    exit();
}

// --- ACCIÓN: REGISTRAR PERSONAL UNIFICADO ---
if ($accion == 'registrar') {
    $tipo_cedula     = $_POST['tipo_cedula'] ?? 'V';
    $cedula          = $tipo_cedula . ($_POST['cedula'] ?? '');
    $nombre          = $_POST['nombre'] ?? '';
    $apellido        = $_POST['apellido'] ?? '';
    $sexo            = $_POST['sexo'] ?? '';
    $nivel_academico = $_POST['nivel_academico'] ?? 'N/A';
    $anios_servicio  = $_POST['anios_servicio'] ?? null;
    $telefono        = $_POST['telefono'] ?? '';
    $correo          = $_POST['correo'] ?? '';
    $id_rol          = $_POST['id_rol'] ?? ''; 

    if (!empty($cedula) && !preg_match('/^[VE]\d{6,8}$/', $cedula)) {
        header("Location: ../Vista/RegistroPersonal.php?status=cedula_invalida");
        exit();
    }

    if (!empty($cedula) && !empty($nombre) && !empty($apellido) && !empty($id_rol)) {
        $registro = PersonalModelo::registrar($cedula, $nombre, $apellido, $sexo, $nivel_academico, $anios_servicio, $telefono, $correo, $id_rol);
        
        if ($registro) {
            header("Location: ../Controlador/ListaPersonalControlador.php?status=success");
        } else {
            header("Location: ../Controlador/ListaPersonalControlador.php?status=error");
        }
    } else {
        header("Location: ../Controlador/ListaPersonalControlador.php?status=incomplete");
    }
    exit();
}

// --- ACCIÓN: MODIFICAR / ACTUALIZAR (Desde el Modal integrado) ---
if ($accion == 'actualizar') {
    $id_personal     = $_POST['id_personal'] ?? '';
    $tipo_cedula     = $_POST['tipo_cedula'] ?? 'V';
    $cedula          = $tipo_cedula . ($_POST['cedula'] ?? '');
    $nombre          = $_POST['nombre'] ?? '';
    $apellido        = $_POST['apellido'] ?? '';
    $sexo            = $_POST['sexo'] ?? '';
    $nivel_academico = $_POST['nivel_academico'] ?? 'Bachiller';
    $anios_servicio  = !empty($_POST['anios_servicio']) ? $_POST['anios_servicio'] : null;
    $telefono        = $_POST['telefono'] ?? '';
    $correo          = $_POST['correo'] ?? '';
    $id_rol          = $_POST['id_rol'] ?? '';
    $estado          = $_POST['estado'] ?? '1';

    if (!empty($cedula) && !preg_match('/^[VE]\d{6,8}$/', $cedula)) {
        header("Location: ../Vista/RegistroPersonal.php?status=cedula_invalida");
        exit();
    }

    if (!empty($id_personal) && !empty($cedula) && !empty($nombre) && !empty($apellido) && !empty($id_rol)) {
        $actualizado = PersonalModelo::actualizar($id_personal, $cedula, $nombre, $apellido, $sexo, $nivel_academico, $anios_servicio, $telefono, $correo, $id_rol, $estado);
        
        if ($actualizado) {
            header("Location: ../Controlador/ListaPersonalControlador.php?status=success");
        } else {
            header("Location: ../Controlador/ListaPersonalControlador.php?status=error");
        }
    } else {
        header("Location: ../Controlador/ListaPersonalControlador.php?status=error");
    }
    exit();
}

// --- ACCIÓN: CAMBIAR ESTADO / DESHABILITAR ---
if ($accion == 'cambiar_estado') {
    $id_personal = $_GET['id'] ?? '';
    $nuevo_estado = $_GET['estado'] ?? '1'; 

    if (!empty($id_personal)) {
        $resultado = PersonalModelo::actualizarEstado($id_personal, $nuevo_estado);

        if($resultado) {
            header("Location: ../Controlador/ListaPersonalControlador.php?status=status_changed");
        } else {
            header("Location: ../Controlador/ListaPersonalControlador.php?status=error");
        }
    } else {
        header("Location: ../Controlador/ListaPersonalControlador.php?status=error");
    }
    exit();
}

// --- ACCIÓN: ELIMINAR ---
if ($accion == 'eliminar') {
    $id_personal = $_GET['id'] ?? '';
    if (!empty($id_personal)) {
        PersonalModelo::eliminar($id_personal);
        header("Location: ../Controlador/ListaPersonalControlador.php?status=del_success");
    } else {
        header("Location: ../Controlador/ListaPersonalControlador.php?status=error");
    }
    exit();
}