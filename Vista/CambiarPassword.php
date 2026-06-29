<?php 
// Vista/CambiarPassword.php
include_once 'layouts/header.php'; 
include_once 'layouts/sidebard.php'; 

// NOTA MVC: Estas variables ahora son suministradas por CambiarPasswordControlador.php
$lista_usuarios = $lista_usuarios ?? [];
$rol_actual = $rol_actual ?? '';
$nombre_actual = $nombre_actual ?? '';
?>

<main class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow border-0">
                <div class="card-header bg-danger text-white p-3">
                    <h5 class="card-title mb-0"><i class="bi bi-shield-lock-fill me-2"></i> Gestión de Seguridad: Modificar Contraseñas</h5>
                </div>
                <div class="card-body p-4">
                    
                    <?php if ($status === 'success'): ?>
                        <div class="alert alert-success small mb-3"><i class="bi bi-check-circle-fill me-1"></i> ¡Contraseña actualizada exitosamente!</div>
                    <?php elseif ($status === 'error_match'): ?>
                        <div class="alert alert-danger small mb-3"><i class="bi bi-exclamation-triangle-fill me-1"></i> Las nuevas contraseñas no coinciden.</div>
                    <?php elseif ($status === 'error_auth'): ?>
                        <div class="alert alert-danger small mb-3"><i class="bi bi-shield-slash-fill me-1"></i> Su contraseña de confirmación actual es incorrecta.</div>
                    <?php elseif ($status === 'error_db'): ?>
                        <div class="alert alert-warning small mb-3"><i class="bi bi-hdd-network-fill me-1"></i> Error interno al procesar el cambio en la base de datos.</div>
                    <?php endif; ?>

                    <div id="error_js" class="alert alert-danger small d-none mb-3">
                        <i class="bi bi-exclamation-circle-fill me-1"></i> Las contraseñas escritas no coinciden. Verifique por favor.
                    </div>

                    <form action="../Controlador/procesar_cambio_password.php" method="POST" id="formPassword">
                        
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Seleccionar Cuenta a Modificar</label>
                            <select name="id_usuario_cambiar" class="form-select" required>
                                <option value="">-- Elija un usuario del sistema --</option>
                                <?php foreach ($lista_usuarios as $user): ?>
                                    <?php if ($rol_actual == 'Director' || $user['usuario'] == $_SESSION['usuario']): ?>
                                        <option value="<?= $user['id'] ?>">
                                            <?= htmlspecialchars($user['nombre']) ?> (<?= htmlspecialchars($user['usuario']) ?>) - [<?= htmlspecialchars($user['rol']) ?>]
                                        </option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Nueva Contraseña</label>
                            <input type="password" name="password_nueva" id="password_nueva" class="form-control" required placeholder="Mínimo 6 caracteres">
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Repetir Nueva Contraseña</label>
                            <input type="password" name="password_confirmar" id="password_confirmar" class="form-control" required placeholder="Confirme la nueva contraseña">
                        </div>

                        <hr class="text-muted my-4">

                        <div class="mb-4 p-3 bg-light rounded border border-danger-subtle">
                            <label class="form-label small fw-semibold text-danger"><i class="bi bi-shield-fill-check"></i> Contraseña de Confirmación</label>
                            <input type="password" name="password_admin_actual" class="form-control" required placeholder="Ingrese SU contraseña actual para autorizar">
                            <span class="text-muted d-block mt-1" style="font-size: 0.75rem;">Por seguridad, confirme su contraseña actual para aplicar los cambios a la cuenta seleccionada.</span>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-danger py-2 fw-medium shadow-sm">
                                <i class="bi bi-arrow-clockwise me-1"></i> Aplicar Cambio de Contraseña
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
document.getElementById('formPassword').addEventListener('submit', function(e) {
    const nueva = document.getElementById('password_nueva').value;
    const confirmar = document.getElementById('password_confirmar').value;
    const errorDiv = document.getElementById('error_js');

    if (nueva !== confirmar) {
        e.preventDefault();
        errorDiv.classList.remove('d-none');
    } else {
        errorDiv.classList.add('d-none');
    }
});
</script>

<?php include_once 'layouts/footer.php'; ?>