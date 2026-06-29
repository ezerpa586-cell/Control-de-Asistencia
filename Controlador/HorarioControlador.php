<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['usuario'])) {
    header("Location: ../Vista/Login.php");
    exit();
}
// Controlador/HorarioControlador.php

require_once "../Modelo/HorarioModelo.php";
require_once "../Modelo/Materia.php";
require_once "../Modelo/Grado.php"; 
require_once "../Modelo/Periodo.php";
require_once __DIR__ . "/../librerias/csrf_helper.php";

$cedula = $_GET['cedula'] ?? '';
$periodo_actual = $_GET['id_periodo'] ?? '';
if (empty($periodo_actual)) {
    $activo = PeriodoModelo::obtenerActivo();
    $periodo_actual = $activo['id_periodo'] ?? '';
}
$docente_nombre = "";
$id_personal = "";
$es_docente = false;
$matrix = [];

if (!empty($cedula)) {
    $db = HorarioModelo::conectar();
    
    // Extraído de la Vista: Busca los datos esenciales del personal
    $stmt = $db->prepare("SELECT p.id_personal, p.nombre, p.apellido, r.id_rol, r.nombre_rol 
                          FROM personal p 
                          INNER JOIN roles_personal r ON p.id_rol = r.id_rol 
                          WHERE p.cedula LIKE ?");
    $stmt->execute(['%' . $cedula]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user) {
        $id_personal = $user['id_personal'];
        $docente_nombre = $user['nombre'] . " " . $user['apellido'] . " (" . $user['nombre_rol'] . ")";
        $es_docente = (strtolower($user['nombre_rol']) == 'docente' || $user['id_rol'] == 1);
        
        // Extraído de la Vista: Carga y estructura la matriz de horarios asignados
        $matrix = [];
        $sql_horario = "SELECT ap.id_asignacion, ap.id_materia, ap.id_grado, ap.dia_semana, ap.id_horario, m.nombre_materia, g.grado_nombre, g.seccion 
                        FROM asignaciones_personal ap
                        INNER JOIN materias m ON ap.id_materia = m.id_materia
                        INNER JOIN grados g ON ap.id_grado = g.id_grado
                        WHERE ap.id_personal = ? AND ap.id_periodo = ?";
        
        $stmt_h = $db->prepare($sql_horario);
        $stmt_h->execute([$id_personal, $periodo_actual]);
        $horarios_asignados = $stmt_h->fetchAll(PDO::FETCH_ASSOC);

        $bloques_ordenados = HorarioModelo::listarHorarios();

        foreach ($horarios_asignados as $h) {
            $dia = $h['dia_semana'];
            $id_h = $h['id_horario'];
            $delLink = "../Controlador/Horario_Controller.php?accion=eliminar_asig&id=" . $h['id_asignacion'] . "&cedula=" . urlencode($cedula) . "&id_periodo=" . $periodo_actual;
            $matrix[$dia][$id_h] = [
                'html' => "<div class='d-flex justify-content-between align-items-center w-100'>"
                        . "<div><strong>" . htmlspecialchars($h['nombre_materia']) . "</strong><br>"
                        . "<small class='text-muted'>" . htmlspecialchars($h['grado_nombre'] . " - Secc. " . $h['seccion']) . "</small></div>"
                        . "<a href='" . $delLink . "' class='btn btn-sm btn-outline-danger ms-2' onclick=\"return confirm('¿Eliminar esta asignación?')\" title='Eliminar'>&times;</a>"
                        . "</div>",
                'id_materia' => $h['id_materia'],
                'id_grado'   => $h['id_grado'],
                'rowspan'    => 0,
                'skip'       => false
            ];
        }

        // Detectar bloques consecutivos con misma materia+grado por día
        foreach (['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes'] as $dia) {
            $prev_key = null;
            $run_start = null;
            $run_count = 1;
            foreach ($bloques_ordenados as $b) {
                $id_h = $b['id_horario'];
                if (isset($matrix[$dia][$id_h])) {
                    $key = $matrix[$dia][$id_h]['id_materia'] . '|' . $matrix[$dia][$id_h]['id_grado'];
                    if ($key === $prev_key) {
                        $run_count++;
                        $matrix[$dia][$id_h]['skip'] = true;
                    } else {
                        if ($run_count > 1 && $run_start !== null) {
                            $matrix[$dia][$run_start]['rowspan'] = $run_count;
                        }
                        $prev_key = $key;
                        $run_start = $id_h;
                        $run_count = 1;
                    }
                } else {
                    if ($run_count > 1 && $run_start !== null) {
                        $matrix[$dia][$run_start]['rowspan'] = $run_count;
                    }
                    $prev_key = null;
                    $run_start = null;
                    $run_count = 1;
                }
            }
            if ($run_count > 1 && $run_start !== null) {
                $matrix[$dia][$run_start]['rowspan'] = $run_count;
            }
        }
    }
}

$grados = GradoModelo::listarGrados();
$periodos = PeriodoModelo::listarPeriodos();
$materias = MateriaModelo::obtenerCatalogoMaterias();
$bloques = HorarioModelo::listarHorarios();
$status = $_GET['status'] ?? '';

include_once "../Vista/AsignarHorarios.php";