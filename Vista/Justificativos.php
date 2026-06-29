<?php 
  require_once __DIR__ . "/../librerias/csrf_helper.php";
  include_once 'layouts/header.php'; 
  include_once 'layouts/sidebard.php'; 
?>

<style>
/* 1. Botón Principal (Reemplaza #0d6efd de Bootstrap por el color de tu escuela) */
.btn-primary {
    background-color: #ca1010 !important; /* Tu azul institucional */
    border-color: #ff0000 !important;
    color: #ffffff !important;
}
.btn-primary:hover {
    background-color: #850505 !important; /* Un tono más oscuro para cuando pasas el mouse */
    border-color: #f30e0e !important;
}

/* 2. Botón Secundario o de Éxito (Si quieres cambiar el verde por otro color institucional) */
.btn-success {
    background-color: #000000 !important; /* Tu dorado/amarillo institucional */
    border-color: #000000 !important;
    color: #ffffff !important;
}
.btn-success:hover {
    background-color: #000000 !important;
    border-color: #000000 !important;
}

/* 3. Estilo para los botones "Outline" (los de borde transparente) */
.btn-outline-primary {
    color: #000000 !important;
    border-color: #000000 !important;
}
.btn-outline-primary:hover {
    background-color: #000000 !important;
    color: #ffffff !important;
}
</style>

 <div class="d-flex w-100 min-vh-100">
    <div class="flex-grow-1 p-4">
        
        <!-- Barra de acción superior alineada -->
        <div class="d-flex justify-content-end mb-4">
            <a href="../Controlador/ListaJustificativosControlador.php" class="btn btn-outline-primary fw-medium shadow-sm">
                <i class="bi bi-folder-symlink me-1"></i> Volver a la lista
            </a>
        </div>

        <div class="row justify-content-center">
            <!-- Centramos una tarjeta de tamaño óptimo -->
            <div class="col-xl-8 col-lg-10 w-100">
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-header bg-dark text-white p-3">
                        <h4 class="mb-0 fw-bold"><i class="bi bi-file-earmark-medical me-2"></i> Módulo de Registro de Justificativos</h4>
                    </div>
                    <div class="card-body p-4">
                        
                        <?php if(isset($_GET['msj']) && $_GET['msj'] == 'success'): ?>
                            <div class="alert alert-success border-0 p-3 rounded-3 d-flex align-items-center mb-4 text-success" style="background-color: #d1e7dd;">
                                <i class="bi bi-check-circle-fill fs-4 me-2"></i>
                                <strong>¡Éxito! El justificativo médico/laboral fue procesado y archivado correctamente.</strong>
                            </div>
                        <?php elseif(isset($_GET['msj']) && $_GET['msj'] == 'error'): ?>
                            <div class="alert alert-danger border-0 p-3 rounded-3 d-flex align-items-center mb-4 text-danger" style="background-color: #f8d7da;">
                                <i class="bi bi-exclamation-triangle-fill fs-4 me-2"></i>
                                <strong>Error al guardar el justificativo. Intente nuevamente.</strong>
                            </div>
                        <?php elseif(isset($_GET['status']) && $_GET['status'] == 'error_archivo'): ?>
                            <div class="alert alert-danger border-0 p-3 rounded-3 d-flex align-items-center mb-4 text-danger" style="background-color: #f8d7da;">
                                <i class="bi bi-file-earmark-excel-fill fs-4 me-2"></i>
                                <strong>El archivo adjunto no es válido (formato o tamaño no permitido).</strong>
                            </div>
                        <?php elseif(isset($_GET['status']) && $_GET['status'] == 'csrf'): ?>
                            <div class="alert alert-danger border-0 p-3 rounded-3 d-flex align-items-center mb-4 text-danger" style="background-color: #f8d7da;">
                                <i class="bi bi-shield-exclamation-fill fs-4 me-2"></i>
                                <strong>Error de seguridad: Token inválido. Intente nuevamente.</strong>
                            </div>
                        <?php endif; ?>
                        
                        <form action="../Controlador/JustificativoController.php" method="POST" enctype="multipart/form-data">
                            <?php echo campoCSRF(); ?>
                            
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label small fw-medium text-muted">Cédula del Personal Afectado</label>
                                    <div class="input-group shadow-sm">
                                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-card-text text-muted"></i></span>
                                        <input type="text" id="cedula" name="cedula" class="form-control border-start-0" placeholder="Ej: 12345678" maxlength="8" oninput="this.value=this.value.replace(/[^0-9]/g,'')" required>
                                        <button class="btn btn-primary px-3 fw-medium" type="button" id="btnBuscar">
                                            <i class="bi bi-search me-1"></i> Buscar
                                        </button>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label small fw-medium text-muted">Personal Identificado</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light text-muted"><i class="bi bi-person"></i></span>
                                        <input type="text" id="nombre_personal" class="form-control bg-light fw-semibold" placeholder="Búsqueda pendiente..." readonly required>
                                    </div>
                                    <input type="hidden" name="id_personal" id="id_personal">
                                    <input type="hidden" name="tipo_personal" id="tipo_personal">
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label small fw-medium text-muted">Exposición del Motivo / Causa de Inasistencia</label>
                                <textarea name="causa" class="form-control" rows="3" placeholder="Escriba detalladamente el motivo de la falta (médica, institucional, calamidad doméstica)..." required></textarea>
                            </div>

                            <div class="mb-4 shadow-sm border rounded-3 p-3 bg-light">
                                <label class="form-label small fw-bold text-secondary d-block mb-2"><i class="bi bi-cloud-arrow-up me-1"></i> Soporte Documental Adjunto</label>
                                <input type="file" name="archivo" class="form-control" accept=".pdf, .jpg, .jpeg, .png" required>
                                <div class="form-text small text-muted mt-1">Formatos admitidos: Documentos PDF, Fotografías JPG, JPEG o PNG digitales.</div>
                            </div>

                            <div class="pt-3 border-top d-flex justify-content-end">
                                <button type="submit" class="btn btn-success px-5 py-2 fw-medium shadow-sm">
                                    <i class="bi bi-save me-1"></i> Registrar y Guardar en Historial
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
document.getElementById('btnBuscar').addEventListener('click', function() {
    let cedula = document.getElementById('cedula').value;
    
    if(cedula.trim() == "") {
        alert("Por favor, ingrese una cédula");
        return;
    }

    // Salimos de Vista con '../' e ingresamos a Controlador (con C mayúscula)
    fetch(`../Controlador/JustificativoController.php?action=buscar&cedula=${cedula}`)
        .then(response => {
            if(!response.ok) {
                throw new Error("Error en la respuesta del servidor");
            }
            return response.json();
        })
        .then(data => {
            if(data.success) {
                let tipoFormateado = data.tipo.replace('_', ' ').toUpperCase();
                document.getElementById('nombre_personal').value = data.nombre + " " + data.apellido + " [" + tipoFormateado + "]";
                document.getElementById('id_personal').value = data.id;
                document.getElementById('tipo_personal').value = data.tipo;
            } else {
                alert("Personal no encontrado en ninguna de las áreas del sistema");
                document.getElementById('nombre_personal').value = "";
                document.getElementById('id_personal').value = "";
                document.getElementById('tipo_personal').value = "";
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert("No se pudo obtener la información. Verifique que el controlador responda correctamente.");
        });
});
</script>

<?php 
  include_once 'layouts/footer.php'; 
?>