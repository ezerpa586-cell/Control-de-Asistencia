<?php
$errorMsg = '';
if (isset($_GET['error'])) {
    if ($_GET['error'] === 'denied') {
        $errorMsg = "Acceso denegado, no cumple con el rol de Administrador.";
    } else {
        $errorMsg = "Usuario o contraseña incorrectos.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Inicio de Sesión</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  
<style>
/* 1. Botón Principal */
.btn-primary {
    background-color: #ca1010 !important; 
    border-color: #ff0000 !important;
    color: #ffffff !important;
}
.btn-primary:hover {
    background-color: #850505 !important; 
    border-color: #f30e0e !important;
}

/* 2. Botón Secundario o de Éxito */
.btn-success {
    background-color: #000000 !important; 
    border-color: #000000 !important;
    color: #ffffff !important;
}
.btn-success:hover {
    background-color: #000000 !important;
    border-color: #000000 !important;
}

/* 3. Estilo para los botones "Outline" */
.btn-outline-primary {
    color: #000000 !important;
    border-color: #000000 !important;
}
.btn-outline-primary:hover {
    background-color: #000000 !important;
    color: #ffffff !important;
}
</style>

  <style>
    body {
      margin: 0; padding: 0; min-height: 100vh;
      display: flex; justify-content: center; align-items: center;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      position: relative;
      overflow: hidden;
    }
    body::before {
      content: '';
      position: fixed;
      inset: -5px;
      background: url('img/institucion.png') center/cover fixed;
      filter: blur(3px);
      z-index: 0;
    }
    body::after {
      content: '';
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.15);
      z-index: 0;
    }
    .login-card {
      position: relative;
      z-index: 1;
      overflow: hidden;
    }
    .login-card {
      animation: viajeLuz 4s linear infinite;
    }
    @keyframes viajeLuz {
      0%, 100% { box-shadow: 0 -3px 12px #d32f2f, 0 0 0 transparent, 0 0 0 transparent, 0 0 0 transparent; }
      25%      { box-shadow: 0 0 0 transparent, 3px 0 12px #d32f2f, 0 0 0 transparent, 0 0 0 transparent; }
      50%      { box-shadow: 0 0 0 transparent, 0 0 0 transparent, 0 3px 12px #d32f2f, 0 0 0 transparent; }
      75%      { box-shadow: 0 0 0 transparent, 0 0 0 transparent, 0 0 0 transparent, -3px 0 12px #d32f2f; }
    }
    .login-card {
      background-color: #ffffff;
      padding: 2.5rem; 
      border-radius: 15px;
      border-top: 5px solid #d32f2f; 
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      width: 100%; max-width: 400px;
    }
    .btn-institucional {
      background-color: #000000;
      color: #ffffff;
      border: none;
      transition: 0.3s;
    }
    .btn-institucional:hover {
      background-color: #d32f2f; 
      color: white;
    }

    .logo-img {
      max-width: 120px; 
      height: auto;
      margin-bottom: 1rem;
      filter: drop-shadow(0 4px 6px rgba(0,0,0,0.1));
    }

    .institucion-titulo {
      color: #333;
      font-weight: 700;
      font-size: 1.2rem;
      text-transform: uppercase;
    }
    .form-control:focus {
      border-color: #d32f2f;
      box-shadow: 0 0 0 0.25rem rgba(211, 47, 47, 0.1);
    }
  </style>

</head>
<body>
  <div class="login-card text-center">

  <img src="img/logo.png" alt="Logo Escuela" class="logo-img">

    
    <h3 class="institucion-titulo mt-2 mb-4">U.E. "Francisco Aristiguieta Badaracco"</h3>

    <?php if ($errorMsg): ?>
      <div class="alert alert-danger" role="alert"><?php echo $errorMsg; ?></div>
    <?php endif; ?>

    <form action="../Controlador/LoginController.php" method="POST">
      <div class="mb-3 text-start">
        <label for="usuario" class="form-label">Usuario</label>
        <input type="text" name="usuario" class="form-control" id="usuario" placeholder="Ingresa tu usuario" required>
      </div>
      
      <div class="mb-4 text-start">
        <label for="password" class="form-label">Contraseña</label>
        <div class="input-group">
          <input type="password" name="password" class="form-control" id="password" placeholder="••••••••" required>
          <button class="btn btn-outline-secondary" type="button" id="btnTogglePassword" onclick="togglePasswordVisibility()">
            <i id="eyeIcon" class="bi bi-eye"></i>
          </button>
        </div>
      </div>

      <button type="submit" class="btn btn-primary w-100 mb-2">Entrar</button>

      <a href="asistencia_vista.php" class="btn btn-institucional w-100">Asistencia</a>

      <div class="mt-3 text-center">
        <a href="RecuperarPassword.php" style="font-size: 0.85rem; color: #0d6efd;">Olvidé mi contraseña</a>
      </div>

    </form>
  </div>

  <script>
  function togglePasswordVisibility() {
      const passwordInput = document.getElementById('password');
      const eyeIcon = document.getElementById('eyeIcon');
      
      if (passwordInput.type === 'password') {
          passwordInput.type = 'text';
          eyeIcon.className = 'bi bi-eye-slash';
      } else {
          passwordInput.type = 'password';
          eyeIcon.className = 'bi bi-eye';
      }
  }

  setTimeout(function() {
      document.querySelectorAll('.alert:not([data-permanent])').forEach(function(alert) {
          alert.classList.add('alert-hiding');
          setTimeout(function() {
              var bsAlert = new bootstrap.Alert(alert);
              bsAlert.close();
          }, 500);
      });
  }, 5000);

  </script>
  <style>.alert { transition: opacity 0.5s ease, transform 0.5s ease; } .alert.alert-hiding { opacity: 0; transform: translateY(-10px); }</style>
</body>
</html>