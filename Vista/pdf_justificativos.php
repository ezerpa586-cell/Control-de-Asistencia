<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; }
        .title { font-size: 16px; font-weight: bold; color: #ca1010; }
        .table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .table th, .table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .table th { background-color: #212529; color: white; }
        .text-center { text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">REPORTE AUDITADO DE JUSTIFICATIVOS</div>
        <p>Sistema Aristiguieta Badaracco</p>
        <small>Generado el: <?= date('d/m/Y h:i A') ?></small>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>Fecha Emisión</th>
                <th>Cédula</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Cargo</th>
                <th>Tipo</th>
                <th>Motivo</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($lista as $j): ?>
            <tr>
                <td><?= date("d/m/Y", strtotime($j['fecha_registro'])) ?></td>
                <td><?= htmlspecialchars($j['cedula']) ?></td>
                <td><?= htmlspecialchars($j['nombre']) ?></td>
                <td><?= htmlspecialchars($j['apellido']) ?></td>
                <td><?= strtoupper(str_replace('_', ' ', $j['tipo_personal'])) ?></td>
                <td><?= strtoupper($j['tipo_registro']) ?></td>
                <td><?= htmlspecialchars($j['causa']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>