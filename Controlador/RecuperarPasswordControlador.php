<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "../Modelo/Usuario.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $correo  = trim($_POST['correo'] ?? '');

    if (!empty($usuario) && !empty($correo)) {
        $tempPass = Usuario_Modelo::recuperarPassword($usuario, $correo);
        if ($tempPass !== false) {
            header("Location: ../Vista/RecuperarPassword.php?recuperado=" . urlencode($tempPass));
        } else {
            header("Location: ../Vista/RecuperarPassword.php?error_recuperar=1");
        }
    } else {
        header("Location: ../Vista/RecuperarPassword.php?error_recuperar=1");
    }
    exit();
}

header("Location: ../Vista/RecuperarPassword.php");
exit();
