<?php 
  include_once 'layouts/header.php'; 
  include_once 'layouts/sidebard.php'; 

  $filtroTipo   = $filtroTipo ?? '';
  $filtroSexo   = $filtroSexo ?? '';
  $filtroNivel  = $filtroNivel ?? '';
  $busqueda     = $busqueda ?? '';
  $status       = $status ?? '';
?>

<div class="flex-grow-1 p-4">
    <?php if($status == 'error'): ?>
    <div class="alert alert-warning alert-dismissible fade show border-0 shadow-sm d-flex justify-content-between align-items-center" role="alert" style="background-color: #FFF8E1; color: #856404;">
        <div>
            <i class="bi bi-exclamation-triangle-fill me-2"></i> Ocurrió un problema al procesar la solicitud.
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <div class="mb-3">
        <h3 class="mb-1 fw-bold text-dark"><i class="bi bi-people-fill me-2"></i> Nómina General</h3>
        <p class="text-muted small mb-0">Visualización y filtrado completo del personal institucional.</p>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <button type="button" class="btn btn-success fw-semibold" style="background-color: #198754; border: none;">
            Exportar Filtro Avanzado
        </button>
        <a href="../Controlador/RegistroPersonalControlador.php" class="btn btn-dark fw-semibold" style="background-color: #1A1D20;">
            <i class="bi bi-person-plus-fill me-1"></i> Registrar Personal
        </a>
    </div>

    <?php if($status == 'success'): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <strong>¡Éxito!</strong> Operación realizada correctamente.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php elseif($status == 'status_changed'): ?>
        <div class="alert alert-info alert-dismissible fade show shadow-sm" role="alert">
            <strong>¡Estado Actualizado!</strong> Se modificó la disponibilidad del personal con éxito.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <form method="GET" action="../Controlador/ListaPersonalControlador.php" class="row g-3 mb-4">
        <div class="col-md-3">
            <label class="form-label small fw-semibold text-muted">Buscar por Cédula o Nombre</label>
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" name="buscar" class="form-control border-start-0" value="<?php echo htmlspecialchars($busqueda); ?>" placeholder="Ej: 12345678 o Juan...">
            </div>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold text-muted">Tipo de Personal</label>
            <select name="tipo_personal" class="form-select">
                <option value="">Todos los tipos</option>
                <option value="Docente" <?php echo $filtroTipo == 'Docente' ? 'selected' : ''; ?>>Docente</option>
                <option value="Administrativo" <?php echo $filtroTipo == 'Administrativo' ? 'selected' : ''; ?>>Administrativo</option>
                <option value="Obrero" <?php echo $filtroTipo == 'Obrero' ? 'selected' : ''; ?>>Obrero</option>
                <option value="Vigilante" <?php echo $filtroTipo == 'Vigilante' ? 'selected' : ''; ?>>Vigilante</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold text-muted">Nivel Académico</label>
            <select name="nivel_academico" class="form-select">
                <option value="">Todos los niveles</option>
                <option value="Bachiller" <?php echo $filtroNivel == 'Bachiller' ? 'selected' : ''; ?>>Bachiller</option>
                <option value="T.S.U." <?php echo $filtroNivel == 'T.S.U.' ? 'selected' : ''; ?>>T.S.U.</option>
                <option value="Licenciado" <?php echo $filtroNivel == 'Licenciado' ? 'selected' : ''; ?>>Licenciado</option>
                <option value="Ingeniero" <?php echo $filtroNivel == 'Ingeniero' ? 'selected' : ''; ?>>Ingeniero</option>
                <option value="Magister" <?php echo $filtroNivel == 'Magister' ? 'selected' : ''; ?>>Magister</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold text-muted">Género</label>
            <select name="sexo" class="form-select">
                <option value="">Todos los géneros</option>
                <option value="Masculino" <?php echo $filtroSexo == 'Masculino' ? 'selected' : ''; ?>>Masculino</option>
                <option value="Femenino" <?php echo $filtroSexo == 'Femenino' ? 'selected' : ''; ?>>Femenino</option>
            </select>
        </div>
        <div class="col-md-1 d-flex align-items-end">
            <button type="submit" class="btn btn-outline-secondary w-100"><i class="bi bi-funnel"></i></button>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle bg-white border">
            <thead style="background-color: #212529; color: #fff;">
                <tr>
                    <th class="py-3 ps-3">Cédula</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Género</th>
                    <th>Teléfono</th>
                    <th>Correo</th>
                    <th>Cargo</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($personal)): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">No se encontraron registros de personal.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($personal as $row): 
                        $arrayNombres   = explode(' ', trim($row['nombre']));
                        $arrayApellidos = explode(' ', trim($row['apellido']));
                        $primerNombre   = $arrayNombres[0];
                        $primerApellido = $arrayApellidos[0];
                    ?>
                        <tr style="<?php echo $row['estado'] == 0 ? 'background-color: #f8f9fa; opacity: 0.6;' : ''; ?>">
                            <td class="ps-3 text-secondary"><?php echo htmlspecialchars($row['cedula']); ?></td>
                            <td><strong><?php echo htmlspecialchars($primerNombre); ?></strong></td>
                            <td><strong><?php echo htmlspecialchars($primerApellido); ?></strong></td>
                            <td>
                                <?php if($row['sexo'] == 'Masculino' || $row['sexo'] == 'M'): ?>
                                    <span class="badge rounded-pill" style="background-color: #D1E7DD; color: #0f5132;">Masculino</span>
                                <?php else: ?>
                                    <span class="badge rounded-pill" style="background-color: #F8D7DA; color: #842029;">Femenino</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-secondary">
                                <i class="bi bi-telephone text-muted me-1"></i> <?php echo htmlspecialchars($row['telefono'] ?? 'N/A'); ?>
                            </td>
                            <td class="text-secondary">
                                <i class="bi bi-envelope text-muted me-1"></i> <?php echo htmlspecialchars($row['correo'] ?? 'no-reply@mail.com'); ?>
                            </td>
                            <td>
                                <span class="badge bg-dark fw-semibold text-wrap"><?php echo htmlspecialchars($row['tipo_personal']); ?></span>
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-1">
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalVerDetalles" onclick="cargarDetallesDinámicos(<?php echo htmlspecialchars(json_encode($row)); ?>)" title="Ver Detalles">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    
                                    <button type="button" class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#modalEditarPersonal" onclick="cargarDatosEditar(<?php echo htmlspecialchars(json_encode($row)); ?>)" title="Modificar">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    
                                    <a href="../Controlador/GestionarCargaControlador.php?id_personal=<?php echo $row['id_personal']; ?>" class="btn btn-sm btn-outline-success" title="Carga Familiar">
                                        <i class="bi bi-people"></i>
                                    </a>

                                   <?php if (strtolower($row['tipo_personal']) === 'docente'): ?>
                                   <a href="../Controlador/AsignarMateriasControlador.php?id_personal=<?= $row['id_personal'] ?>" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-book"></i> Asignar Materias
                                    </a>
                                    <?php else: ?>
                                    <button class="btn btn-sm btn-outline-secondary" disabled title="Solo disponible para Docentes">
                                        <i class="bi bi-book"></i> Asignar Materias
                                    </button>
                                    <?php endif; ?>
                                    
                                    <?php if($row['estado'] == 1): ?>
                                        <a href="../Controlador/PersonalController.php?accion=cambiar_estado&id=<?php echo $row['id_personal']; ?>&estado=0" 
                                           class="btn btn-sm btn-outline-danger" title="Deshabilitar" onclick="return confirm('¿Desea deshabilitar a este trabajador del sistema?')">
                                            <i class="bi bi-toggle-on"></i>
                                        </a>
                                    <?php else: ?>
                                        <a href="../Controlador/PersonalController.php?accion=cambiar_estado&id=<?php echo $row['id_personal']; ?>&estado=1" 
                                           class="btn btn-sm btn-outline-secondary" title="Habilitar">
                                            <i class="bi bi-toggle-off"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalVerDetalles" tabindex="-1" aria-labelledby="modalVerDetallesLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-dark text-white py-3">
                <h5 class="modal-title fw-bold" id="modalVerDetallesLabel"><i class="bi bi-person-card-details me-2"></i> Ficha Completa del Trabajador</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-4 border-bottom pb-3 mb-3">
                    <div class="col-md-6">
                        <label class="text-muted small d-block fw-semibold mb-1">Nombres Completos</label>
                        <span class="fw-bold fs-5 text-dark" id="det-nombres"></span>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small d-block fw-semibold mb-1">Apellidos Completos</label>
                        <span class="fw-bold fs-5 text-dark" id="det-apellidos"></span>
                    </div>
                </div>
                <div class="row g-3 border-bottom pb-3 mb-3">
                    <div class="col-md-4">
                        <label class="text-muted small d-block fw-semibold mb-1">Cédula de Identidad</label>
                        <span class="fw-semibold text-secondary fs-6" id="det-cedula"></span>
                    </div>
                    <div class="col-md-4">
                        <label class="text-muted small d-block fw-semibold mb-1">Género / Sexo</label>
                        <span class="badge fs-6" id="det-genero"></span>
                    </div>
                    <div class="col-md-4">
                        <label class="text-muted small d-block fw-semibold mb-1">Cargo Institucional</label>
                        <span class="badge bg-dark fs-6" id="det-cargo"></span>
                    </div>
                </div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="text-muted small d-block fw-semibold mb-1">Nivel Académico</label>
                        <span class="fw-semibold text-dark fs-6" id="det-nivel"></span>
                    </div>
                    <div class="col-md-4">
                        <label class="text-muted small d-block fw-semibold mb-1">Teléfono de Contacto</label>
                        <span class="text-secondary"><i class="bi bi-telephone me-1"></i> <span id="det-telefono"></span></span>
                    </div>
                    <div class="col-md-4">
                        <label class="text-muted small d-block fw-semibold mb-1">Correo Electrónico</label>
                        <span class="text-secondary"><i class="bi bi-envelope me-1"></i> <span id="det-correo"></span></span>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar Visualización</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEditarPersonal" tabindex="-1" aria-labelledby="modalEditarPersonalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form method="POST" action="../Controlador/PersonalController.php?accion=actualizar">
                <?php echo campoCSRF(); ?>
                <div class="modal-header bg-warning text-dark py-3">
                    <h5 class="modal-title fw-bold" id="modalEditarPersonalLabel"><i class="bi bi-pencil-square me-2"></i> Modificar Datos del Personal</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <input type="hidden" name="id_personal" id="edit-id">
                    <input type="hidden" name="estado" id="edit-estado">

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Cédula</label>
                            <div class="input-group">
                                <select name="tipo_cedula" id="edit-tipo-cedula" class="form-select bg-light fw-semibold" style="max-width: 70px;" required>
                                    <option value="V">V</option>
                                    <option value="E">E</option>
                                </select>
                                <input type="text" name="cedula" id="edit-cedula" class="form-control" maxlength="8" oninput="this.value=this.value.replace(/[^0-9]/g,'')" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Nombres</label>
                            <input type="text" name="nombre" id="edit-nombre" class="form-control" maxlength="25" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Apellidos</label>
                            <input type="text" name="apellido" id="edit-apellido" class="form-control" maxlength="25" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Género</label>
                            <select name="sexo" id="edit-sexo" class="form-select" required>
                                <option value="Masculino">Masculino</option>
                                <option value="Femenino">Femenino</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Nivel Académico</label>
                            <select name="nivel_academico" id="edit-nivel" class="form-select">
                                <option value="Bachiller">Bachiller</option>
                                <option value="T.S.U.">T.S.U.</option>
                                <option value="Licenciado">Licenciado</option>
                                <option value="Ingeniero">Ingeniero</option>
                                <option value="Magister">Magister</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Cargo (Rol)</label>
                            <select name="id_rol" id="edit-rol" class="form-select" required>
                                <option value="1">Docente</option>
                                <option value="2">Administrativo</option>
                                <option value="3">Obrero</option>
                                <option value="4">Vigilante</option>
                                <option value="5">Madre Cocinera</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Teléfono</label>
                            <input type="text" name="telefono" id="edit-telefono" class="form-control" maxlength="12" oninput="this.value=this.value.replace(/[^0-9]/g,'')">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Correo</label>
                            <input type="email" name="correo" id="edit-correo" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Fecha de Ingreso (Servicio)</label>
                            <input type="date" name="anios_servicio" id="edit-servicio" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-warning fw-semibold">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function cargarDetallesDinámicos(data) {
    document.getElementById('det-nombres').innerText = data.nombre;
    document.getElementById('det-apellidos').innerText = data.apellido;
    document.getElementById('det-cedula').innerText = data.cedula;
    document.getElementById('det-telefono').innerText = data.telefono ? data.telefono : 'N/A';
    document.getElementById('det-correo').innerText = data.correo ? data.correo : 'N/A';
    document.getElementById('det-cargo').innerText = data.tipo_personal;
    document.getElementById('det-nivel').innerText = data.nivel_academico;
    
    const generoBadge = document.getElementById('det-genero');
    generoBadge.innerText = data.sexo;
    if(data.sexo === 'Masculino' || data.sexo === 'M') {
        generoBadge.className = "badge bg-success-subtle text-success border border-success-subtle fs-6";
    } else {
        generoBadge.className = "badge bg-danger-subtle text-danger border border-danger-subtle fs-6";
    }
}

function cargarDatosEditar(data) {
    document.getElementById('edit-id').value = data.id_personal;
    var cedulaCompleta = data.cedula || '';
    var tipo = cedulaCompleta.match(/^[VE]/) ? cedulaCompleta.charAt(0) : 'V';
    var numero = cedulaCompleta.match(/^[VE]/) ? cedulaCompleta.substring(1) : cedulaCompleta;
    document.getElementById('edit-tipo-cedula').value = tipo;
    document.getElementById('edit-cedula').value = numero;
    document.getElementById('edit-nombre').value = data.nombre;
    document.getElementById('edit-apellido').value = data.apellido;
    document.getElementById('edit-sexo').value = data.sexo;
    document.getElementById('edit-nivel').value = data.nivel_academico;
    document.getElementById('edit-telefono').value = data.telefono ? data.telefono : '';
    document.getElementById('edit-correo').value = data.correo ? data.correo : '';
    document.getElementById('edit-servicio').value = data.anios_servicio ? data.anios_servicio : '';
    document.getElementById('edit-estado').value = data.estado;
    document.getElementById('edit-rol').value = data.id_rol;
}
</script>

<?php include_once 'layouts/footer.php'; ?>