<?php 
  include_once 'layouts/header.php'; 
  include_once 'layouts/sidebard.php'; 

  $roles_sistema = $roles_sistema ?? [];
  $mostrar_agregar_rol = $mostrar_agregar_rol ?? false;
  $status = $status ?? '';
?>

<?php if ($status === 'cedula_invalida'): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert"><i class="bi bi-exclamation-triangle-fill me-2"></i> La cédula debe contener entre 6 y 8 dígitos.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php elseif ($status === 'password_corta'): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert"><i class="bi bi-exclamation-triangle-fill me-2"></i> La contraseña debe tener al menos 6 caracteres.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php elseif ($status === 'csrf'): ?>
    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm border-0" role="alert">
        <i class="bi bi-shield-exclamation-fill fs-5"></i> Error de seguridad: Token inválido. Intente nuevamente.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<style>
/* Botón Principal */
.btn-primary {
    background-color: #c70f0f !important;
    border-color: #f8f5f6 !important;
    color: #ffffff !important;
}
.btn-primary:hover {
    background-color: #6b0505 !important;
    border-color: #2A4365 !important;
}

/* Botón Secundario */
.btn-success {
    background-color: #D69E2E !important;
    border-color: #D69E2E !important;
    color: #ffffff !important;
}
.btn-success:hover {
    background-color: #B7791F !important;
    border-color: #B7791F !important;
}
</style>

