<?php 
// Vista/GestionarCarga.php
require_once __DIR__ . "/../librerias/csrf_helper.php";
include_once 'layouts/header.php'; 
include_once 'layouts/sidebard.php'; 

// NOTA MVC: Estas variables ahora son suministradas de forma transparente por GestionarCargaControlador.php
$id_personal = $id_personal ?? '';
$trabajador_nombre = $trabajador_nombre ?? '';
$cedula_trabajador = $cedula_trabajador ?? '';
$familiares = $familiares ?? [];
$status = $status ?? '';
?>

<main class="container mt-4">
    <?php if (empty($id_personal)): ?>
        <div class="alert alert-warning">
            <i class="bi bi-exclamation-triangle"></i> No se especificó un ID de personal válido.
        </div>
    <?php else: ?>

        <?php if ($status === 'success'): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">Operación realizada correctamente.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php elseif ($status === 'deleted'): ?>
            <div class="alert alert-info alert-dismissible fade show" role="alert">Familiar eliminado de la carga.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php elseif ($status === 'error'): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">Error al procesar la solicitud. Verifique los datos.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php endif; ?>

        <div class="card shadow border-0 mb-4">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center" style="background-color: #1e2229 !important;">
                <h4 class="mb-0 text-white"><i class="bi bi-people-fill"></i> Gestión de Carga Familiar</h4>
                <a href="ListaPersonalControlador.php" class="btn btn-sm btn-outline-light">Volver a Personal</a>
            </div>
            
            <div class="card-body">
                <?php if (!empty($trabajador_nombre)): ?>
                    <div class="alert alert-info bg-light border text-dark mb-4" data-permanent="true">
                        <strong>Trabajador(a):</strong> <?php echo htmlspecialchars($trabajador_nombre); ?> <br>
                        <strong>Cédula de Identidad:</strong> <?php echo htmlspecialchars($cedula_trabajador); ?>
                    </div>

                    <div class="mb-3 text-end">
                        <button type="button" class="btn btn-warning fw-bold text-dark" data-bs-toggle="modal" data-bs-target="#modalNuevoFamiliar">
                            <i class="bi bi-plus-circle-fill"></i> Registrar Familiar
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover border align-middle">
                            <thead class="table-dark" style="background-color: #1e2229;">
                                <tr>
                                    <th>Cédula</th>
                                    <th>Nombre y Apellido</th>
                                    <th>Parentesco</th>
                                    <th>Género</th>
                                    <th>Fecha Nacimiento</th>
                                    <th>Condición Especial</th>
                                    <th class="text-center" style="width: 180px;">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($familiares)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-3">Este trabajador aún no posee familiares registrados en su carga de perfil.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($familiares as $f): ?>
                                        <tr>
                                            <td><?php echo $f['cedula_familiar'] ? htmlspecialchars($f['cedula_familiar']) : '<span class="text-muted small">Sin Cédula</span>'; ?></td>
                                            <td><strong><?php echo htmlspecialchars($f['nombre'] . ' ' . $f['apellido']); ?></strong></td>
                                            <td>
                                                <span class="badge bg-light text-dark border">
                                                    <?php echo htmlspecialchars($f['parentesco']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo htmlspecialchars($f['sexo']); ?></td>
                                            <td><?php echo date('d/m/Y', strtotime($f['fecha_nacimiento'])); ?></td>
                                            <td>
                                                <?php if ($f['condicion_especial'] && $f['condicion_especial'] !== 'Ninguna'): ?>
                                                    <span class="badge bg-danger"><?php echo htmlspecialchars($f['condicion_especial']); ?></span>
                                                <?php else: ?>
                                                    <span class="text-muted small">Ninguna</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <div class="btn-group gap-1">
                                                    <button type="button" class="btn btn-sm btn-outline-dark" 
                                                            data-bs-toggle="modal" data-bs-target="#modalEditarFamiliar"
                                                            onclick='cargarDatosFamiliar(<?php echo json_encode($f); ?>)'>
                                                        <i class="bi bi-pencil-square"></i>
                                                    </button>
                                                    <a href="../Controlador/CargaFamiliarController.php?accion=eliminar&id=<?php echo $f['id_familiar']; ?>&id_personal=<?php echo $id_personal; ?>" 
                                                       class="btn btn-sm btn-outline-danger"
                                                       onclick="return confirm('¿Está seguro de que desea eliminar este familiar de la carga?');">
                                                        <i class="bi bi-trash"></i>
                                                    </a>
                                                </div>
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

        <div class="modal fade" id="modalNuevoFamiliar" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-dark text-white" style="background-color: #1e2229 !important;">
                        <h5 class="modal-title text-white"><i class="bi bi-person-plus-fill"></i> Registrar Carga Familiar</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="../Controlador/CargaFamiliarController.php?accion=registrar" method="POST" class="row g-3">
                            <?php echo campoCSRF(); ?>
                            <input type="hidden" name="id_personal" value="<?php echo htmlspecialchars($id_personal); ?>">
                            
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Cédula (Opcional)</label>
                                <input type="text" name="cedula_familiar" class="form-control" placeholder="Ej: 30123456" maxlength="8" oninput="this.value=this.value.replace(/[^0-9]/g,'')">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Parentesco</label>
                                <select name="parentesco" class="form-select" required>
                                    <option value="">-- Seleccione --</option>
                                    <option value="Hijo/a">Hijo(a)</option>
                                    <option value="Cónyuge">Cónyuge</option>
                                    <option value="Madre">Madre</option>
                                    <option value="Padre">Padre</option>
                                    <option value="Otros">Otros</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Nombres</label>
                                <input type="text" name="nombre" class="form-control" maxlength="25" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Apellidos</label>
                                <input type="text" name="apellido" class="form-control" maxlength="25" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Género</label>
                                <select name="sexo" class="form-select" required>
                                    <option value="Masculino">Masculino</option>
                                    <option value="Femenino">Femenino</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Fecha de Nacimiento</label>
                                <input type="date" name="fecha_nacimiento" class="form-control" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">Condición Especial / Discapacidad</label>
                                <select name="condicion_especial" class="form-select">
                                    <option value="Ninguna">Ninguna / Sano</option>
                                    <option value="Discapacidad Motora">Discapacidad Motora</option>
                                    <option value="Discapacidad Visual">Discapacidad Visual</option>
                                    <option value="Discapacidad Auditiva">Discapacidad Auditiva</option>
                                    <option value="Condición Médica Especial">Condición Médica Especial</option>
                                </select>
                            </div>
                            
                            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top w-100">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                                <button type="submit" class="btn btn-warning fw-bold text-dark">Guardar Familiar</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modalEditarFamiliar" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-warning text-dark">
                        <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square"></i> Modificar Datos Familiares</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="../Controlador/CargaFamiliarController.php?accion=actualizar" method="POST" class="row g-3">
                            <?php echo campoCSRF(); ?>
                            <input type="hidden" name="id_familiar" id="edit-id-familiar">
                            <input type="hidden" name="id_personal" value="<?php echo htmlspecialchars($id_personal); ?>">
                            
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Cédula</label>
                                <input type="text" name="cedula_familiar" id="edit-cedula-fam" class="form-control" maxlength="8" oninput="this.value=this.value.replace(/[^0-9]/g,'')">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Parentesco</label>
                                <select name="parentesco" id="edit-parentesco-fam" class="form-select" required>
                                    <option value="Hijo/a">Hijo(a)</option>
                                    <option value="Cónyuge">Cónyuge</option>
                                    <option value="Madre">Madre</option>
                                    <option value="Padre">Padre</option>
                                    <option value="Otros">Otros</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Nombres</label>
                                <input type="text" name="nombre" id="edit-nombre-fam" class="form-control" maxlength="25" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Apellidos</label>
                                <input type="text" name="apellido" id="edit-apellido-fam" class="form-control" maxlength="25" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Género</label>
                                <select name="sexo" id="edit-sexo-fam" class="form-select" required>
                                    <option value="Masculino">Masculino</option>
                                    <option value="Femenino">Femenino</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Fecha de Nacimiento</label>
                                <input type="date" name="fecha_nacimiento" id="edit-fecha-fam" class="form-control" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">Condición Especial / Discapacidad</label>
                                <select name="condicion_especial" id="edit-condicion-fam" class="form-select">
                                    <option value="Ninguna">Ninguna / Sano</option>
                                    <option value="Discapacidad Motora">Discapacidad Motora</option>
                                    <option value="Discapacidad Visual">Discapacidad Visual</option>
                                    <option value="Discapacidad Auditiva">Discapacidad Auditiva</option>
                                    <option value="Condición Médica Especial">Condición Médica Especial</option>
                                </select>
                            </div>
                            
                            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top w-100">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                                <button type="submit" class="btn btn-warning fw-bold">Actualizar Datos</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    <?php endif; ?>
</main>

<script>
// Función JS para inyectar los datos en el modal de Edición
function cargarDatosFamiliar(data) {
    document.getElementById('edit-id-familiar').value = data.id_familiar;
    document.getElementById('edit-cedula-fam').value = data.cedula_familiar ? data.cedula_familiar : '';
    document.getElementById('edit-nombre-fam').value = data.nombre;
    document.getElementById('edit-apellido-fam').value = data.apellido;
    document.getElementById('edit-parentesco-fam').value = data.parentesco;
    document.getElementById('edit-sexo-fam').value = data.sexo;
    document.getElementById('edit-fecha-fam').value = data.fecha_nacimiento;
    document.getElementById('edit-condicion-fam').value = data.condicion_especial ? data.condicion_especial : 'Ninguna';
}
</script>

<?php include_once 'layouts/footer.php'; ?>