<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../Modelo/Justificativo.php';
require_once '../Modelo/Asist.php';

$id_personal = $_POST['id_personal'] ?? '';
$causa = trim($_POST['causa'] ?? '');
$tipo_registro = $_POST['tipo_registro'] ?? 'Salida Anticipada';

if (empty($id_personal) || empty($causa)) {
    header("Location: ../Vista/asistencia_vista.php?status=error");
    exit();
}

if (!isset($_FILES['archivo']) || $_FILES['archivo']['error'] !== UPLOAD_ERR_OK) {
    header("Location: ../Vista/asistencia_vista.php?status=error");
    exit();
}

$extension = strtolower(pathinfo($_FILES['archivo']['name'], PATHINFO_EXTENSION));
$permitidas = ['pdf', 'jpg', 'jpeg', 'png', 'gif', 'doc', 'docx'];
if (!in_array($extension, $permitidas)) {
    header("Location: ../Vista/asistencia_vista.php?status=error");
    exit();
}

$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime_type = finfo_file($finfo, $_FILES['archivo']['tmp_name']);
finfo_close($finfo);
$mime_permitidos = [
    'application/pdf',
    'image/jpeg', 'image/jpg', 'image/png', 'image/gif',
    'application/msword',
    'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
];
if (!in_array($mime_type, $mime_permitidos)) {
    header("Location: ../Vista/asistencia_vista.php?status=error");
    exit();
}

$max_tamano = 5 * 1024 * 1024;
if ($_FILES['archivo']['size'] > $max_tamano) {
    header("Location: ../Vista/asistencia_vista.php?status=error");
    exit();
}

$directorio = __DIR__ . "/../Vista/justificativos/";
if (!file_exists($directorio)) {
    mkdir($directorio, 0777, true);
}

$nombre_archivo = uniqid() . '_' . bin2hex(random_bytes(8)) . '.' . $extension;
$ruta_final = $directorio . $nombre_archivo;

if (!move_uploaded_file($_FILES['archivo']['tmp_name'], $ruta_final)) {
    header("Location: ../Vista/asistencia_vista.php?status=error");
    exit();
}

$modelo = new JustificativoModel();
$modelo->guardarJustificativo($id_personal, $causa, $nombre_archivo, $tipo_registro);

$horaActual = date('H:i:s');
$modeloAsist = new Asist();
$modeloAsist->guardarAsistencia($id_personal, 'Salida Anticipada', $horaActual);

header("Location: ../Vista/asistencia_vista.php?status=success_salida");
exit();
