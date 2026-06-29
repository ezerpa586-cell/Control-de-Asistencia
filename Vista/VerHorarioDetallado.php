<?php
  include_once 'layouts/header.php'; 
  include_once 'layouts/sidebard.php'; 

  $cedula      = $cedula ?? '';
  $id_periodo  = $id_periodo ?? '';
  $id_grado    = $id_grado ?? '';
  $grado_nom   = $grado_nom ?? 'Grado/Sección';
  $periodo_nom = $periodo_nom ?? 'Periodo';
  $docente_nombre = $docente_nombre ?? 'DOCENTE';
  $horarios    = $horarios ?? [];
  $dias        = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes'];
  $agenda      = $agenda ?? [];
?>

<div class="flex-grow-1 p-4 bg-white m-3 rounded shadow-sm">
    <div class="text-center mb-4">
        <h2 class="fw-bold text-dark mb-3" style="letter-spacing: 0.5px;"><?php echo htmlspecialchars($docente_nombre); ?></h2>
        
        <div class="d-flex justify-content-center gap-2 flex-wrap mb-4">
            <span class="badge bg-dark px-3 py-2 fw-semibold" style="font-size: 13px;">C.I: <?php echo htmlspecialchars($cedula); ?></span>
            <span class="badge bg-primary px-3 py-2 fw-semibold" style="font-size: 13px;">AÑO: <?php echo htmlspecialchars($grado_nom); ?></span>
            <span class="badge bg-secondary px-3 py-2 fw-semibold" style="font-size: 13px;">PERIODO: <?php echo htmlspecialchars($periodo_nom); ?></span>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered text-center align-middle tbl-horario-print" style="border: 2px solid #333; width: 100%; table-layout: fixed;">
            <thead>
                <tr style="background-color: #ffffff; border-bottom: 3px solid #333;">
                    <th class="fw-bold text-dark py-3" style="width: 15%; font-size: 14px; border: 2px solid #333;">HORA</th>
                    <?php foreach ($dias as $d): ?>
                        <th class="fw-bold text-dark py-3" style="font-size: 14px; border: 2px solid #333;"><?php echo strtoupper($d); ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php 
                $celdas_omitidas = []; 

                foreach ($horarios as $index => $h): 
                    $id_h = $h['id_horario'];
                ?>
                    <tr style="height: 70px;">
                        <td class="fw-bold text-dark" style="font-size: 13px; border: 2px solid #333; background-color: #fafafa;">
                            <?php 
                                $entrada = date("H:i", strtotime($h['hora_entrada']));
                                $salida = date("H:i", strtotime($h['hora_salida']));
                                echo "$entrada - $salida"; 
                            ?>
                        </td>
                        
                        <?php foreach ($dias as $d): 
                            if (isset($celdas_omitidas[$id_h][$d])) {
                                continue;
                            }

                            if (isset($agenda[$id_h][$d])): 
                                $asig = $agenda[$id_h][$d];
                                
                                $rowspan = 1;
                                $sig_index = $index + 1;

                                while (isset($horarios[$sig_index])) {
                                    $id_sig_h = $horarios[$sig_index]['id_horario'];
                                    
                                    if (isset($agenda[$id_sig_h][$d]) && !empty($agenda[$id_sig_h][$d]['nombre_materia'])) {
                                        if ($agenda[$id_sig_h][$d]['nombre_materia'] == $asig['nombre_materia']) {
                                            $rowspan++; 
                                            $celdas_omitidas[$id_sig_h][$d] = true; 
                                            $sig_index++;
                                            continue;
                                        }
                                    }
                                    break;
                                }
                                ?>
                                <td rowspan="<?php echo $rowspan; ?>" class="p-2" style="border: 2px solid #333; background-color: #ffffff; vertical-align: middle;">
                                    <div class="px-2 py-3 rounded border" style="background-color: #f1f5f9; border-color: #cbd5e1 !important;">
                                        <a href="#" class="fw-bold text-primary text-decoration-none d-block" style="font-size: 13px; transition: color 0.2s;">
                                            <?php echo htmlspecialchars($asig['nombre_materia']); ?>
                                        </a>
                                    </div>
                                </td>
                            <?php else: ?>
                                <td style="border: 2px solid #333; background-color: #ffffff;"></td>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-4 d-flex gap-2">
        <button onclick="window.print();" class="btn btn-dark px-4 d-flex align-items-center bg-dark" style="border:none;">
            <i class="bi bi-printer-fill me-2"></i> Imprimir
        </button>
        <a href="../Controlador/SeleccionarGradoHorarioControlador.php?cedula=<?php echo urlencode($cedula); ?>&id_periodo=<?php echo urlencode($id_periodo); ?>&periodo_nom=<?php echo urlencode($periodo_nom); ?>" class="btn btn-secondary px-4">
            Regresar
        </a>
    </div>
</div>

<style>
.text-primary:hover {
    color: #0f172a !important;
}

@media print {
    body * {
        visibility: hidden;
    }
    .tbl-horario-print, .tbl-horario-print * {
        visibility: visible;
    }
    .tbl-horario-print {
        position: absolute;
        left: 0;
        top: 100px;
        width: 100% !important;
    }
}
</style>

<?php include_once 'layouts/footer.php'; ?>