<main class="flex-grow-1 p-4" style="background-color: #F7FAFC;">
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-10 col-xl-8">
            <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                <div class="card-header bg-dark py-4 text-center border-0 position-relative">
                    <div class="position-absolute start-0 top-50 translate-middle-y ps-4">
                        <a href="../Controlador/ListaPersonalControlador.php" class="btn btn-outline-light btn-sm rounded-pill px-3">
                            <i class="bi bi-arrow-left me-1"></i> Volver al Listado
                        </a>
                    </div>
                    <h3 class="mb-0 text-white fw-bold d-inline-block">
                        <i class="bi bi-person-plus-fill me-2 text-danger"></i> Registro Único de Personal
                    </h3>
                    <p class="text-muted mb-0 small mt-1">Ingrese los datos para la incorporación al ecosistema institucional en 3FN</p>
                </div>
                
                <form action="../Controlador/PersonalController.php?accion=registrar" method="POST" class="card-body p-5">
                    <?php echo campoCSRF(); ?>
                    <h5 class="text-secondary border-bottom pb-2 mb-4 fw-semibold">
                        <i class="bi bi-card-heading me-2 text-primary"></i> 1. Información de Identidad y Cargo
                    </h5>
                    
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <label for="cedula" class="form-label fw-bold text-dark">Documento de Identidad (Cédula)</label>
                            <div class="input-group">
                                <select name="tipo_cedula" class="form-select bg-light text-muted fw-semibold" style="max-width: 80px;" required>
                                    <option value="V">V</option>
                                    <option value="E">E</option>
                                </select>
                                <input type="text" name="cedula" id="cedula" class="form-control bg-white" placeholder="Ej: 12345678" maxlength="8" oninput="this.value=this.value.replace(/[^0-9]/g,'')" required>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="select_tipo_personal" class="form-label fw-bold text-dark">Rol / Cargo Institucional</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-briefcase"></i></span>
                                <select name="id_rol" id="select_tipo_personal" class="form-select border-start-0 bg-white" required>
                                    <option value="" disabled selected>Seleccione el rol correspondiente...</option>
                                    <?php foreach ($roles_sistema as $rol): ?>
                                        <option value="<?php echo $rol['id_rol']; ?>"><?php echo htmlspecialchars($rol['nombre_rol']); ?></option>
                                    <?php endforeach; ?>
                                    
                                    <?php if ($mostrar_agregar_rol): ?>
                                        <option value="ADD_NEW_ROLE" class="text-danger fw-bold">+ Agregar Nuevo Rol...</option>
                                    <?php endif; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <h5 class="text-secondary border-bottom pb-2 mb-4 fw-semibold">
                        <i class="bi bi-person-badge me-2 text-primary"></i> 2. Datos Personales
                    </h5>

                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <label for="nombre" class="form-label fw-bold text-dark">Nombres</label>
                            <input type="text" name="nombre" id="nombre" class="form-control bg-white" placeholder="Ej: Juan Carlos" maxlength="25" required>
                        </div>
                        <div class="col-md-6">
                            <label for="apellido" class="form-label fw-bold text-dark">Apellidos</label>
                            <input type="text" name="apellido" id="apellido" class="form-control bg-white" placeholder="Ej: Pérez Rodríguez" maxlength="25" required>
                        </div>
                        <div class="col-md-6">
                            <label for="sexo" class="form-label fw-bold text-dark">Género / Sexo</label>
                            <select name="sexo" id="sexo" class="form-select bg-white" required>
                                <option value="" disabled selected>Seleccione...</option>
                                <option value="Masculino">Masculino</option>
                                <option value="Femenino">Femenino</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="telefono" class="form-label fw-bold text-dark">Número Telefónico</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted"><i class="bi bi-telephone"></i></span>
                                <input type="text" name="telefono" id="telefono" class="form-control bg-white" placeholder="Ej: 0412-1234567" maxlength="12" oninput="this.value=this.value.replace(/[^0-9]/g,'')">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label for="correo" class="form-label fw-bold text-dark">Correo Electrónico</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted"><i class="bi bi-envelope"></i></span>
                                <input type="email" name="correo" id="correo" class="form-control bg-white" placeholder="Ej: usuario@institucion.com">
                            </div>
                        </div>
                    </div>

                    <h5 class="text-secondary border-bottom pb-2 mb-4 fw-semibold">
                        <i class="bi bi-journal-bookmark me-2 text-primary"></i> 3. Información Académica y de Servicio
                    </h5>

                    <div class="row g-4 mb-5">
                        <div class="col-md-6">
                            <label for="nivel_academico" class="form-label fw-bold text-dark">Nivel Académico Máximo</label>
                            <select name="nivel_academico" id="nivel_academico" class="form-select bg-white">
                                <option value="Bachiller">Bachiller</option>
                                <option value="T.S.U.">T.S.U.</option>
                                <option value="Licenciado/a">Licenciado/a</option>
                                <option value="Ingeniero/a">Ingeniero/a</option>
                                <option value="Magister">Magister</option>
                                <option value="Doctorado">Doctorado</option>
                                <option value="N/A">No Aplica (N/A)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="anios_servicio" class="form-label fw-bold text-dark">Años de Servicio (Años Enteros)</label>
                            <input type="number" name="anios_servicio" id="anios_servicio" class="form-control bg-white" min="0" max="60" placeholder="Ej: 5">
                        </div>
                    </div>

                    <div class="row pt-2 border-top">
                        <div class="col-6">
                            <button type="reset" class="btn btn-outline-secondary w-100 py-2.5 rounded-3 fw-bold">
                                <i class="bi bi-eraser-fill me-1"></i> Limpiar Campos
                            </button>
                        </div>
                        <div class="col-6">
                            <button type="submit" class="btn btn-primary w-100 py-2.5 rounded-3 fw-bold shadow-sm">
                                <i class="bi bi-save-fill me-1"></i> Registrar Personal
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div id="modalNuevoRol" class="modal fade" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-dark text-white py-3">
                <h5 class="modal-title fw-bold"><i class="bi bi-gear-fill me-2 text-danger"></i> Configurar Nuevo Rol</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" id="btn_cerrar_modal_x"></button>
            </div>
            <form action="../Controlador/RolController.php?accion=guardar" method="POST">
                <div class="modal-body p-4">
                    <p class="text-muted small mb-4">El rol ingresado estará disponible inmediatamente en el formulario de registro general.</p>
                    <div class="mb-3">
                        <label for="nombre_rol" class="form-label fw-bold">Denominación del Rol</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted"><i class="bi bi-tag"></i></span>
                            <input type="text" name="nombre_rol" id="nombre_rol" class="form-control" placeholder="Ej: Personal Técnico, Coordinador" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" id="btn_cerrar_modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger px-4"><i class="bi bi-save"></i> Guardar Rol</button>
                </div>
            </form>
        </div>
    </div>
</div>
</main>

<?php if ($mostrar_agregar_rol): ?>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const selectPersonal = document.getElementById("select_tipo_personal");
    const modalNuevoRol = new bootstrap.Modal(document.getElementById("modalNuevoRol"));
    
    selectPersonal.addEventListener("change", function() {
        if (this.value === "ADD_NEW_ROLE") {
            modalNuevoRol.show();
        }
    });

    const restaurarSelect = () => { selectPersonal.value = ""; };
    document.getElementById("btn_cerrar_modal").addEventListener("click", restaurarSelect);
    document.getElementById("btn_cerrar_modal_x").addEventListener("click", restaurarSelect);
});
</script>
<?php endif; ?>

<?php include_once 'layouts/footer.php'; ?>