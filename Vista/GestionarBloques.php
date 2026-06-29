<?php
// Vista/GestionarBloques.php
include_once 'layouts/header.php'; 
include_once 'layouts/sidebard.php'; 

$bloques = $bloques ?? [];
$status = $status ?? '';
?>

<div class="container mt-5">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-dark text-white p-3 d-flex justify-content-between align-items-center" style="background-color: #1e2229 !important;">
            <h5 class="mb-0 fw-bold">
                <i class="bi bi-clock-history me-2"></i> Configuración de Bloques Horarios Institucionales
            </h5>
            <span class="badge bg-secondary px-3 py-2 rounded-pill">Módulo de Gestión</span>
        </div>
        <div class="card-body p-4">
            
            <p class="text-muted small mb-4">
                <i class="bi bi-info-circle me-1"></i> Modifique las horas de inicio y fin de cada bloque académico. Al presionar <strong>"Guardar Cambios Masivos"</strong> se actualizará la planificación general de la institución de manera inmediata.
            </p>

            <?php if ($status === 'success'): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> ¡Bloques horarios actualizados exitosamente en la base de datos!
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if ($status === 'error'): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> Error: No se pudieron aplicar los cambios. Verifique los formatos de hora.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if ($status === 'csrf'): ?>
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm border-0" role="alert">
                    <i class="bi bi-shield-exclamation-fill fs-5"></i> Error de seguridad: Token inválido. Intente nuevamente.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form action="../Controlador/GestionarBloquesControlador.php?accion=actualizar_masivo" method="POST">
                <?php echo campoCSRF(); ?>
                <div class="table-responsive text-center">
                    <table class="table table-hover table-bordered align-middle">
                        <thead class="table-dark" style="background-color: #212529;">
                            <tr>
                                <th style="width: 15%;">Bloque Académico</th>
                                <th style="width: 35%;">Hora de Entrada (Inicio)</th>
                                <th style="width: 35%;">Hora de Salida (Término)</th>
                                <th style="width: 15%;">Estado del Registro</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($bloques)): ?>
                                <?php foreach ($bloques as $bl): ?>
                                    <tr>
                                        <td class="fw-bold text-secondary">
                                            N° <?php echo htmlspecialchars($bl['id_horario']); ?>
                                            <input type="hidden" name="ids[]" value="<?php echo htmlspecialchars($bl['id_horario']); ?>">
                                        </td>
                                        <td>
                                            <input type="time" name="entradas[]" class="form-control text-center mx-auto" style="max-width: 180px;" value="<?php echo htmlspecialchars($bl['hora_entrada']); ?>" required>
                                        </td>
                                        <td>
                                            <input type="time" name="salidas[]" class="form-control text-center mx-auto" style="max-width: 180px;" value="<?php echo htmlspecialchars($bl['hora_salida']); ?>" required>
                                        </td>
                                        <td>
                                            <span class="text-success small fw-bold"><i class="bi bi-check2-circle me-1"></i> Activo / Modificable</span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="text-end mt-4">
                    <a href="../Controlador/HorarioControlador.php" class="btn btn-secondary px-4 me-2" style="background-color: #6c757d; border: none;">Volver al Horario</a>
                    <button type="submit" class="btn btn-primary px-4" style="background-color: #1e2229; border: none;">Guardar Cambios Masivos</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include_once 'layouts/footer.php'; ?>