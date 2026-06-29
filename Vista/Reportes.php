<?php 
  include_once 'layouts/header.php'; 
  include_once 'layouts/sidebard.php'; 

  $fecha_inicio = $fecha_inicio ?? null;
  $fecha_fin    = $fecha_fin ?? null;
  $cargo        = $cargo ?? null;
  $estado       = $estado ?? null;
  $busqueda     = $busqueda ?? null;
  $historial    = $historial ?? [];
  $stats        = $stats ?? [];
?>

<style>
/* Paleta de colores institucional corregida */
.btn-primary {
    background-color: #ca1010 !important;
    border-color: #ff0000 !important;
    color: #ffffff !important; /* Texto blanco para mejor contraste */
}
.btn-primary:hover {
    background-color: #850505 !important;
    border-color: #f30e0e !important;
}

/* Estilos para una barra de filtros más limpia */
.filter-box {
    background-color: #f8f9fa;
    border-radius: 8px;
    padding: 15px;
    border: 1px solid #e3e6f0;
}
</style>

<div class="container py-4">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-graph-up-arrow text-danger"></i> Reportes Avanzados de Asistencia</h2>
        <div>
            <?php if ($fecha_inicio && $fecha_fin): ?>
                <a href="../Controlador/ReporteController.php?accion=descargar_pdf&fecha_inicio=<?= $fecha_inicio ?>&fecha_fin=<?= $fecha_fin ?>&cargo=<?= $cargo ?>&estado=<?= $estado ?>&busqueda=<?= $busqueda ?>" 
                   target="_blank" 
                   class="btn btn-danger me-2">
                    <i class="bi bi-file-earmark-pdf"></i> Exportar PDF
                </a>
            <?php endif; ?>
            <a href="../Controlador/ReportesControlador.php" class="btn btn-outline-secondary">Limpiar Filtros</a>
        </div>
    </div>

    <div class="filter-box mb-4">
        <form action="../Controlador/ReportesControlador.php" method="GET" class="row g-3 align-items-end">
            
            <input type="hidden" name="filtrado" value="true">

            <div class="col-md-3">
                <label class="form-label small fw-bold text-muted">Fecha Inicio</label>
                <input type="date" name="fecha_inicio" class="form-control" value="<?= $fecha_inicio ?>" required>
            </div>
            
            <div class="col-md-3">
                <label class="form-label small fw-bold text-muted">Fecha Fin</label>
                <input type="date" name="fecha_fin" class="form-control" value="<?= $fecha_fin ?>" required>
            </div>

            <div class="col-md-2">
                <label class="form-label small fw-bold text-muted">Filtrar por Cargo</label>
                <select name="cargo" class="form-select">
                    <option value="">Todos los cargos</option>
                    <option value="Docente" <?= $cargo == 'Docente' ? 'selected' : '' ?>>Docente</option>
                    <option value="Administrativo" <?= $cargo == 'Administrativo' ? 'selected' : '' ?>>Administrativo</option>
                    <option value="Obrero" <?= $cargo == 'Obrero' ? 'selected' : '' ?>>Obrero</option>
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label small fw-bold text-muted">Estado de Asistencia</label>
                <select name="estado" class="form-select">
                    <option value="">Todos los estados</option>
                    <option value="Presente" <?= $estado == 'Presente' ? 'selected' : '' ?>>Presente</option>
                    <option value="Ausente" <?= $estado == 'Ausente' ? 'selected' : '' ?>>Ausente</option>
                    <option value="Retraso" <?= $estado == 'Retraso' ? 'selected' : '' ?>>Retraso</option>
                    <option value="Justificado" <?= $estado == 'Justificado' ? 'selected' : '' ?>>Justificado</option>
                </select>
            </div>

            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-funnel-fill"></i> Filtrar</button>
            </div>

            <div class="col-md-10 mt-2">
                <input type="text" name="busqueda" class="form-control" placeholder="Buscar por nombre o cédula del personal..." value="<?= $busqueda ?>">
            </div>
            <div class="col-md-2 mt-2">
                <button type="submit" class="btn btn-dark w-100"><i class="bi bi-search"></i> Buscar</button>
            </div>
        </form>
    </div>

    <div class="row mb-4 text-center">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-success text-white py-3">
                <p class="mb-0">Presentes del Periodo</p>
                <h2 class="fw-bold"><?= $stats['Presente'] ?? 0 ?></h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-danger text-white py-3">
                <p class="mb-0">Ausentes del Periodo</p>
                <h2 class="fw-bold"><?= $stats['Ausente'] ?? 0 ?></h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-warning text-dark py-3">
                <p class="mb-0">Retrasos del Periodo</p>
                <h2 class="fw-bold"><?= $stats['Retraso'] ?? 0 ?></h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-info text-white py-3">
                <p class="mb-0">Justificados del Periodo</p>
                <h2 class="fw-bold"><?= $stats['Justificado'] ?? 0 ?></h2>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Fecha</th>
                        <th>Cédula</th> <th>Nombre Completo</th>
                        <th>Cargo</th>
                        <th>Hora Entrada</th> <th>Hora Salida</th> <th>Estado</th>
                        <th>Observación</th> </tr>
                </thead>
                <tbody>
                    <?php if(empty($historial)): ?>
                        <tr><td colspan="8" class="text-center py-4 text-muted">No hay registros con los filtros seleccionados.</td></tr>
                    <?php else: ?>
                        <?php foreach($historial as $h): ?>
                        <tr>
                            <td><?= date('d/m/Y', strtotime($h['fecha'])) ?></td>
                            <td><span class="text-muted"><?= $h['cedula'] ?? 'N/P' ?></span></td>
                            <td><strong><?= $h['nombre_completo'] ?></strong></td>
                            <td><span class="badge bg-light text-dark border"><?= $h['tipo'] ?></span></td>
                            <td><?= !empty($h['hora_entrada']) ? date('h:i A', strtotime($h['hora_entrada'])) : '--:--' ?></td>
                            <td><?= !empty($h['hora_salida']) ? date('h:i A', strtotime($h['hora_salida'])) : '--:--' ?></td>
                            <td>
                                <?php 
                                    // Asignación dinámica de colores según el estado
                                    $color = 'secondary';
                                    if ($h['estado'] == 'Presente') $color = 'success';
                                    if ($h['estado'] == 'Retraso') $color = 'warning';
                                    if ($h['estado'] == 'Ausente') $color = 'danger';
                                    if ($h['estado'] == 'Justificado') $color = 'info';
                                ?>
                                <span class="badge bg-<?= $color ?>"><?= $h['estado'] ?></span>
                            </td>
                            <td>
                                <small class="text-muted">
                                    <?= $h['observacion'] ?? ($h['estado'] == 'Retraso' ? 'Retraso detectado' : 'Sin observaciones') ?>
                                </small>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include_once 'layouts/footer.php'; ?>