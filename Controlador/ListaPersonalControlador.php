<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../Vista/Login.php");
    exit();
}

require_once '../Modelo/PersonalModelo.php';
require_once __DIR__ . "/../librerias/csrf_helper.php";

$filtroTipo   = $_GET['tipo_personal'] ?? '';
$filtroSexo   = $_GET['sexo'] ?? '';
$filtroNivel  = $_GET['nivel_academico'] ?? '';
$busqueda     = $_GET['buscar'] ?? '';
$status       = $_GET['status'] ?? '';

$personal = PersonalModelo::listarTodoElPersonal($filtroTipo, $busqueda, $filtroSexo, $filtroNivel);

include_once '../Vista/ListaPersonal.php';
