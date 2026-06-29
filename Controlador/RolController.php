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

$accion = $_GET['accion'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $accion === 'guardar') {
    $rol_actual = $_SESSION['usuario_rol'] ?? '';

    if ($rol_actual !== 'Director') {
        header("Location: ../Controlador/RegistroPersonalControlador.php?status=denied");
        exit();
    }

    $nombre_rol = isset($_POST['nombre_rol']) ? trim($_POST['nombre_rol']) : '';

    if (!empty($nombre_rol)) {
        require_once '../Modelo/conexion.php';
        $db = Conexion::conectar();
        $sql = "INSERT INTO roles_personal (nombre_rol) VALUES (?)";
        $stmt = $db->prepare($sql);
        
        if ($stmt->execute([$nombre_rol])) {
            header("Location: ../Controlador/RegistroPersonalControlador.php?status=rol_guardado&rol=" . urlencode($nombre_rol));
            exit();
        }
        
        header("Location: ../Controlador/RegistroPersonalControlador.php?status=error_duplicado");
        exit();
    } else {
        header("Location: ../Controlador/RegistroPersonalControlador.php?status=error_vacio");
        exit();
    }
}

header("Location: ../Controlador/RegistroPersonalControlador.php");
exit();
