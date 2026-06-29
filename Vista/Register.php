<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registro de Usuario</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      margin: 0; padding: 0; height: 100vh;
      background: #e9ecef;
      display: flex; justify-content: center; align-items: center;
    }
    .register-card {
      background-color: rgba(233, 224, 224, 0.95);
      padding: 2rem; border-radius: 10px;
      box-shadow: 0 0.5rem 1rem rgba(146, 39, 39, 0.5);
      width: 100%; max-width: 450px;
    }
  </style>
</head>
<body>
  <div class="register-card">
    <h3 class="text-center mb-4">Registrar Usuario</h3>
    <?php if (isset($_GET['error'])): ?>
        <?php if ($_GET['error'] === 'password_corta'): ?>
            <div class="alert alert-danger">La contraseña debe tener al menos 6 caracteres.</div>
        <?php endif; ?>
    <?php endif; ?>
    <form action="../Controlador/RegisterController.php" method="POST">
      <div class="mb-3">
        <label for="nombre" class="form-label">Nombre completo</label>
        <input type="text" class="form-control" id="nombre" name="nombre" maxlength="25" required>
      </div>
      <div class="mb-3">
        <label for="correo" class="form-label">Correo electrónico</label>
        <input type="email" class="form-control" id="correo" name="correo" required>
      </div>
      <div class="mb-3">
        <label for="usuario" class="form-label">Usuario</label>
        <input type="text" class="form-control" id="usuario" name="usuario" required>
      </div>
      <div class="mb-3">
        <label for="password" class="form-label">Contraseña</label>
        <input type="password" class="form-control" id="password" name="password" required>
      </div>
      <div class="mb-3">
        <label for="confirmar" class="form-label">Confirmar contraseña</label>
        <input type="password" class="form-control" id="confirmar" name="confirmar" required>
      </div>
      <div class="mb-3">
        <label for="rol" class="form-label">Rol</label>
        <select class="form-control" id="rol" name="rol">
          <option value="Asistente">Asistente</option>
          <option value="Director">Director</option>
        </select>
      </div>
      <button type="submit" class="btn btn-success w-100 mb-2">Registrar</button>
      <a href="Login.php" class="btn btn-primary w-100">Volver al Inicio de Sesión</a>
    </form>
  </div>
</body>
</html>