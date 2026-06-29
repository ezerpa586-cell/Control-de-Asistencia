<?php
// Controlador/GradosControlador.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Validar protección de autenticación
if (!isset($_SESSION['usuario'])) {
    header("Location: ../Vista/Login.php");
    exit();
}

require_once "../Modelo/Grado.php";

// 1. Configuración Matemática de Paginación Avanzada
$registros_por_pagina = 10;
$pagina_actual = isset($_GET['p']) ? (int)$_GET['p'] : 1;
if ($pagina_actual < 1) {
    $pagina_actual = 1;
}
$offset = ($pagina_actual - 1) * $registros_por_pagina;

try {
    // 2. Carga limpia de Grados Paginados desde el Modelo
    $total_grados = GradoModelo::contarTotalGrados();
    $total_paginas = ceil($total_grados / $registros_por_pagina);
    $grados = GradoModelo::listarGradosPaginados($registros_por_pagina, $offset);

    // 3. Obtención de Docentes Activos con el puente de conexión unificado en Tercera Forma Normal (3FN)
    $db = GradoModelo::conectar();
    $sqlDocentes = "SELECT p.cedula, CONCAT(p.nombre, ' ', p.apellido) as nombre_completo 
                    FROM personal p
                    INNER JOIN roles_personal r ON p.id_rol = r.id_rol
                    WHERE r.nombre_rol = 'Docente'
                    ORDER BY p.nombre ASC";
    
    $stmt = $db->query($sqlDocentes);
    $docentes = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (Exception $e) {
    $grados = [];
    $docentes = [];
    $total_paginas = 1;
}

// 4. Capturamos el estado de las notificaciones desde la URL
$status = $_GET['status'] ?? '';

// 5. Invocamos la Vista limpia inyectándole toda la data procesada
include_once "../Vista/Grados.php";