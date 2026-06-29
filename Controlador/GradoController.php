<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['usuario'])) {
    header("Location: ../Vista/Login.php");
    exit();
}

if (!isset($_SESSION['usuario_rol']) || strtolower($_SESSION['usuario_rol']) !== 'director') {
    header("Location: ../Vista/Login.php?error=denied");
    exit();
}

require_once "../Modelo/Grado.php";

$accion = $_GET["accion"] ?? "";

// CASO 1: REGISTRAR GRADO
if ($accion == "registrar") {
    $nombre = trim($_POST["grado_nombre"]);
    $seccion = trim($_POST["seccion"]);
    $capacidad = $_POST["capacidad"];
    $cedula_guia = $_POST["cedula_docente_guia"];

    if (!is_numeric($capacidad) || $capacidad <= 0) {
        header("Location: ../Controlador/GradosControlador.php?status=error");
        exit();
    }
    if (!preg_match('/^\d{6,8}$/', $cedula_guia)) {
        header("Location: ../Controlador/GradosControlador.php?status=error");
        exit();
    }

    if (!empty($nombre) && !empty($seccion)) {
        if (GradoModelo::registrar($nombre, $seccion, $capacidad, $cedula_guia)) {
            header("Location: ../Controlador/GradosControlador.php?status=success");
        } else {
            header("Location: ../Controlador/GradosControlador.php?status=error");
        }
    }
    exit();
} 

// CASO 2: EDITAR GRADO
else if ($accion == "editar") {
    $id = $_POST["id_grado"];
    if (GradoModelo::actualizar($id, $_POST["grado_nombre"], $_POST["seccion"], $_POST["capacidad"], $_POST["cedula_docente_guia"])) {
        header("Location: ../Controlador/GradosControlador.php?status=success");
    }
    exit();
} 

// CASO 3: ELIMINAR GRADO
else if ($accion == "eliminar") {
    $id = $_GET["id"] ?? "";
    if (!empty($id)) {
        if (GradoModelo::eliminar($id)) {
            header("Location: ../Controlador/GradosControlador.php?status=success");
        }
    }
    exit();
}
?>