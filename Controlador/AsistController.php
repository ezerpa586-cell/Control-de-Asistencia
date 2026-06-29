<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../Modelo/Asist.php';
require_once '../Modelo/HorarioModelo.php';

// Only run auth guard + delete handler when accessed directly (not when included by procesar_asistencia.php)
if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'])) {
    if (!isset($_SESSION['usuario'])) {
        header("Location: ../Vista/Login.php");
        exit();
    }

    $accion = $_GET["accion"] ?? "";

    if ($accion == "eliminar") {
        $id = $_GET["id"] ?? "";
        if (!empty($id)) {
            if (Asist::eliminarAsistencia($id)) {
                header("Location: ../Controlador/AsistenciasControlador.php?status=deleted");
            } else {
                header("Location: ../Controlador/AsistenciasControlador.php?status=error");
            }
        }
        exit();
    }
}

class AsistController {
    public function registrar() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $cedula = trim($_POST['cedula'] ?? '');
            if (!preg_match('/^\d{6,8}$/', $cedula)) {
                header("Location: ../Vista/asistencia_vista.php?status=cedula_invalida");
                exit();
            }
            $origen = $_POST['origen'] ?? 'publico'; 
            
            $modeloAsist = new Asist();
            $persona = $modeloAsist->buscarPersona($cedula);

            if ($persona) {
                $id_personal = $persona['id_personal'];
                $horaActual = date('H:i:s');
                $diaSemana = $this->obtenerDiaEspanol(date('l'));
                
                $esEntrada = $modeloAsist->esRegistroDeEntrada($id_personal);
                $horario = HorarioModelo::obtenerBloqueMasCercano($id_personal, $diaSemana, $horaActual);

                if ($esEntrada) {
                    $entradaOficial = $horario ? $horario['hora_entrada'] : "07:00:00";
                    $horaPermitidaDesde = date('H:i:s', strtotime($entradaOficial . ' -30 minutes'));

                    if ($horaActual < $horaPermitidaDesde) {
                        $entradaFormateada = date('h:i A', strtotime($entradaOficial));
                        header("Location: ../Vista/asistencia_vista.php?status=antes_horario&hora_entrada=" . urlencode($entradaFormateada));
                        exit();
                    }
                }

                if ($horario) {
                    $entradaOficial = $horario['hora_entrada'];
                    $limiteGracia = date('H:i:s', strtotime($entradaOficial . ' +15 minutes'));
                    
                    if ($horaActual <= $limiteGracia) {
                        $estado = "Presente";
                    } else {
                        $diferencia = round((strtotime($horaActual) - strtotime($entradaOficial)) / 60);
                        $estado = "Retraso ($diferencia min)";
                    }
                } else {
                    $horaLimite = "07:15:00";
                    if ($horaActual <= $horaLimite) {
                        $estado = "Presente";
                    } else {
                        $diferencia = round((strtotime($horaActual) - strtotime($horaLimite)) / 60);
                        $estado = "Retraso ($diferencia min)";
                    }
                }

                $accionRealizada = $modeloAsist->guardarAsistencia($id_personal, $estado, $horaActual);
                $statusParam = ($accionRealizada === 'salida') ? 'success_salida' : 'success_entrada';

                if ($origen === 'admin') {
                    header("Location: ../Controlador/AsistenciasControlador.php?status=success");
                } else {
                    header("Location: ../Vista/asistencia_vista.php?status=" . $statusParam . "&nombre=" . urlencode($persona['nombre']));
                }
            } else {
                $url = ($origen === 'admin') ? "../Controlador/AsistenciasControlador.php?status=not_found" : "../Vista/asistencia_vista.php?status=error";
                header("Location: $url");
            }
            exit();
        }
    }

    private function obtenerDiaEspanol($diaIngles) {
        $dias = ['Monday' => 'Lunes', 'Tuesday' => 'Martes', 'Wednesday' => 'Miércoles', 'Thursday' => 'Jueves', 'Friday' => 'Viernes', 'Saturday' => 'Sábado', 'Sunday' => 'Domingo'];
        return $dias[$diaIngles] ?? 'Lunes';
    }
    
}
