<?php 
// Vista/DashboardReportes.php
include_once 'layouts/header.php'; 
include_once 'layouts/sidebard.php'; 
?>

<style>
    /* Estilos estandarizados para tus tarjetas de navegación rápidas */
    .card-menu {
        transition: transform 0.2s, box-shadow 0.2s;
        cursor: pointer;
        border: none;
        border-radius: 10px;
        color: white;
        text-decoration: none;
        display: block;
        overflow: hidden;
    }
    
    .card-menu:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        color: white;
    }

    .bg-negro {
        background-color: #1e2229 !important;
    }

    .card-body-custom {
        padding: 2.5rem 1.5rem;
        text-align: center;
    }

    .card-title-custom {
        font-size: 1.5rem;
        font-weight: bold;
        margin: 0 0 0.5rem 0;
    }

    .card-desc {
        max-height: 0;
        opacity: 0;
        transition: max-height 0.4s ease, opacity 0.4s ease, margin 0.4s ease;
        margin: 0;
        font-size: 0.9rem;
        color: #ccc;
        line-height: 1.4;
        overflow: hidden;
    }

    .card-menu:hover .card-desc {
        max-height: 80px;
        opacity: 1;
        margin-top: 0.75rem;
    }
</style>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0 fw-bold text-dark">
            <i class="bi bi-graph-up-arrow me-2"></i> Panel de Reportes por Categoría
        </h2>
    </div>
    <hr class="mb-5 text-muted">

    <div class="row g-4 justify-content-center">
        
        <div class="col-md-4">
            <a href="../Controlador/ReportesControlador.php" class="card card-menu bg-negro shadow-sm">
                <div class="card-body card-body-custom">
                    <i class="bi bi-calendar-check fs-1 d-block mb-2"></i>
                    <h3 class="card-title-custom">Asistencias</h3>
                    <p class="card-desc">Consulte y filtre el historial de entrada y salida del personal por rango de fechas, cargo y estado.</p>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="../Controlador/ListaJustificativosControlador.php" class="card card-menu bg-negro shadow-sm">
                <div class="card-body card-body-custom">
                    <i class="bi bi-file-earmark-text fs-1 d-block mb-2"></i>
                    <h3 class="card-title-custom">Justificativos</h3>
                    <p class="card-desc">Revise y filtre las solicitudes de justificación por inasistencia o retraso del personal.</p>
                </div>
            </a>
        </div>

    </div>
</div>

<?php include_once 'layouts/footer.php'; ?>