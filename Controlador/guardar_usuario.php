<?php
// Controlador/guardar_usuario.php
session_start();
if (!isset($_SESSION['usuario_rol']) || strtolower($_SESSION['usuario_rol']) !== 'director') {
    header("Location: ../Vista/Login.php?error=denied");
    exit();
}
// Subimos un nivel para salir de Controlador/ y entrar a Modelo/
require_once '../Modelo/Usuario.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $user   = $_POST['usuario'];
    $pass   = $_POST['password'];
    $rol    = $_POST['rol']; 

    if (!empty($pass) && strlen($pass) < 6) {
        header("Location: ../Controlador/RegistroPersonalControlador.php?error=password_corta");
        exit();
    }

    if (!empty($nombre) && !empty($correo) && !empty($user) && !empty($pass) && !empty($rol)) {
        
        $guardado = Usuario_Modelo::registrar($nombre, $correo, $user, $pass, $rol);

        if ($guardado) {
            // Si sale bien, regresa al menú de la vista con éxito
            header("Location: ../Controlador/MenuControlador.php?registro=exito");
        } else {
            header("Location: ../Controlador/RegistroPersonalControlador.php?error=guardar");
        }
        exit();
    } else {
        header("Location: ../Controlador/RegistroPersonalControlador.php?error=vacios");
        exit();
    }
}
?>