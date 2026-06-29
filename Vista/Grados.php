<?php 
// Vista/Grados.php
include_once 'layouts/header.php'; 
include_once 'layouts/sidebard.php'; 

// NOTA MVC: Estas variables ahora son suministradas por GradosControlador.php
$grados = $grados ?? [];
$docentes = $docentes ?? [];
$pagina_actual = $pagina_actual ?? 1;
$total_paginas = $total_paginas ?? 1;
$status = $status ?? '';
?>

<main class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="text-dark fw-bold"><i class="bi bi-mortarboard"></i> Grados y Secciones</h1>
        <button class="btn btn-primary" style="background-color: #1e2229; border:none;" data-bs-toggle="modal" data-bs-target="#modalGrado" onclick="prepararNuevo()">
            <i class="bi bi-plus-circle"></i> Configurar Grado
        </button>
    </div>

    <?php if ($status === 'success'): ?>
        <div class="alert alert-success small mb-3"><i class="bi bi-check-circle-fill me-1"></i> Operación ejecutada exitosamente.</div>
    <?php elseif ($status === 'error' || $status === 'deleted'): ?>
        <div class="alert alert-danger small mb-3"><i class="bi bi-exclamation-triangle-fill me-1"></i> Ocurrió un error al procesar la solicitud en la base de datos.</div>
    <?php endif; ?>

    <div class="card shadow border-0">
        <div class="table-responsive">
            <table class="table table-hover border-0 align-middle mb-0">
                <thead class="table-dark" style="background-color: #1e2229;">
                    <tr>
                        <th class="ps-3">Grado / Año</th>
                        <th>Sección</th>
                        <th>Capacidad Máxima</th>
                        <th>Docente Guía Asignado</th>
                        <th class="text-end pe-3">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($grados)): ?>
                        <?php foreach ($grados as $g): ?>
                            <tr>
                                <td class="ps-3"><strong><?= htmlspecialchars($g['grado_nombre']) ?></strong></td>
                                <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($g['seccion']) ?></span></td>
                                <td><?= htmlspecialchars($g['capacidad']) ?> Estudiantes</td>
                                <td>
                                    <?php if (!empty($g['docente_guia'])): ?>
                                        <i class="bi bi-person-badge-fill text-secondary me-1"></i> <?= htmlspecialchars($g['docente_guia']) ?>
                                    <?php else: ?>
                                        <span class="text-muted small"><em>Por asignar</em></span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-3">
                                    <div class="btn-group gap-1">
                                        <button class="btn btn-outline-dark btn-sm rounded-2" data-bs-toggle="modal" data-bs-target="#modalGrado" onclick='prepararEdicion(<?= json_encode($g) ?>)'>
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <a href="../Controlador/GradoController.php?accion=eliminar&id=<?= $g['id_grado'] ?>" class="btn btn-outline-danger btn-sm rounded-2" onclick="return confirm('¿Está seguro de que desea eliminar este grado/sección?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                <i class="bi bi-info-circle d-block fs-4 mb-2"></i> No existen grados configurados en el sistema actual.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php if ($total_paginas > 1): ?>
        <nav class="mt-4">
            <ul class="pagination justify-content-center">
                <li class="page-item <?= ($pagina_actual <= 1) ? 'disabled' : '' ?>">
                    <a class="page-link text-dark" href="?p=<?= $pagina_actual - 1 ?>">Anterior</a>
                </li>
                <?php for ($i = 1; $i <= $total_paginas; $i++): ?>
                    <li class="page-item <?= ($pagina_actual == $i) ? 'active' : '' ?>">
                        <a class="page-link <?= ($pagina_actual == $i) ? 'bg-dark border-dark text-white' : 'text-dark' ?>" href="?p=<?= $i ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
                <li class="page-item <?= ($pagina_actual >= $total_paginas) ? 'disabled' : '' ?>">
                    <a class="page-link text-dark" href="?p=<?= $pagina_actual + 1 ?>">Siguiente</a>
                </li>
            </ul>
        </nav>
    <?php endif; ?>
</main>

<div class="modal fade" id="modalGrado" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-dark text-white" style="background-color: #1e2229 !important;">
                <h5 class="modal-title text-white" id="tituloModal">Configurar Nuevo Grado</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" onclick="document.getElementById('formGrado').reset()"></button>
            </div>
            <form id="formGrado" action="../Controlador/GradoController.php?accion=registrar" method="POST">
                <div class="modal-body p-4 row g-3">
                    <input type="hidden" name="id_grado" id="id_grado">
                    
                    <div class="col-md-12">
                        <label class="form-label small fw-bold">Nombre del Grado / Año</label>
                        <input type="text" name="grado_nombre" id="grado_nombre" class="form-control" placeholder="Ej: Primer Año, 6to Grado" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Sección</label>
                        <input type="text" name="seccion" id="seccion" class="form-control" placeholder="Ej: A, B, C" maxlength="2" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Capacidad Alumnos</label>
                        <input type="number" name="capacidad" id="capacidad" class="form-control" placeholder="Ej: 35" min="1" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold">Docente Guía Responsable</label>
                        <select name="cedula_docente_guia" id="cedula_docente_guia" class="form-select">
                            <option value="">-- Sin asignar / Seleccione un Docente --</option>
                            <?php foreach ($docentes as $d): ?>
                                <option value="<?= htmlspecialchars($d['cedula']) ?>">
                                    <?= htmlspecialchars($d['nombre_completo']) ?> (C.I: <?= htmlspecialchars($d['cedula']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" onclick="document.getElementById('formGrado').reset()">Cancelar</button>
                    <button type="submit" class="btn btn-primary" id="btnSubmit">Guardar Grado</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function prepararNuevo() {
    document.getElementById('tituloModal').innerText = "Configurar Nuevo Grado";
    document.getElementById('formGrado').action = "../Controlador/GradoController.php?accion=registrar";
    document.getElementById('formGrado').reset();
    document.getElementById('id_grado').value = "";
    document.getElementById('btnSubmit').className = "btn btn-primary w-100";
    document.getElementById('btnSubmit').style.backgroundColor = "#1e2229";
    document.getElementById('btnSubmit').style.border = "none";
    document.getElementById('btnSubmit').innerText = "Guardar Grado";
}

function prepararEdicion(datos) {
    document.getElementById('tituloModal').innerText = "Editar Grado: " + datos.grado_nombre;
    document.getElementById('formGrado').action = "../Controlador/GradoController.php?accion=editar";
    document.getElementById('id_grado').value = datos.id_grado;
    document.getElementById('grado_nombre').value = datos.grado_nombre;
    document.getElementById('seccion').value = datos.seccion;
    document.getElementById('capacidad').value = datos.capacidad;
    document.getElementById('cedula_docente_guia').value = datos.cedula_docente_guia ? datos.cedula_docente_guia : "";
    document.getElementById('btnSubmit').className = "btn btn-warning w-100 text-dark fw-bold";
    document.getElementById('btnSubmit').style.removeProperty('background-color');
    document.getElementById('btnSubmit').innerText = "Actualizar Cambios";
}
</script>

<?php include_once 'layouts/footer.php'; ?>