<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../Vista/Login.php");
    exit();
}

require_once __DIR__ . "/../librerias/csrf_helper.php";

try {
    require_once '../Modelo/conexion.php';
    $db = Conexion::conectar();
    $stmt = $db->query("SELECT id_rol, nombre_rol FROM roles_personal ORDER BY id_rol ASC");
    $roles_sistema = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $roles_sistema = [];
}

$mostrar_agregar_rol = (isset($_SESSION['usuario_rol']) && $_SESSION['usuario_rol'] === 'Director');

include_once '../Vista/RegistroPersonal.php';
