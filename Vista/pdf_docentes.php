<h3>Nómina del Personal Docente</h3>
<table>
    <tr><th>Cédula</th><th>Nombre</th><th>Nivel Académico</th></tr>
    <?php foreach ($nomina_completa as $p): ?>
    <tr>
        <td><?= $p['cedula'] ?></td>
        <td><?= $p['apellido'] . " " . $p['nombre'] ?></td>
        <td><?= $p['nivel_academico'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>