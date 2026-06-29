<?php
require_once "../Modelo/Materia.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['usuario'])) {
    header("Location: ../Vista/Login.php");
    exit();
}

if (!isset($_SESSION['usuario_rol']) || strtolower($_SESSION['usuario_rol']) !== 'director') {
    header("Location: ../Vista/menu.php?status=denied");
    exit();
}

$accion = $_GET["accion"] ?? "";

// CASO 1: ASIGNAR MATERIA A DOCENTE
if ($accion == "asignar") {
    $id_personal = $_POST["id_personal"] ?? "";
    $id_materia  = $_POST["id_materia"] ?? "";

    if (!empty($id_personal) && !empty($id_materia)) {
        if (MateriaModelo::asignarMateria($id_personal, $id_materia)) {
           header("Location: ../Controlador/AsignarMateriasControlador.php?id_personal=$id_personal&status=success");
        } else {
            header("Location: ../Controlador/AsignarMateriasControlador.php?id_personal=$id_personal&status=error");
        }
    } else {
        header("Location: ../Controlador/AsignarMateriasControlador.php?id_personal=$id_personal&status=error");
    }
    exit();
} 

// CASO 2: REGISTRAR NUEVA MATERIA AL CATÁLOGO GLOBAL (3FN)
else if ($accion == "crear_global") {
    $rol_actual = $_SESSION['usuario_rol'] ?? '';
    $id_personal_retorno = $_POST['id_personal_retorno'] ?? '';
    $nueva_materia = trim($_POST["nueva_materia_nombre"] ?? '');

    if ($rol_actual !== 'Director') {
        header("Location: ../Controlador/AsignarMateriasControlador.php?id_personal=$id_personal_retorno&status=denied");
        exit();
    }

    if (!empty($nueva_materia)) {
        $db = MateriaModelo::conectar();
        
        // 3FN: Insertar limpiamente en la tabla única 'materias'
        $sql = "INSERT INTO materias (nombre_materia) VALUES (?)";
        $stmt = $db->prepare($sql);
        
        try {
            if ($stmt->execute([$nueva_materia])) {
                header("Location: ../Controlador/AsignarMateriasControlador.php?id_personal=$id_personal_retorno&status=materia_global_success");
            } else {
                header("Location: ../Controlador/AsignarMateriasControlador.php?id_personal=$id_personal_retorno&status=error");
            }
        } catch (PDOException $e) {
            // Evaluamos si el código de error de SQL es de duplicación (Error 23000)
            if ($e->getCode() == 23000) {
                header("Location: ../Controlador/AsignarMateriasControlador.php?id_personal=$id_personal_retorno&status=error_duplicado");
            } else {
                header("Location: ../Controlador/AsignarMateriasControlador.php?id_personal=$id_personal_retorno&status=error");
            }
        }
    } else {
        header("Location: ../Controlador/AsignarMateriasControlador.php?id_personal=$id_personal_retorno&status=error");
    }
    exit();
}

// CASO 3: REMOVER MATERIA ASIGNADA
else if ($accion == "eliminar") {
    $id_asignacion = $_GET["id"] ?? "";
    $id_personal   = $_GET["id_personal"] ?? "";
    
    if (!empty($id_asignacion)) {
        if (MateriaModelo::eliminarMateria($id_asignacion)) {
            header("Location: ../Controlador/AsignarMateriasControlador.php?id_personal=$id_personal&status=delete_success");
        } else {
            header("Location: ../Controlador/AsignarMateriasControlador.php?id_personal=$id_personal&status=error");
        }
    }
    exit();
}