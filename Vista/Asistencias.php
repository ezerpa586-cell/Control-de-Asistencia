<?php 
// Vista/Asistencias.php
include_once 'layouts/header.php'; 
include_once 'layouts/sidebard.php'; 

// NOTA MVC: La variable $personalHoy ahora es procesada e inyectada por AsistenciasControlador.php
$personalHoy = $personalHoy ?? [];
$status = $status ?? '';
?>

<div class="container mt-4">
    <?php if ($status === 'success'): ?>
        <div class="alert alert-success small"><i class="bi bi-check-circle-fill me-1"></i> Asistencia registrada exitosamente.</div>
    <?php elseif ($status === 'not_found'): ?>
        <div class="alert alert-danger small"><i class="bi bi-exclamation-triangle-fill me-1"></i> Cédula no encontrada en el sistema.</div>
    <?php elseif ($status === 'deleted'): ?>
        <div class="alert alert-success small"><i class="bi bi-check-circle-fill me-1"></i> Registro eliminado correctamente.</div>
    <?php elseif ($status === 'error'): ?>
        <div class="alert alert-danger small"><i class="bi bi-x-circle-fill me-1"></i> Error al procesar la solicitud.</div>
    <?php endif; ?>

    <div class="d-flex justify-content-end mb-3">
        <button class="btn btn-dark fw-medium shadow-sm" data-bs-toggle="modal" data-bs-target="#modalRegistrarAsistencia">
            <i class="bi bi-plus-circle me-1"></i> Registrar Asistencia
        </button>
    </div>

    <div class="card shadow border-0 rounded-3">
        <div class="card-header bg-dark text-white py-3" style="background-color: #1e2229 !important;">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0 text-white fw-bold">
                    <i class="bi bi-calendar-check me-2"></i> Personal Registrado Hoy (<?= date('d/m/Y') ?>)
                </h5>
                <span class="badge bg-danger px-3 py-2 rounded-pill fw-bold">Nómina Activa</span>
            </div>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
            <thead class="table-light text-secondary uppercase small fw-bold">
                <tr>
                    <th class="ps-3">Nombre Completo</th>
                    <th>Cédula</th>
                    <th>Cargo / Área</th>
                    <th>Hora Entrada</th>
                    <th>Hora Salida</th>
                    <th class="text-center">Estado</th>
                    <th class="text-end pe-3">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($personalHoy)): ?>
                    <?php foreach ($personalHoy as $p): ?>
                        <tr>
                            <td class="ps-3 fw-semibold text-dark">
                                <i class="bi bi-person-circle text-muted me-2"></i><?= htmlspecialchars($p['nombre_completo']) ?>
                            </td>
                            <td><span class="badge bg-light text-dark border px-2.5 py-1.5 fw-normal"><?= htmlspecialchars($p['cedula_persona']) ?></span></td>
                            <td>
                                <span class="badge bg-dark">
                                    <?= htmlspecialchars($p['tipo']) ?>
                                </span>
                            </td>
                            <td class="text-success fw-medium"><i class="bi bi-clock me-1"></i><?= htmlspecialchars($p['hora_registro']) ?></td>
                            <td class="text-danger fw-medium">
                                <i class="bi bi-clock-history me-1"></i><?= $p['hora_salida'] ? htmlspecialchars($p['hora_salida']) : '<span class="text-muted small italic">Sin registrar</span>' ?>
                            </td>
                            
                            <td class="text-center">
                                <?php 
                                    $esRetraso = (strpos($p['estado'], 'Retraso') !== false);
                                    $esJustificado = (strpos($p['estado'], 'Justificado') !== false);
                                    $badgeClass = $esJustificado ? 'bg-info text-dark'
                                                : ($esRetraso ? 'bg-warning text-dark'
                                                : 'bg-success'); 
                                ?>
                                <span class="badge <?= $badgeClass ?> px-3 py-1.5 rounded-pill fw-bold"><?= htmlspecialchars($p['estado']) ?></span>
                            </td>
                            
                            <td class="text-end pe-3">
                                <?php if ($p['id_asistencia']): ?>
                                <a href="../Controlador/AsistController.php?accion=eliminar&id=<?= urlencode($p['id_asistencia']); ?>" 
                                   class="btn btn-outline-danger btn-sm px-2.5 rounded-circle"
                                   onclick="return confirm('¿Seguro que desea eliminar este registro de asistencia?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            <i class="bi bi-info-circle d-block fs-4 mb-2"></i> No hay personal registrado hoy.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="modalRegistrarAsistencia" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="../Controlador/procesar_asistencia.php">
                <input type="hidden" name="origen" value="admin">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title"><i class="bi bi-pencil-square me-2"></i> Registrar Asistencia</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label class="form-label fw-semibold text-secondary">Cédula del Trabajador</label>
                    <input type="text" name="cedula" class="form-control form-control-lg text-center" placeholder="Ej: 12345678" maxlength="8" oninput="this.value=this.value.replace(/[^0-9]/g,'')" autofocus required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-dark fw-medium"><i class="bi bi-check-lg me-1"></i> Registrar</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php include_once 'layouts/footer.php'; ?>