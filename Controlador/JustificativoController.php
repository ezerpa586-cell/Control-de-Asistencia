<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['usuario'])) {
    header("Location: ../Vista/Login.php");
    exit();
}

require_once '../Modelo/Justificativo.php';
require_once __DIR__ . "/../../librerias/dompdf/autoload.inc.php";
require_once __DIR__ . "/../librerias/csrf_helper.php";

use Dompdf\Dompdf;
use Dompdf\Options;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validarTokenCSRF($_POST['csrf_token'] ?? '')) {
        header("Location: ../Vista/Justificativos.php?status=csrf");
        exit();
    }
}

$modelo = new JustificativoModel();

// ACCION 1: Búsqueda AJAX (GET)
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'buscar') {
    header('Content-Type: application/json');
    $cedula = isset($_GET['cedula']) ? $_GET['cedula'] : '';
    $response = ['success' => false];

    if (!empty($cedula)) {
        $personal = $modelo->buscarPersonal($cedula);
        if ($personal) {
            $response = [
                'success'  => true,
                'id'       => $personal['id'],
                'nombre'   => $personal['nombre'],
                'apellido' => $personal['apellido'],
                'tipo'     => $personal['tipo']
            ];
        }
    }
    echo json_encode($response);
    exit();
}

// ACCION 2: Guardar Justificativo (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_personal = $_POST['id_personal'];
    $tipo_personal = $_POST['tipo_personal']; 
    $causa = $_POST['causa'];
    $tipo_registro = $_POST['tipo_registro'] ?? 'FALTA'; 
    
    if ($_FILES["archivo"]["error"] !== UPLOAD_ERR_OK) {
        header("Location: ../Vista/Justificativos.php?status=error_archivo");
        exit();
    }

    $extension = strtolower(pathinfo($_FILES["archivo"]["name"], PATHINFO_EXTENSION));
    $permitidas = ['pdf', 'jpg', 'jpeg', 'png', 'gif', 'doc', 'docx'];
    if (!in_array($extension, $permitidas)) {
        header("Location: ../Vista/Justificativos.php?status=error_archivo");
        exit();
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime_type = finfo_file($finfo, $_FILES["archivo"]["tmp_name"]);
    finfo_close($finfo);
    $mime_permitidos = [
        'application/pdf',
        'image/jpeg', 'image/jpg', 'image/png', 'image/gif',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
    ];
    if (!in_array($mime_type, $mime_permitidos)) {
        header("Location: ../Vista/Justificativos.php?status=error_archivo");
        exit();
    }

    $max_tamano = 5 * 1024 * 1024;
    if ($_FILES["archivo"]["size"] > $max_tamano) {
        header("Location: ../Vista/Justificativos.php?status=error_archivo");
        exit();
    }

    $directorio = "../Vista/justificativos/";
    if (!file_exists($directorio)) {
        mkdir($directorio, 0777, true);
    }

    $extension = strtolower(pathinfo($_FILES["archivo"]["name"], PATHINFO_EXTENSION));
    $nombre_archivo = uniqid() . '_' . bin2hex(random_bytes(8)) . '.' . $extension;
    $ruta_final = $directorio . $nombre_archivo;

    if (move_uploaded_file($_FILES["archivo"]["tmp_name"], $ruta_final)) {
        $id_justificativo = $modelo->guardarJustificativo($id_personal, $causa, $nombre_archivo, $tipo_registro);
        
        if ($id_justificativo) {
            $personal_data = $modelo->buscarPersonal($id_personal);
            $nombre_personal = $personal_data ? $personal_data['nombre'] . ' ' . $personal_data['apellido'] : 'Personal';
            $tipo_str = $tipo_registro === 'RETRASO' ? 'RETRASO' : 'FALTA';
            $mensaje = "Nuevo justificativo por $tipo_str registrado para $nombre_personal";
            $modelo->crearNotificacion($id_justificativo, $mensaje);

            header("Location: ../Vista/Justificativos.php?msj=success");
            exit();
        }
    }
    header("Location: ../Vista/Justificativos.php?msj=error");
    exit();
}

// ACCION 3: Exportar el Reporte Filtrado a PDF (GET)
if (isset($_GET['accion']) && $_GET['accion'] === 'descargar_pdf_justificativos') {
    $fecha_inicio  = $_GET['fecha_inicio'] ?? null;
    $fecha_fin     = $_GET['fecha_fin'] ?? null;
    $tipo_registro = $_GET['tipo_registro'] ?? null;
    $busqueda      = $_GET['busqueda'] ?? null;

    $lista = $modelo->obtenerTodosJustificativos($fecha_inicio, $fecha_fin, $tipo_registro, $busqueda);

    $options = new Options();
    $options->set('isRemoteEnabled', true); 
    $dompdf = new Dompdf($options);

    ob_start();
    include "../Vista/pdf_justificativos.php"; 
    $html = ob_get_clean();

    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    $dompdf->stream("Reporte_Justificativos_Filtrado.pdf", ["Attachment" => true]);
    exit();
}

// ACCION 4: Aprobar/Reprobar justificativo (GET)
if (isset($_GET['action']) && in_array($_GET['action'], ['aprobar', 'reprobar']) && isset($_GET['id'])) {
    $es_director = isset($_SESSION['usuario_rol']) && strtolower($_SESSION['usuario_rol']) === 'director';
    if (!$es_director) {
        header("Location: ../Vista/lista_justificativos.php?status=solo_director");
        exit();
    }

    $estado = $_GET['action'] === 'aprobar' ? 'aprobado' : 'reprobado';
    $modelo->actualizarEstado($_GET['id'], $estado);
    $redirect = isset($_GET['from']) && $_GET['from'] === 'notificaciones' ? 'notificaciones' : '';
    $status = $estado === 'aprobado' ? 'aprobado' : 'reprobado';
    header("Location: ../Controlador/ListaJustificativosControlador.php?notif=$redirect&status=$status");
    exit();
}

// ACCION 5: Contar notificaciones pendientes (AJAX GET)
if (isset($_GET['action']) && $_GET['action'] === 'contar_notificaciones') {
    header('Content-Type: application/json');
    echo json_encode(['total' => $modelo->contarNotificacionesPendientes()]);
    exit();
}

// ACCION 6: Obtener notificaciones (AJAX GET)
if (isset($_GET['action']) && $_GET['action'] === 'listar_notificaciones') {
    header('Content-Type: application/json');
    $notificaciones = $modelo->obtenerNotificaciones();
    echo json_encode($notificaciones);
    exit();
}

// ACCION 7: Marcar notificación como leída (AJAX POST)
if (isset($_GET['action']) && $_GET['action'] === 'marcar_leida' && isset($_GET['id'])) {
    $modelo->marcarNotificacionLeida($_GET['id']);
    header('Content-Type: application/json');
    echo json_encode(['success' => true]);
    exit();
}

// ACCION 8: Marcar todas como leídas
if (isset($_GET['action']) && $_GET['action'] === 'marcar_todas_leidas') {
    $modelo->marcarTodasLeidas();
    header("Location: ../Controlador/ListaJustificativosControlador.php?notif=lista");
    exit();
}

// ACCION 9: Guardar fecha de reposo (AJAX POST)
if (isset($_GET['action']) && $_GET['action'] === 'set_reposo' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    $id = $_POST['id'] ?? 0;
    $fecha_fin = $_POST['fecha_fin'] ?? '';

    if ($id && $fecha_fin) {
        $result = $modelo->guardarFechaReposo($id, $fecha_fin);
        echo json_encode(['success' => $result]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Datos incompletos']);
    }
    exit();
}
