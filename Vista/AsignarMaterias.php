<?php
// Vista/AsignarMaterias.php
include_once 'layouts/header.php'; 
include_once 'layouts/sidebard.php'; 

// NOTA MVC: Estas variables ahora son procesadas y enviadas por el AsignarMateriasControlador.php
$id_personal = $id_personal ?? '';
$status = $status ?? '';
$docente_nombre = $docente_nombre ?? '';
$cedula_trabajador = $cedula_trabajador ?? '';
$materias_docente = $materias_docente ?? [];
$materias_globales = $materias_globales ?? [];
?>

<main class="container mt-4">
    <?php if ($status === 'denied'): ?>
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm border-0" role="alert">
            <i class="bi bi-shield-exclamation-fill fs-5"></i> Acceso denegado, no cumple con el rol de Administrador.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (empty($id_personal)): ?>
        <div class="alert alert-warning">
            <i class="bi bi-exclamation-triangle"></i> No se especificó un ID de personal válido.
        </div>
    <?php else: ?>
        <div class="card shadow border-0 mb-4">
            <div class="card-header bg-dark text-white d-flex justify-between align-items-center" style="background-color: #1e2229 !important;">
                <h4 class="mb-0 text-white"><i class="bi bi-journal-bookmark-fill"></i> Asignación de Materias / Asignaturas</h4>
                <a href="ListaPersonalControlador.php" class="btn btn-sm btn-outline-light">Volver a Personal</a>
            </div>
            <div class="card-body">
                <?php if (!empty($docente_nombre)): ?>
                    <div class="alert alert-info bg-light border text-dark mb-4" data-permanent="true">
                        <strong>Docente Seleccionado:</strong> <?php echo htmlspecialchars($docente_nombre); ?> <br>
                        <strong>Cédula:</strong> <?php echo htmlspecialchars($cedula_trabajador); ?>
                    </div>

                    <form action="../Controlador/MateriaController.php?accion=asignar" method="POST" class="row g-3 align-items-end p-3 bg-light rounded border mb-4">
                        <input type="hidden" name="id_personal" value="<?php echo htmlspecialchars($id_personal); ?>">
                        
                        <div class="col-md-8">
                            <label class="form-label fw-bold">Seleccionar Asignatura para este Docente</label>
                            <select name="id_materia" id="select_materia" class="form-select" required>
                                <option value="">-- Seleccione una Materia del Catálogo --</option>
                                <?php foreach ($materias_globales as $mg): ?>
                                    <option value="<?php echo $mg['id_materia']; ?>"><?php echo htmlspecialchars($mg['nombre_materia']); ?></option>
                                <?php endforeach; ?>
                                <option value="ADD_NEW_MATERIA" style="background-color: #f8d7da; font-weight: bold; color: #721c24;">+ Registrar Nueva Materia en el Sistema</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-danger w-100 fw-bold"><i class="bi bi-plus-circle"></i> Vincular Materia</button>
                        </div>
                    </form>

                    <h5 class="fw-bold mb-3 text-secondary">Carga de Asignaturas Registradas</h5>
                    <div class="table-responsive">
                        <table class="table table-hover border align-middle">
                            <thead class="table-dark" style="background-color: #1e2229;">
                                <tr>
                                    <th>Asignatura / Materia</th>
                                    <th class="text-center" style="width: 150px;">Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($materias_docente)): ?>
                                    <tr>
                                        <td colspan="2" class="text-center text-muted py-3">Este docente aún no tiene materias vinculadas en este trayecto.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($materias_docente as $md): ?>
                                        <tr>
                                            <td><i class="bi bi-book me-2"></i> <?php echo htmlspecialchars($md['nombre_materia']); ?></td>
                                            <td class="text-center">
                                                <a href="../Controlador/MateriaController.php?accion=eliminar&id=<?php echo $md['id_asignacion']; ?>&id_personal=<?php echo $id_personal; ?>" 
                                                   class="btn btn-sm btn-outline-danger"
                                                   onclick="return confirm('¿Está seguro de que desea desvincular esta materia del docente?');">
                                                    <i class="bi bi-trash"></i> Quitar
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                <?php else: ?>
                    <div class="alert alert-danger">No se encontró ningún registro con el ID de personal suministrado.</div>
                <?php endif; ?>
            </div>
        </div>

        <div class="modal fade" id="modalNuevaMateria" data-bs-backdrop="static" tabindex="-1" aria-labelledby="modalNuevaMateriaLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title text-white" id="modalNuevaMateriaLabel">Registrar Materia Institucional</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" id="btn_cerrar_mat_x"></button>
                    </div>
                    <div class="modal-body">
                        <form action="../Controlador/MateriaController.php?accion=crear_global" method="POST">
                            <input type="hidden" name="id_personal_retorno" value="<?php echo htmlspecialchars($id_personal); ?>">
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nombre Completo de la Asignatura</label>
                                <input type="text" name="nueva_materia_nombre" class="form-control" placeholder="Ej: Matemática I, Castellano" required>
                            </div>
                            
                            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal" id="btn_cerrar_mat">Cancelar</button>
                                <button type="submit" class="btn btn-danger fw-bold">Guardar en Catálogo</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    <?php endif; ?>
</main>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const selectMateria = document.getElementById("select_materia");
    const modalElement = document.getElementById("modalNuevaMateria");
    
    if (selectMateria && modalElement) {
        const modalNuevaMateria = new bootstrap.Modal(modalElement);
        
        selectMateria.addEventListener("change", function() {
            if (this.value === "ADD_NEW_MATERIA") {
                modalNuevaMateria.show();
            }
        });

        const restaurarSelectMat = () => { selectMateria.value = ""; };
        document.getElementById("btn_cerrar_mat").addEventListener("click", restaurarSelectMat);
        document.getElementById("btn_cerrar_mat_x").addEventListener("click", restaurarSelectMat);
    }
});
</script>

<?php include_once 'layouts/footer.php'; ?>