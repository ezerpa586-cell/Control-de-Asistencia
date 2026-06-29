<?php
session_start();
if (!isset($_SESSION['usuario_rol']) || strtolower($_SESSION['usuario_rol']) !== 'director') {
    header("Location: ../Vista/Login.php?error=denied");
    exit();
}
require_once '../Modelo/Usuario.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $user   = $_POST['usuario'];
    $pass   = $_POST['password'];
    $confirm = $_POST['confirmar'];
    $rol    = $_POST['rol'] ?? 'Asistente';

    if ($pass !== $confirm) {
        header("Location: ../Vista/Register.php?error=pass_mismatch");
        exit();
    }

    if (!empty($pass) && strlen($pass) < 6) {
        header("Location: ../Vista/Register.php?error=password_corta");
        exit();
    }

    if (!empty($nombre) && !empty($correo) && !empty($user) && !empty($pass)) {
        $guardado = Usuario_Modelo::registrar($nombre, $correo, $user, $pass, $rol);

        if ($guardado) {
            header("Location: ../Vista/Login.php?registro=exito");
        } else {
            header("Location: ../Vista/Register.php?error=guardar");
        }
    } else {
        header("Location: ../Vista/Register.php?error=vacios");
    }
    exit();
}
