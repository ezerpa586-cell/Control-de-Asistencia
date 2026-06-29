<?php
session_start();

require_once __DIR__ . '/../Modelo/conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_input = trim($_POST['usuario']);
    $pass_input = trim($_POST['password']);

    try {
        $db = Conexion::conectar();
        $consulta = $db->prepare("SELECT * FROM usuarios WHERE usuario = :usuario");
        $consulta->bindParam(':usuario', $user_input);
        $consulta->execute();
        $usuario_datos = $consulta->fetch(PDO::FETCH_ASSOC);

        if ($usuario_datos) {
            if (password_verify($pass_input, $usuario_datos['password'])) {
                $_SESSION['autenticado'] = true;
                $_SESSION['usuario_nombre'] = $usuario_datos['nombre'];
                $_SESSION['usuario'] = $usuario_datos['usuario'];
                
                $rol = $usuario_datos['rol'] ?? 'Asistente';
                if ($usuario_datos['usuario'] == 'Director' || $rol === 'Administrador') {
                    $_SESSION['usuario_rol'] = 'Director';
                } else {
                    $_SESSION['usuario_rol'] = $rol;
                }
                
                header("Location: ../Controlador/MenuControlador.php");
                exit();
            } else {
                header("Location: ../Vista/Login.php?error=credenciales");
                exit();
            }
        } else {
            header("Location: ../Vista/Login.php?error=credenciales");
            exit();
        }
    } catch (PDOException $e) {
        header("Location: ../Vista/Login.php?error=error");
        exit();
    }
} else {
    header("Location: ../Vista/Login.php");
    exit();
}
