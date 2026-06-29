<?php
include_once 'layouts/header.php';
include_once 'layouts/sidebard.php';

$periodos = $periodos ?? [];
$status = $status ?? '';
$currentYear = date('Y');
?>

<main class="container-fluid px-4 py-3">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1"><i class="bi bi-calendar-range me-2"></i>Periodos Académicos</h3>
            <p class="text-muted small mb-0">Gestión de lapsos escolares del plantel.</p>
        </div>
    </div>

    <?php if ($status === 'success'): ?>
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm border-0" role="alert">
            <i class="bi bi-check-circle-fill fs-5"></i> Periodo académico creado exitosamente.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($status === 'updated'): ?>
        <div class="alert alert-info alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm border-0" role="alert">
            <i class="bi bi-pencil-square fs-5"></i> Periodo académico actualizado correctamente.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($status === 'deleted'): ?>
        <div class="alert alert-warning alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm border-0" role="alert">
            <i class="bi bi-trash fs-5"></i> Periodo académico eliminado.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($status === 'formato_invalido'): ?>
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm border-0" role="alert">
            <i class="bi bi-exclamation-triangle-fill fs-5"></i> Formato inválido. Use el formato <strong>AAAA - AAAA</strong> (ej: <?php echo $currentYear; ?> - <?php echo $currentYear + 1; ?>).
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($status === 'fechas_invalidas'): ?>
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm border-0" role="alert">
            <i class="bi bi-exclamation-triangle-fill fs-5"></i> La fecha de fin debe ser posterior a la fecha de inicio.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($status === 'duplicado'): ?>
        <div class="alert alert-warning alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm border-0" role="alert">
            <i class="bi bi-exclamation-triangle-fill fs-5"></i> Ya existe un periodo con ese nombre.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($status === 'periodo_pasado'): ?>
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm border-0" role="alert">
            <i class="bi bi-exclamation-triangle-fill fs-5"></i> No se pueden registrar periodos en años pasados. El año de inicio debe ser <?php echo $currentYear; ?> o posterior.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($status === 'incompleto'): ?>
        <div class="alert alert-warning alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm border-0" role="alert">
            <i class="bi bi-exclamation-triangle-fill fs-5"></i> Complete todos los campos requeridos.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($status === 'error'): ?>
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm border-0" role="alert">
            <i class="bi bi-x-circle-fill fs-5"></i> Ocurrió un error al procesar la solicitud.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($status === 'csrf'): ?>
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm border-0" role="alert">
            <i class="bi bi-shield-exclamation-fill fs-5"></i> Error de seguridad: Token inválido. Intente nuevamente.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if ($status === 'pendiente_activo'): ?>
    <div class="modal fade" id="confirmarPeriodoModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-warning text-dark py-3 border-0">
                    <h5 class="modal-title fw-bold"><i class="bi bi-exclamation-triangle-fill me-2"></i>Periodo Activo Detectado</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="mb-3 fs-6">
                        Actualmente el periodo <strong><?= htmlspecialchars($_GET['periodo'] ?? '') ?></strong> está activo.
                    </p>
                    <div class="alert alert-warning border-0 d-flex align-items-start gap-2 mb-0">
                        <i class="bi bi-info-circle-fill fs-5 mt-1"></i>
                        <span>Si crea un nuevo periodo, el periodo actual se <strong>inhabilitará automáticamente</strong> y <strong>no podrá ser reactivado</strong> después. ¿Está seguro de continuar?</span>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top-0">
                    <form action="../Controlador/GestionPeriodosControlador.php?accion=crear" method="POST">
                        <?php echo campoCSRF(); ?>
                        <input type="hidden" name="periodo_nombre" value="<?= htmlspecialchars($_SESSION['pendiente_periodo']['periodo_nombre'] ?? '') ?>">
                        <input type="hidden" name="fecha_inicio" value="<?= htmlspecialchars($_SESSION['pendiente_periodo']['fecha_inicio'] ?? '') ?>">
                        <input type="hidden" name="fecha_fin" value="<?= htmlspecialchars($_SESSION['pendiente_periodo']['fecha_fin'] ?? '') ?>">
                        <input type="hidden" name="confirmar" value="1">
                        <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-warning px-4 fw-medium text-dark">Sí, crear nuevo periodo</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>document.addEventListener('DOMContentLoaded', function() { new bootstrap.Modal(document.getElementById('confirmarPeriodoModal')).show(); });</script>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-dark text-white py-3 border-0">
                    <h5 class="mb-0 fw-semibold"><i class="bi bi-plus-circle me-2"></i>Nuevo Periodo</h5>
                </div>
                <div class="card-body p-4">
                    <form action="../Controlador/GestionPeriodosControlador.php?accion=crear" method="POST" id="formPeriodo">
                        <?php echo campoCSRF(); ?>
                        <div class="mb-3">
                            <label class="form-label fw-medium small text-secondary">Nombre del Periodo</label>
                            <div class="input-group">
                                <input type="text" name="periodo_nombre" id="periodo_nombre" class="form-control" placeholder="<?php echo $currentYear; ?> - <?php echo $currentYear + 1; ?>" pattern="\d{4} - \d{4}" title="Formato: AAAA - AAAA (ej: <?php echo $currentYear; ?> - <?php echo $currentYear + 1; ?>)" required>
                                <span class="input-group-text bg-light text-muted small"><i class="bi bi-question-circle" title="Formato: AAAA - AAAA"></i></span>
                            </div>
                            <div class="form-text small">Escriba el año de inicio y el segundo año se completa automáticamente.</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-medium small text-secondary">Fecha de Inicio</label>
                            <input type="date" name="fecha_inicio" id="fecha_inicio" class="form-control" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-medium small text-secondary">Fecha de Finalización</label>
                            <input type="date" name="fecha_fin" id="fecha_fin" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-danger w-100 py-2 fw-semibold shadow-sm">
                            <i class="bi bi-check-circle me-1"></i> Registrar Periodo
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-dark text-white py-3 d-flex justify-content-between align-items-center border-0">
                    <h5 class="mb-0 fw-semibold"><i class="bi bi-list-columns me-2"></i>Historial de Periodos</h5>
                    <span class="badge bg-light text-dark px-3 py-2 rounded-pill fw-semibold"><?php echo count($periodos); ?> registro(s)</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-secondary">
                            <tr>
                                <th class="ps-4">Periodo Escolar</th>
                                <th>Inicio</th>
                                <th>Fin</th>
                                <th class="text-end pe-4">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($periodos)): ?>
                                <?php foreach ($periodos as $p): ?>
                                    <tr>
                                        <td class="ps-4 fw-semibold">
                                            <i class="bi bi-calendar3 me-2 text-danger"></i>
                                            Año Escolar <?php echo htmlspecialchars($p['nombre_periodo']); ?>
                                        </td>
                                        <td><span class="badge bg-light text-dark border px-3 py-2 fw-normal"><?php echo date('d/m/Y', strtotime($p['fecha_inicio'])); ?></span></td>
                                        <td><span class="badge bg-light text-dark border px-3 py-2 fw-normal"><?php echo date('d/m/Y', strtotime($p['fecha_fin'])); ?></span></td>
                                        <td class="text-end pe-4">
                                            <button class="btn btn-outline-dark btn-sm px-3 rounded-2" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $p['id_periodo']; ?>">
                                                <i class="bi bi-pencil-square me-1"></i>Editar
                                            </button>
                                        </td>
                                    </tr>

                                    <div class="modal fade" id="editModal<?php echo $p['id_periodo']; ?>" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <form action="../Controlador/GestionPeriodosControlador.php?accion=editar" method="POST" class="w-100">
                                                <?php echo campoCSRF(); ?>
                                                <input type="hidden" name="id_periodo" value="<?php echo $p['id_periodo']; ?>">
                                                <div class="modal-content border-0 shadow">
                                                    <div class="modal-header bg-dark text-white py-3">
                                                        <h5 class="modal-title text-white fw-semibold"><i class="bi bi-pencil-square me-2"></i>Modificar Periodo</h5>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body p-4">
                                                        <div class="mb-3">
                                                            <label class="form-label fw-medium small text-secondary">Nombre del Periodo</label>
                                                            <input type="text" name="periodo_nombre" class="form-control" value="<?php echo htmlspecialchars($p['nombre_periodo']); ?>" pattern="\d{4} - \d{4}" title="Formato: AAAA - AAAA" required>
                                                        </div>
                                                        <div class="row g-3">
                                                            <div class="col-md-6">
                                                                <label class="form-label fw-medium small text-secondary">Fecha Inicio</label>
                                                                <input type="date" name="fecha_inicio" class="form-control" value="<?php echo $p['fecha_inicio']; ?>" required>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label class="form-label fw-medium small text-secondary">Fecha Fin</label>
                                                                <input type="date" name="fecha_fin" class="form-control" value="<?php echo $p['fecha_fin']; ?>" required>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer bg-light border-top-0">
                                                        <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal">Cancelar</button>
                                                        <button type="submit" class="btn btn-warning px-4 fw-medium text-dark">Guardar Cambios</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>

                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-5">
                                        <i class="bi bi-calendar-x d-block fs-1 mb-3"></i>
                                        <p class="mb-0 fw-medium">No hay periodos académicos registrados.</p>
                                        <small>Utilice el formulario de la izquierda para crear el primer periodo.</small>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const periodoInput = document.getElementById('periodo_nombre');
    if (periodoInput) {
        periodoInput.addEventListener('input', function() {
            let val = this.value.replace(/\s/g, '');
            if (/^\d{4}$/.test(val)) {
                let year = parseInt(val);
                this.value = year + ' - ' + (year + 1);
            }
        });
    }
});
</script>

<?php include_once 'layouts/footer.php'; ?>
