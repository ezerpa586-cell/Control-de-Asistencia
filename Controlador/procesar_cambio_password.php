<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: ../Vista/Login.php");
    exit();
}

require_once "../Modelo/conexion.php";
require_once "../Modelo/Usuario.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_usuario_cambiar = $_POST['id_usuario_cambiar'] ?? '';
    $password_nueva      = $_POST['password_nueva'] ?? '';
    $password_confirmar  = $_POST['password_confirmar'] ?? '';
    $password_admin      = $_POST['password_admin_actual'] ?? '';
    $usuario_actual      = $_SESSION['usuario'];

    $admin_user = Usuario_Modelo::login($usuario_actual, $password_admin);
    if (!$admin_user) {
        header("Location: ../Controlador/CambiarPasswordControlador.php?status=error_auth");
        exit();
    }

    if ($password_nueva !== $password_confirmar) {
        header("Location: ../Controlador/CambiarPasswordControlador.php?status=error_match");
        exit();
    }

    try {
        $hash = password_hash($password_nueva, PASSWORD_DEFAULT);
        $db = Conexion::conectar();
        $stmt = $db->prepare("UPDATE usuarios SET password = ? WHERE id = ?");
        $resultado = $stmt->execute([$hash, $id_usuario_cambiar]);

        header("Location: ../Controlador/CambiarPasswordControlador.php?status=" . ($resultado ? 'success' : 'error_db'));
    } catch (Exception $e) {
        header("Location: ../Controlador/CambiarPasswordControlador.php?status=error_db");
    }
    exit();
}

header("Location: ../Controlador/CambiarPasswordControlador.php");
exit();
