<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: 'Helvetica', sans-serif; }
        .header { text-align: center; border-bottom: 2px solid #333; margin-bottom: 20px; }
        .tabla { width: 100%; border-collapse: collapse; }
        .tabla th, .tabla td { border: 1px solid #000; padding: 8px; text-align: left; }
        .tabla th { background-color: #f2f2f2; }
        .resumen { margin: 20px 0; font-weight: bold; }
        .footer { position: fixed; bottom: 0; font-size: 10px; width: 100%; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h1>U.E. "Francisco Aristiguieta Badaracco"</h1>
        <h3>Reporte de Asistencia del día: <?= date('d/m/Y', strtotime($fecha_inicio)) ?> hasta el: <?= date('d/m/Y', strtotime($fecha_fin)) ?></h3>
    </div>

    <div class="resumen">
        RESUMEN: Presentes: <?= $stats['Presente'] ?> | Ausentes: <?= $stats['Ausente'] ?> | Retrasos: <?= $stats['Retraso'] ?>
    </div>

    <table class="tabla">
        <thead>
            <tr>
                <th>Nombre y Apellido</th>
                <th>Cargo</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($historial as $h): ?>
            <tr>
                <td><?= $h['nombre_completo'] ?></td>
                <td><?= $h['tipo'] ?></td>
                <td><?= $h['estado'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="footer">
       Reporte de Asistencia desde el: <?= date('d/m/Y', strtotime($fecha_inicio)) ?> hasta el: <?= date('d/m/Y', strtotime($fecha_fin)) ?>
    </div>
</body>
</html>