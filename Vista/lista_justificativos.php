<?php 
  include_once 'layouts/header.php'; 
  include_once 'layouts/sidebard.php'; 

  $fecha_inicio  = $fecha_inicio ?? null;
  $fecha_fin     = $fecha_fin ?? null;
  $tipo_reg      = $tipo_registro ?? null;
  $busqueda      = $busqueda ?? null;
  $lista_justificativos = $lista_justificativos ?? [];
  $lista = $lista_justificativos;
  $total_mes = $total_mes ?? 0;
  $faltas = $faltas ?? 0;
  $retrasos = $retrasos ?? 0;
  $es_director = $es_director ?? false;
  $notif_count = $notif_count ?? 0;
  $notificaciones = $notificaciones ?? [];
  $mostrar_notif = $mostrar_notif ?? '';
?>

<style>
.btn-primary {
    background-color: #ca1010 !important;
    border-color: #ff0000 !important;
    color: #ffffff !important;
}
.btn-primary:hover {
    background-color: #850505 !important;
    border-color: #f30e0e !important;
}
.filter-box {
    background-color: #f8f9fa;
    border-radius: 8px;
    padding: 15px;
    border: 1px solid #e3e6f0;
}
.notif-badge {
    position: absolute;
    top: -6px;
    right: -6px;
    font-size: 0.65rem;
    padding: 0.2em 0.45em;
    min-width: 18px;
}
.notif-dropdown {
    max-height: 400px;
    overflow-y: auto;
}
.notif-item.unread {
    background-color: #f0f7ff;
    border-left: 3px solid #ca1010;
}
.notif-item .btn-sm {
    line-height: 1;
}
</style>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-file-earmark-medical text-danger"></i> Reporte e Historial de Justificativos</h2>
        <div class="d-flex align-items-center gap-2">
            <?php if ($es_director): ?>
                <div class="position-relative me-2" id="notifContainer">
                    <button class="btn btn-outline-dark position-relative" type="button" id="notifBell" data-bs-toggle="modal" data-bs-target="#notifModal">
                        <i class="bi bi-bell fs-5"></i>
                        <span class="badge rounded-pill bg-danger notif-badge <?= $notif_count == 0 ? 'd-none' : '' ?>" id="notifBadge"><?= $notif_count ?></span>
                    </button>
                </div>
            <?php endif; ?>
            <a href="../Vista/Justificativos.php" class="btn btn-dark me-2">
                <i class="bi bi-plus-circle me-1"></i> Registrar Justificativo
            </a>
            <?php if ($fecha_inicio && $fecha_fin): ?>
                <a href="../Controlador/JustificativoController.php?accion=descargar_pdf_justificativos&fecha_inicio=<?= $fecha_inicio ?>&fecha_fin=<?= $fecha_fin ?>&tipo_registro=<?= $tipo_reg ?>&busqueda=<?= $busqueda ?>" 
                   target="_blank" 
                   class="btn btn-danger me-2">
                    <i class="bi bi-file-earmark-pdf"></i> Exportar PDF
                </a>
            <?php endif; ?>
            <a href="../Controlador/ListaJustificativosControlador.php" class="btn btn-outline-secondary">Limpiar Filtros</a>
        </div>
    </div>

    <?php if (isset($_GET['status'])): ?>
        <div class="alert alert-<?= $_GET['status'] === 'aprobado' ? 'success' : 'danger' ?> alert-dismissible fade show" role="alert">
            <i class="bi bi-<?= $_GET['status'] === 'aprobado' ? 'check-circle' : 'exclamation-triangle' ?> me-2"></i>
            <strong>Justificativo <?= $_GET['status'] === 'aprobado' ? 'aprobado' : 'rechazado' ?> exitosamente.</strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="filter-box mb-4">
        <form action="../Controlador/ListaJustificativosControlador.php" method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-bold text-muted">Fecha Inicio</label>
                <input type="date" name="fecha_inicio" class="form-control" value="<?= $fecha_inicio ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold text-muted">Fecha Fin</label>
                <input type="date" name="fecha_fin" class="form-control" value="<?= $fecha_fin ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold text-muted">Tipo de Justificación</label>
                <select name="tipo_registro" class="form-select">
                    <option value="">Todas las solicitudes</option>
                    <option value="FALTA" <?= $tipo_reg == 'FALTA' ? 'selected' : '' ?>>Justificativo por Inasistencia (Falta)</option>
                    <option value="RETRASO" <?= $tipo_reg == 'RETRASO' ? 'selected' : '' ?>>Justificativo por Retraso</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-funnel-fill"></i> Filtrar</button>
            </div>
            <div class="col-md-12 mt-2">
                <input type="text" name="busqueda" class="form-control" placeholder="Buscar por cédula o nombre de la persona..." value="<?= $busqueda ?>">
            </div>
        </form>
    </div>

    <div class="row mb-4 text-center">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-dark text-white py-3">
                <p class="mb-0">Total del Mes Actual</p>
                <h2 class="fw-bold"><?= $total_mes ?></h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-danger text-white py-3">
                <p class="mb-0">Por Inasistencias (Faltas)</p>
                <h2 class="fw-bold"><?= $faltas ?></h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-warning text-dark py-3">
                <p class="mb-0">Por Retrasos</p>
                <h2 class="fw-bold"><?= $retrasos ?></h2>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th class="ps-3">Fecha Emisión</th>
                        <th>Cédula</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Cargo / Área</th>
                        <th>Motivo / Justificación</th>
                        <th>Tipo Aplicado</th>
                        <th>Estado</th>
                        <th class="text-center pe-3">Documento Adjunto</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($lista) > 0): ?>
                        <?php foreach($lista as $j): ?>
                            <?php
                                $estado = $j['estado'] ?? 'pendiente';
                                $badge_estado = match($estado) {
                                    'aprobado' => 'bg-success',
                                    'reprobado' => 'bg-danger',
                                    default => 'bg-warning text-dark'
                                };
                                $label_estado = match($estado) {
                                    'aprobado' => 'APROBADO',
                                    'reprobado' => 'RECHAZADO',
                                    default => 'PENDIENTE'
                                };
                            ?>
                            <tr>
                                <td class="ps-3"><strong><?= date("d/m/Y h:i A", strtotime($j['fecha_registro'])) ?></strong></td>
                                <td><span class="text-muted"><?= htmlspecialchars($j['cedula']) ?></span></td>
                                <td><strong><?= htmlspecialchars($j['nombre']) ?></strong></td>
                                <td><strong><?= htmlspecialchars($j['apellido']) ?></strong></td>
                                <td>
                                    <span class="badge bg-light text-dark border text-uppercase">
                                        <?= str_replace('_', ' ', $j['tipo_personal']) ?>
                                    </span>
                                </td>
                                <td><span class="text-wrap d-block" style="max-width: 320px;"><?= htmlspecialchars($j['causa']) ?></span></td>
                                <td>
                                    <?php $isRetraso = (strtoupper($j['tipo_registro']) == 'RETRASO'); ?>
                                    <span class="badge bg-<?= $isRetraso ? 'warning text-dark' : 'danger' ?>">
                                        <?= $isRetraso ? 'RETRASO' : 'INASISTENCIA' ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge <?= $badge_estado ?>"><?= $label_estado ?></span>
                                    <?php if ($es_director && $estado === 'pendiente'): ?>
                                        <div class="mt-1 d-flex gap-1">
                                            <a href="../Controlador/JustificativoController.php?action=aprobar&id=<?= $j['id'] ?>" class="btn btn-sm btn-success" onclick="return confirm('¿Aprobar este justificativo?')">
                                                <i class="bi bi-check-lg"></i>
                                            </a>
                                            <a href="../Controlador/JustificativoController.php?action=reprobar&id=<?= $j['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Rechazar este justificativo?')">
                                                <i class="bi bi-x-lg"></i>
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center pe-3">
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="../Vista/justificativos/<?= $j['archivo_adjunto'] ?>" target="_blank" class="btn btn-sm btn-danger shadow-sm">
                                            <i class="bi bi-eye"></i> Ver Constancia
                                        </a>
                                        <?php if ($es_director && $estado === 'aprobado'): ?>
                                            <button type="button" class="btn btn-sm btn-outline-dark shadow-sm reposo-btn" data-id="<?= $j['id'] ?>" data-nombre="<?= htmlspecialchars($j['nombre'] . ' ' . $j['apellido']) ?>" data-fechanow="<?= date('Y-m-d') ?>" title="Agregar tiempo de reposo">
                                                <i class="bi bi-clock"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted py-5 fs-6">
                                <i class="bi bi-info-circle d-block mb-2 fs-4"></i> No se encontraron justificativos registrados con los filtros seleccionados.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="reposoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title"><i class="bi bi-clock me-2"></i> Tiempo de Reposo</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="reposoForm">
                <div class="modal-body">
                    <input type="hidden" name="id" id="reposo-id">
                    <p class="mb-3">Personal: <strong id="reposo-nombre"></strong></p>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Fecha de inicio del reposo</label>
                        <input type="date" class="form-control" id="reposo-fecha-inicio" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Fecha fin del reposo</label>
                        <input type="date" class="form-control" name="fecha_fin" id="reposo-fecha-fin" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success"><i class="bi bi-check-lg me-1"></i> Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php if ($es_director): ?>
