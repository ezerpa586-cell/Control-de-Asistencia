<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['autenticado']) || $_SESSION['autenticado'] !== true) {
    header("Location: ../Vista/Login.php");
    exit();
}

$accion = $_GET['accion'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $accion === 'modificar') {
    $id_usuario_cambiar  = $_POST['id_usuario_cambiar'] ?? '';
    $password_nueva      = $_POST['password_nueva'] ?? '';
    $password_confirmar  = $_POST['password_confirmar'] ?? '';
    $password_admin_auth = $_POST['password_admin_actual'] ?? '';

    if ($password_nueva !== $password_confirmar) {
        header("Location: ../Controlador/CambiarPasswordControlador.php?status=error_match");
        exit();
    }

    require_once '../Modelo/conexion.php';
    $db = Conexion::conectar();

    $nombre_operador = $_SESSION['usuario_nombre'] ?? '';
    $rol_operador    = $_SESSION['usuario_rol'] ?? '';

    $stmt = $db->prepare("SELECT id, password FROM usuarios WHERE nombre = ?");
    $stmt->execute([$nombre_operador]);
    $resultado_operador = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($resultado_operador && password_verify($password_admin_auth, $resultado_operador['password'])) {
        $id_target = null;

        if ($rol_operador === 'Director' && !empty($id_usuario_cambiar) && $id_usuario_cambiar !== 'MISMO_USUARIO') {
            $id_target = intval($id_usuario_cambiar);
        } else {
            $id_target = intval($resultado_operador['id']);
        }

        $nuevo_hash = password_hash($password_nueva, PASSWORD_DEFAULT);

        $update_stmt = $db->prepare("UPDATE usuarios SET password = ? WHERE id = ?");
        if ($update_stmt->execute([$nuevo_hash, $id_target])) {
            header("Location: ../Controlador/CambiarPasswordControlador.php?status=success");
        } else {
            header("Location: ../Controlador/CambiarPasswordControlador.php?status=error_db");
        }
        exit();
    } else {
        header("Location: ../Controlador/CambiarPasswordControlador.php?status=error_actual");
        exit();
    }
}

header("Location: ../Controlador/CambiarPasswordControlador.php");
exit();
