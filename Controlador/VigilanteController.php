<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['usuario'])) {
    header("Location: ../Vista/Login.php");
    exit();
}
require_once "../Modelo/Vigilante.php";

if (isset($_GET['accion'])) {
    $accion = $_GET['accion'];

    // REGISTRAR
    if ($accion == "registrar") {
        $cedula          = trim($_POST["cedula"]);
        $nombre          = trim($_POST["nombre"]);
        $apellido        = trim($_POST["apellido"]);
        $sexo            = $_POST["sexo"];
        $nivel_academico = $_POST["nivel_academico"] ?? '';
        $anios           = $_POST["anios_servicio"];
        $tel             = trim($_POST["telefono"]);
        $correo          = trim($_POST["correo"]);

        if(!empty($cedula) && !preg_match('/^\d{6,8}$/', $cedula)) {
            header("Location: ../Vista/RegistroPersonal.php?status=cedula_invalida");
            exit();
        }

        if(!empty($cedula) && !empty($nombre)){
            if (VigilanteModelo::registrar($cedula, $nombre, $apellido, $sexo, $nivel_academico, $anios, $tel, $correo)) {
                header("Location: ../Controlador/ListaPersonalControlador.php?status=success");
            } else {
                echo "Error al registrar.";
            }
        }
        exit();
    }

    // EDITAR / MODIFICAR
    if ($accion == "editar" || $accion == "modificar") {
        $id              = $_POST["id_vigilante"];
        $cedula          = trim($_POST["cedula"]);
        $nombre          = trim($_POST["nombre"]);
        $apellido        = trim($_POST["apellido"]);
        $sexo            = $_POST["sexo"];
        $nivel_academico = $_POST["nivel_academico"] ?? '';
        $anios           = $_POST["anios_servicio"];
        $tel             = trim($_POST["telefono"]);
        $correo          = trim($_POST["correo"]);

        if (!empty($cedula) && !preg_match('/^\d{6,8}$/', $cedula)) {
            header("Location: ../Vista/RegistroPersonal.php?status=cedula_invalida");
            exit();
        }

        if (VigilanteModelo::actualizar($id, $cedula, $nombre, $apellido, $sexo, $nivel_academico, $anios, $tel, $correo)) {
            header("Location: ../Controlador/ListaPersonalControlador.php?status=updated");
        } else {
            echo "Error al actualizar.";
        }
        exit();
    }

    // CAMBIAR ESTADO (Habilitar / Deshabilitar dinámicamente)
    if ($accion == "cambiar_estado") {
        $id = $_GET["id"];
        $estado = isset($_GET["estado"]) ? intval($_GET["estado"]) : 0;
        
        if (VigilanteModelo::cambiarEstado($id, $estado)) {
            $status = ($estado == 1) ? "enabled" : "disabled";
            header("Location: ../Controlador/ListaPersonalControlador.php?status=" . $status);
        } else {
            echo "Error al cambiar el estado del vigilante.";
        }
        exit();
    }

    // DESHABILITAR (Por compatibilidad heredada)
    if ($accion == "deshabilitar") {
        $id = $_GET["id"];
        if (VigilanteModelo::cambiarEstado($id, 0)) {
            header("Location: ../Controlador/ListaPersonalControlador.php?status=disabled");
        } else {
            echo "Error al deshabilitar.";
        }
        exit();
    }
}
?>