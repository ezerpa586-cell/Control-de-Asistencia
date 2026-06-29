<?php
include_once 'layouts/header.php'; 
include_once 'layouts/sidebard.php'; 

$cedula = $cedula ?? '';
$periodo_actual = $periodo_actual ?? '';
$docente_nombre = $docente_nombre ?? '';
$id_personal = $id_personal ?? '';
$es_docente = $es_docente ?? false;
$matrix = $matrix ?? [];
$grados = $grados ?? [];
$periodos = $periodos ?? [];
$materias = $materias ?? [];
$status = $status ?? '';
?>

<div class="container py-4">

    <?php if ($status === 'ok'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">Asignación guardada correctamente.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php elseif ($status === 'error'): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">Ocurrió un error al guardar la asignación.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php elseif ($status === 'incompleto'): ?>
        <div class="alert alert-warning alert-dismissible fade show" role="alert">Complete todos los campos requeridos.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php elseif ($status === 'del_ok'): ?>
        <div class="alert alert-info alert-dismissible fade show" role="alert">Asignación eliminada correctamente.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php elseif ($status === 'conflicto'): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert"><i class="bi bi-exclamation-triangle-fill me-2"></i> Ese grado y bloque horario ya está asignado a otro docente en el mismo día. No se puede asignar a dos docentes distintos el mismo espacio.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php elseif ($status === 'csrf'): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert"><i class="bi bi-shield-exclamation-fill me-2"></i> Error de seguridad: Token inválido. Intente nuevamente.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="bi bi-calendar-range me-2"></i>Planificación de Horarios Académicos</h2>
        <?php if (isset($_SESSION['usuario_rol']) && strtolower($_SESSION['usuario_rol']) == 'director'): ?>
            <a href="../Controlador/GestionarBloquesControlador.php" class="btn btn-outline-dark">
                <i class="bi bi-clock-history me-1"></i> Gestionar Bloques Horarios
            </a>
        <?php endif; ?>
    </div>

    <form method="GET" action="../Controlador/HorarioControlador.php" class="row g-3 align-items-center justify-content-center mb-4">
        <div class="col-auto">
            <label class="form-label mb-0 fw-bold">Cédula del Docente:</label>
        </div>
        <div class="col-auto">
            <input type="text" name="cedula" class="form-control" placeholder="Ej: 12345678" maxlength="8" oninput="this.value=this.value.replace(/[^0-9]/g,'')" value="<?php echo htmlspecialchars($cedula); ?>" required>
        </div>
        <div class="col-auto">
            <label class="form-label mb-0 fw-bold">Período Académico:</label>
        </div>
        <div class="col-auto">
            <select name="id_periodo" class="form-select" required>
                <option value="">Seleccione...</option>
                <?php foreach ($periodos as $p): ?>
                    <option value="<?php echo $p['id_periodo']; ?>" <?php echo ($periodo_actual == $p['id_periodo']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($p['nombre_periodo']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary" style="background-color: #1e2229; border: none;">Cargar Información</button>
        </div>
    </form>

    <?php if (!empty($cedula)): ?>
        <?php if (!empty($docente_nombre)): ?>
            <div class="alert alert-info text-start" style="background-color: #e9ecef; color: #1e2229; border: 1px solid #1e2229;" data-permanent="true">
                <strong>Personal Seleccionado:</strong> <?php echo htmlspecialchars($docente_nombre); ?>
            </div>

            <?php if ($es_docente): ?>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-dark" style="background-color: #1e2229;">
                            <tr>
                                <th style="width: 15%;">Bloque / Hora</th>
                                <th>Lunes</th>
                                <th>Martes</th>
                                <th>Miércoles</th>
                                <th>Jueves</th>
                                <th>Viernes</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $dias = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes'];
                            
                            foreach ($bloques as $b): 
                                $id_h = $b['id_horario'];
                                $hora_bloque = date("h:i A", strtotime($b['hora_entrada'])) . " - " . date("h:i A", strtotime($b['hora_salida']));
                            ?>
                                <tr>
                                    <td class="fw-bold table-light"><?php echo $hora_bloque; ?></td>
                                    <?php foreach ($dias as $d): ?>
                                        <?php if (isset($matrix[$d][$id_h])): 
                                            $celda = $matrix[$d][$id_h]; ?>
                                            <?php if ($celda['skip']): continue; ?><?php endif; ?>
                                            <td<?php echo $celda['rowspan'] > 1 ? ' rowspan="' . $celda['rowspan'] . '"' : ''; ?> style="height:70px; vertical-align:middle;">
                                                <div class="p-2 border rounded bg-light text-center h-100 d-flex align-items-center justify-content-center" style="min-height:60px;">
                                                    <?php echo $celda['html']; ?>
                                                </div>
                                            </td>
                                        <?php else: ?>
                                            <td style="height:70px; vertical-align:middle;">
                                                <button class="btn btn-sm btn-outline-secondary w-100" style="height:60px;" onclick="verificarYAbrir('<?php echo $d; ?>', '<?php echo $id_h; ?>')">
                                                    + Asignar
                                                </button>
                                            </td>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-warning">El trabajador ingresado no cumple con el rol de Docente. Las asignaciones de aula solo aplican para personal académico.</div>
            <?php endif; ?>

        <?php else: ?>
            <div class="alert alert-danger">No se encontró ningún trabajador registrado con la cédula ingresada.</div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<div class="modal fade" id="modalAsignar" tabindex="-1" aria-labelledby="modalAsignarLabel" aria-hidden="true">
    <div class="modal-dialog">
                    <form class="modal-content text-start" method="POST" action="../Controlador/Horario_Controller.php?accion=guardar_asignacion">
            <?php echo campoCSRF(); ?>
            <input type="hidden" name="id_personal" value="<?php echo htmlspecialchars($id_personal); ?>">
            <input type="hidden" name="id_periodo" value="<?php echo htmlspecialchars($periodo_actual); ?>">
            <input type="hidden" name="cedula_retorno" value="<?php echo htmlspecialchars($cedula); ?>">
            <input type="hidden" name="dia" id="modalDia">
            <input type="hidden" name="id_horario" id="modalHorario">

            <div class="modal-header table-dark" style="background-color: #1e2229; color:white;">
                <h5 class="modal-title" id="modalAsignarLabel" style="color:white;">Asignar Carga Académica</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-dark">
                <div class="mb-3">
                    <label class="form-label fw-bold">Asignatura / Materia</label>
                    <select name="id_materia" class="form-select" required>
                        <option value=\"\">Seleccione la Materia...</option>
                        <?php foreach ($materias as $m): ?>
                            <option value="<?php echo $m['id_materia']; ?>"><?php echo htmlspecialchars($m['nombre_materia']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Grado y Sección Destino</label>
                    <select name="id_grado" class="form-select" required>
                        <option value="">Seleccione el Grado y Sección...</option>
                        <?php foreach ($grados as $g): ?>
                            <option value="<?php echo $g['id_grado']; ?>">
                                <?php echo htmlspecialchars($g['grado_nombre'] . " - Sección " . $g['seccion']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary" style="background-color: #1e2229; border:none;">Guardar Asignación</button>
            </div>
        </form>
    </div>
</div>

<script>
const idPersonalActivo = <?php echo json_encode($id_personal); ?>;

function verificarYAbrir(dia, idHorario) {
    if (!idPersonalActivo) {
        alert("Por favor, introduzca una cédula válida y presione 'Cargar Información' antes de asignar un horario.");
        return;
    }
    document.getElementById('modalDia').value = dia;
    document.getElementById('modalHorario').value = idHorario;
    var myModal = new bootstrap.Modal(document.getElementById('modalAsignar'));
    myModal.show();
}
</script>

<?php include_once 'layouts/footer.php'; ?>