<div class="modal fade" id="notifModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title"><i class="bi bi-bell me-2"></i> Notificaciones</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0 notif-dropdown">
                <?php if (count($notificaciones) > 0): ?>
                    <?php foreach ($notificaciones as $n): ?>
                        <?php $estado = $n['estado'] ?? 'pendiente'; ?>
                        <div class="notif-item p-3 border-bottom <?= !$n['leido'] ? 'unread' : '' ?>" data-notif-id="<?= $n['id'] ?>">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p class="mb-1 fw-semibold"><?= htmlspecialchars($n['mensaje']) ?></p>
                                    <small class="text-muted"><?= date("d/m/Y h:i A", strtotime($n['fecha_creacion'])) ?></small>
                                    <span class="badge ms-2 <?= match($estado) { 'aprobado' => 'bg-success', 'reprobado' => 'bg-danger', default => 'bg-warning text-dark' } ?>">
                                        <?= match($estado) { 'aprobado' => 'APROBADO', 'reprobado' => 'RECHAZADO', default => 'PENDIENTE' } ?>
                                    </span>
                                </div>
                                <div class="d-flex gap-1">
                                    <?php if ($estado === 'pendiente'): ?>
                                        <a href="../Controlador/JustificativoController.php?action=aprobar&id=<?= $n['id_justificativo'] ?>&from=notificaciones" class="btn btn-sm btn-success" title="Aprobar">
                                            <i class="bi bi-check-lg"></i>
                                        </a>
                                        <a href="../Controlador/JustificativoController.php?action=reprobar&id=<?= $n['id_justificativo'] ?>&from=notificaciones" class="btn btn-sm btn-danger" title="Rechazar">
                                            <i class="bi bi-x-lg"></i>
                                        </a>
                                    <?php endif; ?>
                                    <?php if (!$n['leido']): ?>
                                        <button class="btn btn-sm btn-outline-secondary marcar-leida" data-id="<?= $n['id'] ?>" title="Marcar como leída">
                                            <i class="bi bi-check2"></i>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center text-muted py-5">
                        <i class="bi bi-bell-slash d-block mb-2 fs-2"></i>
                        No hay notificaciones pendientes.
                    </div>
                <?php endif; ?>
            </div>
            <?php if (count($notificaciones) > 0): ?>
                <div class="modal-footer">
                    <a href="../Controlador/JustificativoController.php?action=marcar_todas_leidas" class="btn btn-sm btn-secondary">Marcar todas como leídas</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.reposo-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.dataset.id;
        const nombre = this.dataset.nombre;
        const fechaNow = this.dataset.fechanow;
        document.getElementById('reposo-id').value = id;
        document.getElementById('reposo-nombre').textContent = nombre;
        document.getElementById('reposo-fecha-inicio').value = fechaNow;
        document.getElementById('reposo-fecha-fin').value = '';
        new bootstrap.Modal(document.getElementById('reposoModal')).show();
    });
});

