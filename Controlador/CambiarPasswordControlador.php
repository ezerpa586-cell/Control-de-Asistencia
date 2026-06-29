<?php
// Controlador/CambiarPasswordControlador.php

// Aseguramos la sesión para evaluar privilegios en la vista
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

$lista_usuarios = [];

try {
    // Usamos el puente de conexión unificado de tus modelos anteriores
    $db = Conexion::conectar();
    
    // Extraído de la Vista: Captura limpia de usuarios ordenada alfabéticamente
    $sql = "SELECT id, usuario, nombre, rol FROM usuarios ORDER BY nombre ASC";
    $stmt = $db->query($sql);
    
    if ($stmt) {
        $lista_usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (Exception $e) {
    // Si la tabla no existe o falla la conexión, la lista se mantendrá vacía de forma segura
    $lista_usuarios = [];
}

$rol_actual = $_SESSION['usuario_rol'] ?? '';
$nombre_actual = $_SESSION['usuario_nombre'] ?? '';
$status = $_GET['status'] ?? '';

include_once "../Vista/CambiarPassword.php";