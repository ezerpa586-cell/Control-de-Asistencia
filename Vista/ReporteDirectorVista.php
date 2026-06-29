<?php
  include_once 'layouts/header.php';
  include_once 'layouts/sidebard.php';

  $fecha_inicio = $fecha_inicio ?? '';
  $fecha_fin    = $fecha_fin ?? '';
  $historial    = $historial ?? [];
  $stats        = $stats ?? ['Presente' => 0, 'Ausente' => 0, 'Retraso' => 0];
?>

<div class="flex-grow-1 p-4">
    <div class="mb-4">
        <h3 class="fw-bold"><i class="bi bi-shield-lock-fill me-2 text-warning"></i> Reporte General del Director</h3>
        <p class="text-muted">Vista global de asistencias de todo el personal institucional.</p>
    </div>

    <form method="GET" action="../Controlador/ReporteDirectorControlador.php" class="row g-3 mb-4">
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Fecha Inicio</label>
            <input type="date" name="fecha_inicio" class="form-control" value="<?php echo htmlspecialchars($fecha_inicio); ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Fecha Fin</label>
            <input type="date" name="fecha_fin" class="form-control" value="<?php echo htmlspecialchars($fecha_fin); ?>">
        </div>
        <div class="col-md-4 d-flex align-items-end">
            <button type="submit" class="btn btn-warning fw-semibold me-2"><i class="bi bi-funnel"></i> Filtrar</button>
            <a href="../Controlador/ReporteDirectorControlador.php" class="btn btn-outline-secondary">Limpiar</a>
        </div>
    </form>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-success text-white">
                <div class="card-body text-center">
                    <h5 class="card-title">Presentes</h5>
                    <h2 class="mb-0"><?php echo $stats['Presente']; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-danger text-white">
                <div class="card-body text-center">
                    <h5 class="card-title">Ausentes</h5>
                    <h2 class="mb-0"><?php echo $stats['Ausente']; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-warning text-white">
                <div class="card-body text-center">
                    <h5 class="card-title">Retrasos</h5>
                    <h2 class="mb-0"><?php echo $stats['Retraso']; ?></h2>
                </div>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle bg-white border">
            <thead class="table-dark">
                <tr>
                    <th>Fecha</th>
                    <th>Personal</th>
                    <th>Tipo</th>
                    <th>Estado</th>
                    <th>Hora Entrada</th>
                    <th>Hora Salida</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($historial)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">No hay registros.</td></tr>
                <?php else: ?>
                    <?php foreach ($historial as $row): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['fecha']); ?></td>
                            <td><?php echo htmlspecialchars($row['nombre_completo']); ?></td>
                            <td><span class="badge bg-dark"><?php echo htmlspecialchars($row['tipo']); ?></span></td>
                            <td>
                                <?php if ($row['estado'] == 'Presente'): ?>
                                    <span class="badge bg-success">Presente</span>
                                <?php elseif ($row['estado'] == 'Ausente'): ?>
                                    <span class="badge bg-danger">Ausente</span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark"><?php echo htmlspecialchars($row['estado']); ?></span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($row['fecha_registro'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($row['hora_salida'] ?? '-'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include_once 'layouts/footer.php'; ?>
