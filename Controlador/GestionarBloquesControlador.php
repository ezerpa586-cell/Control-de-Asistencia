<?php
// Controlador/GestionarBloquesControlador.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Validar seguridad del usuario
if (!isset($_SESSION['usuario'])) {
    header("Location: ../Vista/Login.php");
    exit();
}

if (!isset($_SESSION['usuario_rol']) || strtolower($_SESSION['usuario_rol']) !== 'director') {
    header("Location: ../Vista/Login.php?error=denied");
    exit();
}

require_once "../Modelo/HorarioModelo.php";
require_once __DIR__ . "/../librerias/csrf_helper.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validarTokenCSRF($_POST['csrf_token'] ?? '')) {
        header("Location: GestionarBloquesControlador.php?status=csrf");
        exit();
    }
}

$accion = $_GET['accion'] ?? '';

// --- ACCIÓN: PROCESAR ACTUALIZACIÓN MASIVA ---
if ($accion === 'actualizar_masivo' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $ids = $_POST['ids'] ?? [];
    $entradas = $_POST['entradas'] ?? [];
    $salidas = $_POST['salidas'] ?? [];
    
    if (!empty($ids)) {
        $error_detectado = false;
        
        // Iterar de forma segura sobre los arreglos en paralelo
        foreach ($ids as $index => $id) {
            $hora_entrada = $entradas[$index] ?? '';
            $hora_salida = $salidas[$index] ?? '';
            
            if (!empty($hora_entrada) && !empty($hora_salida)) {
                // Invocamos el método estructurado del Modelo
                $resultado = HorarioModelo::actualizarHoraBloque($id, $hora_entrada, $hora_salida);
                if (!$resultado) {
                    $error_detectado = true;
                }
            }
        }
        
        // Redireccionar notificando el estado al flujo controlador primario
        if ($error_detectado) {
            header("Location: GestionarBloquesControlador.php?status=error");
        } else {
            header("Location: GestionarBloquesControlador.php?status=success");
        }
        exit();
    }
}

// --- ACCIÓN POR DEFECTO: LISTAR Y MOSTRAR LA PANTALLA ---
$bloques = HorarioModelo::listarHorarios();
$status = $_GET['status'] ?? '';

// BLINDAJE 3NF: Si la tabla de la base de datos está vacía, precargamos la estructura en memoria
if (empty($bloques)) {
    $bloques = [
        ['id_horario' => 1, 'hora_entrada' => '07:00:00', 'hora_salida' => '07:45:00'],
        ['id_horario' => 2, 'hora_entrada' => '07:45:00', 'hora_salida' => '08:30:00'],
        ['id_horario' => 3, 'hora_entrada' => '08:30:00', 'hora_salida' => '09:15:00'],
        ['id_horario' => 4, 'hora_entrada' => '09:15:00', 'hora_salida' => '10:00:00'],
        ['id_horario' => 5, 'hora_entrada' => '10:15:00', 'hora_salida' => '11:00:00'],
        ['id_horario' => 6, 'hora_entrada' => '11:00:00', 'hora_salida' => '11:45:00']
    ];
}

// Invocamos la vista, pasándole las variables $bloques y $status
include_once "../Vista/GestionarBloques.php";