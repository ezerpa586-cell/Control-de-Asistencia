<?php
require_once __DIR__ . "/../Modelo/conexion.php";

class HoraModelo {
    public static function conectar() {
        return Conexion::conectar();
    }

    public static function listarHorasHoy() {
        $db = self::conectar();
        $hoy = date('Y-m-d');
        $sql = "SELECT h.*, CONCAT(p.nombre, ' ', p.apellido) as nombre_persona, r.nombre_rol as tipo
                FROM horas_trabajadas h
                INNER JOIN personal p ON h.id_personal = p.id_personal
                INNER JOIN roles_personal r ON p.id_rol = r.id_rol
                WHERE h.fecha = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$hoy]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