document.getElementById('reposoForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    fetch('../Controlador/JustificativoController.php?action=set_reposo', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            bootstrap.Modal.getInstance(document.getElementById('reposoModal')).hide();
            location.reload();
        } else {
            alert('Error al guardar la fecha de reposo');
        }
    });
});

document.querySelectorAll('.marcar-leida').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.dataset.id;
        const item = this.closest('.notif-item');
        fetch('../Controlador/JustificativoController.php?action=marcar_leida&id=' + id)
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    item.classList.remove('unread');
                    this.remove();
                    actualizarContadorNotif();
                }
            });
    });
});

function actualizarContadorNotif() {
    fetch('../Controlador/JustificativoController.php?action=contar_notificaciones')
        .then(r => r.json())
        .then(data => {
            const badge = document.getElementById('notifBadge');
            if (data.total > 0) {
                badge.textContent = data.total;
                badge.classList.remove('d-none');
            } else {
                badge.classList.add('d-none');
            }
        });
}

setInterval(actualizarContadorNotif, 15000);

<?php if ($mostrar_notif === 'notificaciones'): ?>
document.addEventListener('DOMContentLoaded', function() {
    var modal = new bootstrap.Modal(document.getElementById('notifModal'));
    modal.show();
});
<?php endif; ?>
</script>
<?php endif; ?>

<?php include_once 'layouts/footer.php'; ?>
