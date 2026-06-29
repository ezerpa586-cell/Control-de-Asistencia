<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Recuperar Contraseña</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      margin: 0; padding: 0; min-height: 100vh;
      background: #f8f9fa;
      display: flex; justify-content: center; align-items: center;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .recovery-card {
      background-color: #ffffff;
      padding: 2.5rem;
      border-radius: 15px;
      border-top: 5px solid #d32f2f;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      width: 100%; max-width: 450px;
    }
    .form-control:focus {
      border-color: #d32f2f;
      box-shadow: 0 0 0 0.25rem rgba(211, 47, 47, 0.1);
    }
  </style>
</head>
<body>
  <div class="recovery-card">
    <div class="text-center mb-4">
      <i class="bi bi-key text-danger" style="font-size: 3rem;"></i>
      <h4 class="fw-bold mt-2">Recuperar Contraseña</h4>
      <p class="text-muted small">Ingrese sus datos para restablecer su contraseña</p>
    </div>

    <?php if (isset($_GET['recuperado'])): ?>
      <div class="alert alert-success" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> Contraseña restablecida.<br>
        <strong>Nueva contraseña:</strong> <span class="fw-bold text-danger"><?php echo htmlspecialchars($_GET['recuperado']); ?></span><br>
        <small class="text-muted">Inicie sesión y cámbiela desde el panel de administración.</small>
      </div>
      <div class="text-center mt-3">
        <a href="Login.php" class="btn btn-dark w-100">Volver al Inicio de Sesión</a>
      </div>
    <?php elseif (isset($_GET['error_recuperar'])): ?>
      <div class="alert alert-danger" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i> Usuario o correo no coinciden con nuestros registros.
      </div>
    <?php endif; ?>

    <?php if (!isset($_GET['recuperado'])): ?>
    <form action="../Controlador/RecuperarPasswordControlador.php" method="POST">
      <div class="mb-3">
        <label class="form-label fw-semibold text-secondary">Usuario</label>
        <input type="text" name="usuario" class="form-control" required>
      </div>
      <div class="mb-4">
        <label class="form-label fw-semibold text-secondary">Correo Electrónico</label>
        <input type="email" name="correo" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-danger w-100 fw-semibold py-2"><i class="bi bi-arrow-repeat me-1"></i> Restablecer</button>
    </form>
    <div class="text-center mt-3">
      <a href="Login.php" class="text-decoration-none small text-muted"><i class="bi bi-arrow-left"></i> Volver al inicio de sesión</a>
    </div>
    <?php endif; ?>
  </div>
</body>
</html>
