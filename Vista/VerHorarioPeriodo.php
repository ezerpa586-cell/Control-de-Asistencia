<?php
  include_once 'layouts/header.php'; 
  include_once 'layouts/sidebard.php'; 

  $cedula      = $cedula ?? '';
  $id_periodo  = $id_periodo ?? '';
  $nombre_p    = $nombre_p ?? 'Periodo Académico';
  $docente_info = $docente_info ?? null;
  $bloques     = $bloques ?? [];
  $mapa        = $mapa ?? [];
  $dias        = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes'];
?>

<div class="container-fluid mt-4">
    <div class="card shadow border-0">
        <div class="card-header bg-white py-3 no-print">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="mb-0 text-primary">Consulta de Horario por Periodo</h4>
                <a href="../Controlador/GestionPeriodosControlador.php" class="btn btn-outline-secondary btn-sm">Volver</a>
            </div>
        </div>
        
        <div class="card-body">
            <?php if ($docente_info): ?>
                <div class="text-center mb-4">
                    <h2 class="fw-bold mb-1"><?php echo strtoupper($docente_info['nombre'] . " " . $docente_info['apellido']); ?></h2>
                    <h5 class="text-muted">C.I: <?php echo $cedula; ?> | Periodo: <?php echo $nombre_p; ?></h5>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered align-middle text-center" style="border: 2px solid #dee2e6;">
                        <thead class="table-dark">
                            <tr>
                                <th style="width: 12%;">BLOQUE</th>
                                <th style="width: 17.6%;">LUNES</th>
                                <th style="width: 17.6%;">MARTES</th>
                                <th style="width: 17.6%;">MIÉRCOLES</th>
                                <th style="width: 17.6%;">JUEVES</th>
                                <th style="width: 17.6%;">VIERNES</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($bloques as $b): ?>
                                <tr>
                                    <td class="bg-light fw-bold small">
                                        <?php echo date("H:i", strtotime($b['hora_entrada'])) . " - " . date("H:i", strtotime($b['hora_salida'])); ?>
                                    </td>
                                    <?php foreach ($dias as $dia): ?>
                                        <td style="height: 80px; vertical-align: middle;">
                                            <?php if (isset($mapa[$b['id_horario']][$dia])): 
                                                $data = $mapa[$b['id_horario']][$dia]; ?>
                                                <div class="p-2 border border-primary rounded shadow-sm" style="background-color: #eef6ff;">
                                                    <div class="fw-bold text-dark small" style="line-height: 1.1;"><?php echo $data['nombre_materia']; ?></div>
                                                    <div class="badge bg-primary mt-1" style="font-size: 0.75rem;">
                                                        <?php echo $data['grado_nombre'] . " " . $data['seccion']; ?>
                                                    </div>
                                                </div>
                                            <?php else: ?>
                                                <span class="text-muted opacity-50 small">--</span>
                                            <?php endif; ?>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 no-print text-end">
                    <button onclick="window.print()" class="btn btn-dark px-4 shadow">
                        <i class="bi bi-printer me-2"></i> Imprimir Reporte
                    </button>
                </div>

            <?php else: ?>
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle me-2"></i> No se encontraron registros para la cédula <strong><?php echo $cedula; ?></strong> en este periodo.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
    @media print {
        .no-print, .sidebar, .header, .navbar { display: none !important; }
        .container-fluid { width: 100% !important; margin: 0 !important; padding: 0 !important; }
        .card { border: none !important; }
        .table-dark { background-color: #212529 !important; color: white !important; -webkit-print-color-adjust: exact; }
        .badge { border: 1px solid #000 !important; color: #000 !important; }
    }
</style>

<?php include_once 'layouts/footer.php'; ?>
