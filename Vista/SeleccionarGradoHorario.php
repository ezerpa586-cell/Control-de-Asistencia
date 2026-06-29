<?php
  include_once 'layouts/header.php'; 
  include_once 'layouts/sidebard.php'; 

  $cedula      = $cedula ?? '';
  $id_periodo  = $id_periodo ?? '';
  $periodo_nom = $periodo_nom ?? '';
  $docente_nombre = $docente_nombre ?? '';
  $grados_asignados = $grados_asignados ?? [];
?>

<div class="flex-grow-1 p-4 d-flex align-items-center justify-content-center" style="min-height: 80vh;">
    <div class="col-md-7 col-lg-6">
        <div class="card shadow border-0 rounded-3">
            <div class="card-body p-5 text-center">
                
                <div class="mb-4 d-inline-block p-3 bg-light rounded-circle text-primary">
                    <i class="bi bi-mortarboard-fill" style="font-size: 2.5rem; color: #1e2229;"></i>
                </div>
                
                <h3 class="fw-bold text-dark mb-2" style="letter-spacing: -0.5px;">Seleccione el Año / Grado</h3>
                
                <p class="text-muted mb-4 small">
                    El docente <strong><?php echo htmlspecialchars($docente_nombre ?: $cedula); ?></strong> 
                    tiene bloques asignados para el periodo <span class="badge bg-secondary px-2 py-1"><?php echo htmlspecialchars($periodo_nom); ?></span>
                </p>
                
                <div class="list-group list-group-flush border rounded-3 overflow-hidden shadow-sm mt-3">
                    <?php if (!empty($grados_asignados)): 
                        foreach ($grados_asignados as $grado): ?>
                            <a href="../Controlador/VerHorarioDetalladoControlador.php?cedula=<?php echo urlencode($cedula); ?>&id_periodo=<?php echo urlencode($id_periodo); ?>&id_grado=<?php echo $grado['id_grado']; ?>&grado_nom=<?php echo urlencode($grado['grado_nombre'] . ' ' . $grado['seccion']); ?>&periodo_nom=<?php echo urlencode($periodo_nom); ?>" 
                               class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3 px-4 transition-all"
                               style="border-bottom: 1px solid #f1f1f1;">
                                
                                <div class="d-flex align-items-center">
                                    <div class="bg-success text-success bg-opacity-10 rounded px-2 py-1 me-3 small fw-bold">
                                        <?php echo htmlspecialchars($grado['seccion']); ?>
                                    </div>
                                    <span class="fw-semibold text-secondary" style="font-size: 15px;">
                                        <?php echo htmlspecialchars($grado['grado_nombre']); ?>
                                    </span>
                                </div>
                                
                                <i class="bi bi-chevron-right text-muted small"></i>
                            </a>
                        <?php endforeach; 
                    else: ?>
                        <div class="p-4 bg-light text-center">
                            <i class="bi bi-exclamation-triangle text-warning d-block mb-2" style="font-size: 1.5rem;"></i>
                            <span class="text-muted d-block small">Este docente no tiene materias ni bloques de horarios registrados en este período.</span>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mt-4 pt-2 text-start">
                    <a href="AsignarHorarios.php?cedula=<?php echo urlencode($cedula); ?>&id_periodo=<?php echo urlencode($id_periodo); ?>" class="btn btn-sm btn-light text-muted border">
                        <i class="bi bi-arrow-left me-1"></i> Regresar al Horario
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>

<style>
.list-group-item {
    transition: all 0.2s ease-in-out;
}
.list-group-item:hover {
    background-color: #f8f9fa !important;
    transform: translateX(4px);
}
</style>

<?php include_once 'layouts/footer.php'; ?>
