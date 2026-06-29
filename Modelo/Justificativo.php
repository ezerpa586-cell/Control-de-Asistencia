<?php
require_once __DIR__ . "/../Modelo/conexion.php";

class JustificativoModel {
    private $db;

    public function __construct() {
        $this->db = Conexion::conectar();
    }

    public function buscarPersonal($cedula) {
        $sql = "SELECT p.id_personal AS id, p.nombre, p.apellido, r.nombre_rol AS tipo
                FROM personal p
                INNER JOIN roles_personal r ON p.id_rol = r.id_rol
                WHERE p.cedula LIKE ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['%' . $cedula]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function guardarJustificativo($id_personal, $causa, $archivo, $tipo_registro) {
        $sql = "INSERT INTO justificativos (id_personal, causa, archivo_adjunto, tipo_registro, estado, fecha_registro) 
                VALUES (?, ?, ?, ?, 'pendiente', NOW())";
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute([$id_personal, $causa, $archivo, $tipo_registro]);
        if ($result) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    public function obtenerTodosJustificativos($fecha_inicio = null, $fecha_fin = null, $tipo_registro = null, $busqueda = null) {
        $sql = "SELECT j.*, p.cedula, SUBSTRING_INDEX(p.nombre, ' ', 1) as nombre, SUBSTRING_INDEX(p.apellido, ' ', 1) as apellido, r.nombre_rol as tipo_personal
                FROM justificativos j
                INNER JOIN personal p ON j.id_personal = p.id_personal
                INNER JOIN roles_personal r ON p.id_rol = r.id_rol
                WHERE 1=1";

        $params = [];

        if (!empty($fecha_inicio) && !empty($fecha_fin)) {
            $sql .= " AND DATE(j.fecha_registro) BETWEEN ? AND ?";
            $params[] = $fecha_inicio;
            $params[] = $fecha_fin;
        }

        if (!empty($tipo_registro)) {
            $sql .= " AND j.tipo_registro = ?";
            $params[] = $tipo_registro;
        }

        if (!empty($busqueda)) {
            $sql .= " AND (p.cedula LIKE ? OR CONCAT(p.nombre, ' ', p.apellido) LIKE ?)";
            $buscar_str = "%" . $busqueda . "%";
            $params[] = $buscar_str;
            $params[] = $buscar_str;
        }

        $sql .= " ORDER BY j.fecha_registro DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerJustificativo($id) {
        $sql = "SELECT j.*, p.cedula, SUBSTRING_INDEX(p.nombre, ' ', 1) as nombre, SUBSTRING_INDEX(p.apellido, ' ', 1) as apellido, r.nombre_rol as tipo_personal
                FROM justificativos j
                INNER JOIN personal p ON j.id_personal = p.id_personal
                INNER JOIN roles_personal r ON p.id_rol = r.id_rol
                WHERE j.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function actualizarEstado($id, $estado) {
        $sql = "UPDATE justificativos SET estado = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$estado, $id]);
    }

    public function crearNotificacion($id_justificativo, $mensaje) {
        $sql = "INSERT INTO notificaciones (id_justificativo, mensaje) VALUES (?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id_justificativo, $mensaje]);
    }

    public function contarNotificacionesPendientes() {
        $sql = "SELECT COUNT(*) as total FROM notificaciones WHERE leido = 0";
        $stmt = $this->db->query($sql);
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    public function obtenerNotificaciones() {
        $sql = "SELECT n.*, j.estado, SUBSTRING_INDEX(p.nombre, ' ', 1) as nombre, SUBSTRING_INDEX(p.apellido, ' ', 1) as apellido
                FROM notificaciones n
                INNER JOIN justificativos j ON n.id_justificativo = j.id
                INNER JOIN personal p ON j.id_personal = p.id_personal
                ORDER BY n.fecha_creacion DESC
                LIMIT 20";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function marcarNotificacionLeida($id) {
        $sql = "UPDATE notificaciones SET leido = 1 WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }

    public function marcarTodasLeidas() {
        $sql = "UPDATE notificaciones SET leido = 1 WHERE leido = 0";
        return $this->db->exec($sql);
    }

    public function guardarFechaReposo($id, $fecha_fin) {
        $sql = "UPDATE justificativos SET fecha_fin_reposo = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$fecha_fin, $id]);
    }

    public function obtenerPersonalJustificado($fecha) {
        $sql = "SELECT DISTINCT p.id_personal, p.cedula,
                       SUBSTRING_INDEX(p.nombre, ' ', 1) as nombre,
                       SUBSTRING_INDEX(p.apellido, ' ', 1) as apellido,
                       r.nombre_rol as tipo,
                       'Justificado' as estado,
                       j.fecha_fin_reposo
                FROM justificativos j
                INNER JOIN personal p ON j.id_personal = p.id_personal
                INNER JOIN roles_personal r ON p.id_rol = r.id_rol
                WHERE j.estado = 'aprobado'
                  AND j.fecha_fin_reposo IS NOT NULL
                  AND DATE(j.fecha_registro) <= ?
                  AND j.fecha_fin_reposo >= ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$fecha, $fecha]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
