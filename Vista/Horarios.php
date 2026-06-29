<?php 
  include_once 'layouts/header.php'; 
  include_once 'layouts/sidebard.php'; 

  $horarios = $horarios ?? [];
?>

<main class="container mt-4">
    <div class="d-flex justify-content-between align-items-center border-bottom pb-2">
        <h2><i class="bi bi-clock-history"></i> Gestión de Horarios</h2> 
        <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#modalHorario">
            <i class="bi bi-plus-lg"></i> Definir Horario
        </button>
    </div>

    <div class="table-responsive mt-3">
      <table class="table table-hover text-center">
        <thead class="table-dark">
          <tr>
            <th>Descripción</th>
            <th>Entrada</th>
            <th>Salida</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
            <?php foreach($horarios as $h): ?>
            <tr>
                <td><?= $h['nombre_horario'] ?></td>
                <td><span class="badge bg-success"><?= $h['hora_entrada'] ?></span></td>
                <td><span class="badge bg-danger"><?= $h['hora_salida'] ?></span></td>
                <td>
                    <div class="btn-group">
                        <button class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></button>
                        <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
      </table>
    </div>
</main>

<div class="modal fade" id="modalHorario" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form action="../Controlador/HorarioController.php?accion=registrar_bloque" method="POST" class="modal-content">
          <?php echo campoCSRF(); ?>
      <div class="modal-header">
        <h5 class="modal-title">Nuevo Horario Laboral</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label">Nombre del Horario (ej. Turno Mañana)</label>
          <input type="text" name="nombre_horario" class="form-control" required>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Hora Entrada</label>
                <input type="time" name="hora_entrada" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Hora Salida</label>
                <input type="time" name="hora_salida" class="form-control" required>
            </div>
        </div>
        </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary w-100">Guardar Horario</button>
      </div>
    </form>
  </div>
</div>

<?php include_once 'layouts/footer.php'; ?>