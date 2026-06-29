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

require_once "../Modelo/conexion.php";
require_once "../Modelo/Usuario.php";
require_once __DIR__ . "/../librerias/csrf_helper.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validarTokenCSRF($_POST['csrf_token'] ?? '')) {
        header("Location: ../Vista/Login.php?error=csrf");
        exit();
    }
}

$status = $_GET['status'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre   = trim($_POST['nombre'] ?? '');
    $correo   = trim($_POST['correo'] ?? '');
    $usuario  = trim($_POST['usuario'] ?? '');
    $password = $_POST['password'] ?? '';
    $rol      = $_POST['rol'] ?? 'Asistente';

    if (empty($nombre) || empty($correo) || empty($usuario) || empty($password)) {
        header("Location: ../Controlador/NuevoUsuarioControlador.php?status=incompleto");
        exit();
    }

    if (strlen($password) < 6) {
        header("Location: ../Controlador/NuevoUsuarioControlador.php?status=password_corta");
        exit();
    }

    try {
        $db = Conexion::conectar();
        $check = $db->prepare("SELECT id FROM usuarios WHERE usuario = ? OR correo = ?");
        $check->execute([$usuario, $correo]);
        if ($check->fetch()) {
            header("Location: ../Controlador/NuevoUsuarioControlador.php?status=duplicado");
            exit();
        }

        if (Usuario_Modelo::registrar($nombre, $correo, $usuario, $password, $rol)) {
            header("Location: ../Controlador/NuevoUsuarioControlador.php?status=success");
        } else {
            header("Location: ../Controlador/NuevoUsuarioControlador.php?status=error");
        }
    } catch (Exception $e) {
        header("Location: ../Controlador/NuevoUsuarioControlador.php?status=error");
    }
    exit();
}

include_once "../Vista/NuevoUsuario.php";
