<nav id="sidebarMenu" class="text-bg-dark">
  <div class="p-4">
    <h5 class="mb-4">Menú Principal</h5>
    <hr>
    <ul class="nav flex-column">
      
      <li class="nav-item">
        <a class="nav-link text-white d-flex justify-content-between align-items-center" 
           data-bs-toggle="collapse" href="#menuPersonal" role="button">
          <span><i class="bi bi-people-fill"></i> Personal</span>
          <i class="bi bi-chevron-down small"></i>
        </a>
        <div class="collapse" id="menuPersonal">
          <ul class="nav flex-column ms-3">

             <li class="nav-item">
        <a class="nav-link text-white" href="../Controlador/ListaPersonalControlador.php"> Gestionar Personal</a>
      </li>

          </ul>
        </div>
      </li>

      <li class="nav-item">
        <a class="nav-link text-white" href="../Controlador/GestionPeriodosControlador.php"><i class="bi bi-book"></i> Periodo Académico</a>
      </li>

      
      
      <li class="nav-item"><a class="nav-link text-white" href="../Controlador/HorarioControlador.php"><i class="bi bi-clock"></i> Horario</a></li>

      <li class="nav-item"><a class="nav-link text-white" href="../Controlador/AsistenciasControlador.php"><i class="bi bi-pencil-square"></i> Asistencias</a></li>
                 
      <li class="nav-item"><a class="nav-link text-white" href="../Controlador/ListaJustificativosControlador.php"><i class="bi bi-bar-chart-line"></i> Justificativos</a></li>
      <li class="nav-item">
        <a class="nav-link text-white" href="../Controlador/DashboardReportesControlador.php"><i class="bi bi-file-earmark-bar-graph"></i> Reporte</a>
      </li>

<?php if (isset($_SESSION['usuario_rol']) && strtolower($_SESSION['usuario_rol']) == 'director'): ?>
<li class="nav-item">
    <a class="nav-link text-white" href="../Controlador/CambiarPasswordControlador.php"><i class="bi bi-shield-lock-fill"></i> Cambiar Contraseña</a>
</li>
<li class="nav-item">
    <a class="nav-link text-white" href="../Controlador/NuevoUsuarioControlador.php"><i class="bi bi-person-plus-fill"></i> Nuevo Usuario</a>
</li>
<?php endif; ?>

      <li class="nav-item">
    <a class="nav-link text-danger fw-bold" href="../Controlador/LogoutController.php"><i class="bi bi-box-arrow-right"></i> Cerrar Sesion</a>
</li>
    </ul>
  </div>
</nav>

<div id="content">