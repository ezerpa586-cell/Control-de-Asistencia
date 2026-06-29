<?php
include_once 'layouts/header.php'; 
include_once 'layouts/sidebard.php'; 

$status = $_GET['status'] ?? '';
?>

<?php if ($status === 'denied'): ?>
<div class="container mt-3">
    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm border-0" role="alert">
        <i class="bi bi-shield-exclamation-fill fs-5"></i> Acceso denegado, no cumple con el rol de Administrador.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
</div>
<?php endif; ?>

<div class="container py-4 animacion-entrada">
    
    


<main class="container mt-5">
    <div class="card shadow-lg border-0 overflow-hidden" style="border-radius: 20px;">
      <div class="row g-0">
        <div class="col-md-4 d-none d-md-flex align-items-center justify-content-center" style="background: linear-gradient(135deg, #d32f2f 0%, #b71c1c 100%);">
            <i class="bi bi-mortarboard-fill text-white" style="font-size: 8rem; opacity: 0.9;"></i>
        </div>
        <div class="col-md-8 bg-white">
          <div class="card-body p-5">
            <h1 class="display-5 fw-bold text-dark">¡Bienvenido!</h1>
            <h4 class="text-danger fw-light">Sistema de Gestión Escolar</h4>
            <hr class="my-4" style="width: 50px; height: 3px; background-color: #000; opacity: 1;">
            <p class="lead text-secondary">
                U.E. "Francisco Aristiguieta Badaracco"<br>
                <small class="text-muted">Gestión de personal, grados y asistencia académica.</small>
            </p>
            <div class="d-grid gap-2 d-md-flex justify-content-md-start mt-4">
              <a href="../Controlador/AsistenciasControlador.php" class="btn btn-dark px-4 py-2 shadow-sm">
                <i class="bi bi-calendar-check me-2"></i>Verificar Asistencia
              </a>
              <a href="../Controlador/ReportesControlador.php" class="btn btn-outline-danger px-4 py-2">
                <i class="bi bi-file-earmark-bar-graph me-2"></i>Ver Reportes
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="row mt-4 g-3">
        <div class="col-md-4 text-center">
            <div class="p-3 bg-white shadow-sm border-bottom border-danger border-3 rounded">
                <h3 class="text-dark">12</h3>
                <p class="text-muted small mb-0">GRADOS ACTIVOS</p>
            </div>
        </div>
        <div class="col-md-4 text-center">
            <div class="p-3 bg-white shadow-sm border-bottom border-dark border-3 rounded">
                <h3 class="text-dark">45</h3>
                <p class="text-muted small mb-0">DOCENTES</p>
            </div>
        </div>
        <div class="col-md-4 text-center">
            <div class="p-3 bg-white shadow-sm border-bottom border-danger border-3 rounded">
                <h3 class="text-dark">89%</h3>
                <p class="text-muted small mb-0">ASISTENCIA HOY</p>
            </div>
        </div>
    </div>

</div>

</main>

<?php include_once 'layouts/footer.php'; ?>