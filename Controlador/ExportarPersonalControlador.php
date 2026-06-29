<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['usuario'])) {
    header("Location: ../Vista/Login.php");
    exit();
}
header('Content-Type: text/html; charset=utf-8');
echo "\xEF\xBB\xBF";

require_once '../Modelo/conexion.php';
$db = Conexion::conectar();

$filtro_tipo = !empty($_GET['filtro_tipo']) ? $_GET['filtro_tipo'] : '';
$filtro_sexo = !empty($_GET['filtro_sexo']) ? $_GET['filtro_sexo'] : '';
$filtro_nivel = !empty($_GET['filtro_nivel']) ? $_GET['filtro_nivel'] : '';
$busqueda    = !empty($_GET['busqueda']) ? $_GET['busqueda'] : '';

$sql = "SELECT r.nombre_rol AS tipo_personal, p.cedula, p.nombre, p.apellido, p.sexo, p.telefono, p.correo, p.nivel_academico
        FROM personal p
        INNER JOIN roles_personal r ON p.id_rol = r.id_rol
        WHERE 1=1";
$params = [];

if (!empty($filtro_tipo))  { $sql .= " AND r.nombre_rol = ?"; $params[] = $filtro_tipo; }
if (!empty($filtro_sexo))  { $sql .= " AND p.sexo = ?"; $params[] = $filtro_sexo; }
if (!empty($filtro_nivel)) { $sql .= " AND p.nivel_academico = ?"; $params[] = $filtro_nivel; }
if (!empty($busqueda))     { $sql .= " AND (p.nombre LIKE ? OR p.cedula LIKE ?)"; $params[] = "%$busqueda%"; $params[] = "%$busqueda%"; }

$stmt = $db->prepare($sql);
$stmt->execute($params);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Reporte_Personal_" . date('Y-m-d') . ".xls");
header("Pragma: no-cache");
header("Expires: 0");

echo "<table border='1'><tr><th>Tipo</th><th>Cédula</th><th>Nombre</th><th>Apellido</th><th>Sexo</th><th>Nivel</th></tr>";
foreach ($data as $row) {
    echo "<tr><td>" . htmlspecialchars($row['tipo_personal']) . "</td><td>" . htmlspecialchars($row['cedula']) . "</td><td>" . htmlspecialchars($row['nombre']) . "</td><td>" . htmlspecialchars($row['apellido']) . "</td><td>" . htmlspecialchars($row['sexo']) . "</td><td>" . htmlspecialchars($row['nivel_academico']) . "</td></tr>";
}
echo "</table>";
