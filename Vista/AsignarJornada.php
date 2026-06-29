<?php 
// Vista/AsignarJornada.php
include_once 'layouts/header.php';
include_once 'layouts/sidebard.php';

// NOTA MVC: La variable $bloques ahora es enviada directamente por el HorarioControlador.php
$bloques = $bloques ?? [];
$status = $status ?? '';
?>

<main class="container mt-4">
    <div class="card shadow border-0">
        <div class="card-header bg-primary text-white">
            <h4><i class="bi bi-person-badge"></i> Asignar Jornada Laboral</h4>
        </div>
        <div class="card-body">
            <?php if ($status === 'success'): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">Jornada guardada correctamente.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            <?php elseif ($status === 'csrf'): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">Error de seguridad: Token inválido. Intente nuevamente.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            <?php endif; ?>
            <form action="../Controlador/HorarioController.php?accion=asignar_jornada" method="POST">
                <?php echo campoCSRF(); ?>
                <div class="mb-4 col-md-5">
                    <label class="form-label">Cédula del Personal</label>
                    <input type="text" name="cedula" class="form-control" placeholder="Ej: 12345678" maxlength="8" oninput="this.value=this.value.replace(/[^0-9]/g,'')" required>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover border">
                        <thead class="table-light">
                            <tr>
                                <th>Día</th>
                                <th>Bloque de Horario (Definidos en Gestión)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $dias = ["Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado"];
                            foreach($dias as $dia): 
                            ?>
                            <tr>
                                <td class="align-middle"><strong><?= $dia ?></strong></td>
                                <td>
                                    <select name="horario[<?= $dia ?>]" class="form-select">
                                        <option value="">-- No Labora / Libre --</option>
                                        <?php foreach($bloques as $b): ?>
                                            <option value="<?= $b['id_horario'] ?>">
                                                <?= htmlspecialchars($b['nombre_horario'] ?? 'Bloque') ?> (<?= $b['hora_entrada'] ?> - <?= $b['hora_salida'] ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <button type="submit" class="btn btn-primary w-100 mt-3">Guardar Horario Semanal</button>
            </form>
        </div>
    </div>
</main>
<?php include_once 'layouts/footer.php'; ?>