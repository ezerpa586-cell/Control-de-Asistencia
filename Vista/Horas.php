<?php 
  include_once 'layouts/header.php'; 
  include_once 'layouts/sidebard.php'; 

  $reporte = $reporte ?? [];
?>

<div class="container py-4">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-dark text-white p-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-clock-history"></i> Reporte de Horas - <?= date('d/m/Y') ?></h5>
            <button class="btn btn-sm btn-light" data-bs-toggle="modal" data-bs-target="#modalMarcar">Marcar Entrada/Salida</button>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Empleado</th>
                            <th>Tipo</th>
                            <th>Entrada</th>
                            <th>Salida</th>
                            <th>Total Horas</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($reporte)): ?>
                            <tr><td colspan="5" class="text-center p-4">No hay registros de horas hoy.</td></tr>
                        <?php else: ?>
                            <?php foreach($reporte as $r): ?>
                            <tr>
                                <td><strong><?= $r['nombre_persona'] ?></strong></td>
                                <td><span class="badge bg-secondary"><?= $r['tipo'] ?></span></td>
                                <td><?= date('h:i A', strtotime($r['hora_entrada'])) ?></td>
                                <td><?= $r['hora_salida'] ? date('h:i A', strtotime($r['hora_salida'])) : '---' ?></td>
                                <td><?= $r['total_horas'] ? $r['total_horas']." hrs" : '<span class="text-warning">En curso</span>' ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php include_once 'layouts/footer.php'; ?>