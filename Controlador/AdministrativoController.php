<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['usuario'])) {
    header("Location: ../Vista/Login.php");
    exit();
}
require_once "../Modelo/Administrativo.php";
$accion = $_GET["accion"] ?? '';

// REGISTRAR
if ($accion == "registrar") {
    $cedula          = trim($_POST["cedula"]);
    $nombre          = trim($_POST["nombre"]);
    $apellido        = trim($_POST["apellido"]);
    $sexo            = $_POST["sexo"];
    $nivel_academico = $_POST["nivel_academico"] ?? 'No especificado';
    $anios           = $_POST["anios_servicio"];
    $tel             = trim($_POST["telefono"]);
    $correo          = trim($_POST["correo"]);

    if (!empty($cedula) && !preg_match('/^\d{6,8}$/', $cedula)) {
        header("Location: ../Vista/RegistroPersonal.php?status=cedula_invalida");
        exit();
    }

    if (!empty($cedula) && !empty($nombre)) {
        if (AdministrativoModelo::registrar($cedula, $nombre, $apellido, $sexo, $nivel_academico, $anios, $tel, $correo)) {
            header("Location: ../Controlador/ListaPersonalControlador.php?status=success");
        } else {
            header("Location: ../Controlador/ListaPersonalControlador.php?status=error");
        }
    }
    exit();
}

// EDITAR / MODIFICAR
if ($accion == "editar" || $accion == "modificar") {
    $id              = $_POST["id_admin"]; 
    $cedula          = trim($_POST["cedula"]);
    $nombre          = trim($_POST["nombre"]);
    $apellido        = trim($_POST["apellido"]);
    $sexo            = $_POST["sexo"];
    $nivel_academico = $_POST["nivel_academico"] ?? 'No especificado';
    $anios           = $_POST["anios_servicio"]; 
    $tel             = trim($_POST["telefono"]);
    $correo          = trim($_POST["correo"]);

    if (!empty($cedula) && !preg_match('/^\d{6,8}$/', $cedula)) {
        header("Location: ../Vista/RegistroPersonal.php?status=cedula_invalida");
        exit();
    }

    if (AdministrativoModelo::actualizar($id, $cedula, $nombre, $apellido, $sexo, $nivel_academico, $anios, $tel, $correo)) {
        header("Location: ../Controlador/ListaPersonalControlador.php?status=updated");
    } else {
        header("Location: ../Controlador/ListaPersonalControlador.php?status=error");
    }
    exit();
}

// CAMBIAR ESTADO (Habilitar / Deshabilitar dinámicamente)
if ($accion == "cambiar_estado") {
    $id = $_GET["id"];
    $estado = isset($_GET["estado"]) ? intval($_GET["estado"]) : 0;
    
    if (AdministrativoModelo::cambiarEstado($id, $estado)) {
        $status = ($estado == 1) ? "enabled" : "disabled";
        header("Location: ../Controlador/ListaPersonalControlador.php?status=" . $status);
    } else {
        header("Location: ../Controlador/ListaPersonalControlador.php?status=error");
    }
    exit();
}

// DESHABILITAR (Mantener por compatibilidad heredada)
if ($accion == "deshabilitar") {
    $id = $_GET["id"];
    if (AdministrativoModelo::cambiarEstado($id, 0)) {
        header("Location: ../Controlador/ListaPersonalControlador.php?status=disabled");
    } else {
        header("Location: ../Controlador/ListaPersonalControlador.php?status=error");
    }
    exit();
}
?>