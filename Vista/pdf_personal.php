<style>
    table { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid #000; padding: 8px; }
</style>
<h3>Nómina General</h3>
<table>
    <tr><th>Cédula</th><th>Nombre</th><th>Cargo</th></tr>
    <?php foreach ($nomina_completa as $p): ?>
    <tr>
        <td><?= $p['cedula'] ?></td>
        <td><?= $p['apellido'] . " " . $p['nombre'] ?></td>
        <td><?= $p['tipo_personal'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>