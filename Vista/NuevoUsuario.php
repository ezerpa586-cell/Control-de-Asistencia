<?php
include_once 'layouts/header.php';
include_once 'layouts/sidebard.php';
$status = $status ?? '';
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow border-0">
                <div class="card-header bg-danger text-white p-3">
                    <h5 class="card-title mb-0"><i class="bi bi-person-plus-fill me-2"></i> Nuevo Usuario del Sistema</h5>
                </div>
                <div class="card-body p-4">

                    <?php if ($status === 'success'): ?>
                        <div class="alert alert-success small"><i class="bi bi-check-circle-fill me-1"></i> Usuario registrado exitosamente.</div>
                    <?php elseif ($status === 'duplicado'): ?>
                        <div class="alert alert-warning small"><i class="bi bi-exclamation-triangle-fill me-1"></i> El nombre de usuario o correo ya existe.</div>
                    <?php elseif ($status === 'incompleto'): ?>
                        <div class="alert alert-danger small"><i class="bi bi-exclamation-circle-fill me-1"></i> Todos los campos son obligatorios.</div>
                    <?php elseif ($status === 'password_corta'): ?>
                        <div class="alert alert-danger small"><i class="bi bi-exclamation-triangle-fill me-1"></i> La contraseña debe tener al menos 6 caracteres.</div>
                    <?php elseif ($status === 'error'): ?>
                        <div class="alert alert-danger small"><i class="bi bi-x-circle-fill me-1"></i> Error al registrar. Intente de nuevo.</div>
                    <?php endif; ?>

                    <form method="POST" action="../Controlador/NuevoUsuarioControlador.php">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Nombre Completo</label>
                            <input type="text" name="nombre" class="form-control" required placeholder="Ej: María Pérez" maxlength="25">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Correo Electrónico</label>
                            <input type="email" name="correo" class="form-control" required placeholder="correo@ejemplo.com">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Usuario</label>
                            <input type="text" name="usuario" class="form-control" required placeholder="Nombre de inicio de sesión">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Contraseña</label>
                            <input type="password" name="password" class="form-control" required placeholder="Mínimo 6 caracteres" minlength="6">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Rol</label>
                            <select name="rol" class="form-select">
                                <option value="Asistente">Asistente</option>
                                <option value="Director">Director</option>
                            </select>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-danger py-2 fw-medium shadow-sm">
                                <i class="bi bi-save me-1"></i> Registrar Usuario
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once 'layouts/footer.php'; ?>
