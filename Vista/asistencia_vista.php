<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro Autónomo - Asistencia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        body {
            background-color: #f8f9fa;
        }
        .card-asistencia {
            border-top: 5px solid #d32f2f; /* Rojo institucional */
            max-width: 450px;
            width: 100%;
            margin-top: 80px;
        }
        .btn-enviar { 
            background-color: #000; \r
            color: #fff; \r
            border: none; \r
            transition: 0.3s;\r
        }\r
        .btn-enviar:hover { \r
            background-color: #d32f2f; \r
            color: #fff; \r
        }\r
        .logo-img {
            width: 80px;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100">

    <div class="card card-asistencia shadow p-4 text-center bg-white rounded">
        <div class="mb-3">
            <h4 class="mt-2 fw-bold text-dark">Control de Asistencia</h4>
            <p class="text-muted small">Por favor, ingrese su cédula de identidad</p>
        </div>

        <?php if (isset($_GET['status'])): ?>
            <?php if ($_GET['status'] == 'success_entrada'): ?>
                <div class="alert alert-success d-flex align-items-center small" role="alert">
                    <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                    <div>¡Entrada registrada con éxito! Bienvenido(a).</div>
                </div>
            <?php elseif ($_GET['status'] == 'success_salida'): ?>
                <div class="alert alert-info d-flex align-items-center small" role="alert">
                    <i class="bi bi-info-circle-fill me-2 fs-5"></i>
                    <div>¡Salida registrada con éxito! Que tenga un feliz día.</div>
                </div>
            <?php elseif ($_GET['status'] == 'antes_horario'): ?>
                <div class="alert alert-warning d-flex align-items-center small" role="alert" data-permanent="true">
                    <i class="bi bi-clock me-2 fs-5"></i>
                    <div>Espere su hora de entrada a las <?php echo htmlspecialchars($_GET['hora_entrada'] ?? ''); ?></div>
                </div>
            <?php elseif ($_GET['status'] == 'error'): ?>
                <div class="alert alert-danger d-flex align-items-center small" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                    <div>La cédula ingresada no se encuentra registrada en el sistema.</div>
                </div>
            <?php elseif ($_GET['status'] == 'salida_anticipada'): ?>
                <div class="alert alert-warning d-flex align-items-center small" role="alert">
                    <i class="bi bi-clock-history me-2 fs-5"></i>
                    <div>Se detectó un intento de salida antes de culminar la jornada asignada.</div>
                </div>
            <?php elseif ($_GET['status'] == 'cedula_invalida'): ?>
                <div class="alert alert-danger d-flex align-items-center small" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                    <div>La cédula ingresada no es válida. Debe contener entre 6 y 8 dígitos.</div>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <form action="../Controlador/procesar_asistencia.php" method="POST" class="mt-2 text-start">
            <div class="mb-3">
                <label for="cedula" class="form-label fw-bold text-secondary">Cédula del Trabajador</label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted"><i class="bi bi-card-text"></i></span>
                    <input type="text" name="cedula" id="cedula" class="form-control form-control-lg text-center" placeholder="Ej: 12345678" maxlength="8" oninput="this.value=this.value.replace(/[^0-9]/g,'')" autofocus required>
                </div>
            </div>
            <button type="submit" class="btn btn-enviar btn-lg w-100 fw-bold py-2 mt-2">
                <i class="bi bi-box-arrow-in-right me-2"></i> Registrar Carga
            </button>
        </form>

        <div class="text-center mt-4 border-top pt-3">
            <a href="Login.php" class="text-decoration-none small text-muted"><i class="bi bi-arrow-left"></i> Volver al Sistema Central</a>
        </div>
    </div>

    <div class="modal fade" id="modalSalidaAnticipada" data-bs-backdrop="static" tabindex="-1" aria-labelledby="modalSalidaLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <form action="../Controlador/procesar_justificativo.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id_personal" id="modal_id_personal">
                    <input type="hidden" name="tipo_personal" id="modal_tipo_personal">
                    <input type="hidden" name="tipo_registro" value="Salida Anticipada">

                    <div class="modal-header bg-warning text-dark">
                        <h5 class="modal-title fw-bold" id="modalSalidaLabel"><i class="bi bi-exclamation-triangle-fill me-2"></i> Justificación Obligatoria</h5>
                    </div>
                    <div class="modal-body text-start text-dark">
                        <p class="small text-muted">Usted está intentando registrar su salida antes de la hora estipulada en su planificación. Por favor, indique el motivo:</p>
                        <textarea name="causa" class="form-control mb-3" rows="3" placeholder="Indique la causa médica, institucional o personal..." required></textarea>
                        
                        <label class="form-label fw-bold small text-secondary">Adjuntar evidencia digital (JPG / PDF):</label>
                        <input type="file" name="archivo" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="submit" class="btn btn-warning fw-bold text-dark">Guardar Justificación</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Mantiene el foco automático en el input de la cédula para lectores ópticos
        document.getElementById('cedula').addEventListener('blur', function() {
            setTimeout(() => this.focus(), 10);
        });

        // Al cargar la página, verificamos si hay una solicitud de salida anticipada mediante URL
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('status') === 'salida_anticipada') {
            document.getElementById('modal_id_personal').value = urlParams.get('id');
            document.getElementById('modal_tipo_personal').value = urlParams.get('tipo');
            var myModal = new bootstrap.Modal(document.getElementById('modalSalidaAnticipada'));
            myModal.show();
        }
    </script>
    <style>.alert { transition: opacity 0.5s ease, transform 0.5s ease; } .alert.alert-hiding { opacity: 0; transform: translateY(-10px); }</style>
    <script>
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
</body>
</html>