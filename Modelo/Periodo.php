<?php
require_once __DIR__ . "/../Modelo/conexion.php"; 

class PeriodoModelo {
    
    public static function conectar() {
        return Conexion::conectar();
    }

    public static function verificarDuplicado($nombre) {
        $db = self::conectar();
        $sql = "SELECT COUNT(*) FROM periodos WHERE nombre_periodo = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$nombre]);
        return $stmt->fetchColumn() > 0; 
    }

    public static function crearPeriodo($nombre, $inicio, $fin) {
        $db = self::conectar();
        $sql = "INSERT INTO periodos (nombre_periodo, fecha_inicio, fecha_fin, estado) VALUES (?, ?, ?, 'Activo')";
        $stmt = $db->prepare($sql);
        return $stmt->execute([$nombre, $inicio, $fin]);
    }

    public static function listarPeriodos() {
        $db = self::conectar();
        $sql = "SELECT * FROM periodos ORDER BY id_periodo DESC";
        $stmt = $db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function eliminarPeriodo($id) {
        $db = self::conectar();
        $sql = "DELETE FROM periodos WHERE id_periodo = ?";
        return $db->prepare($sql)->execute([$id]);
    }

    // ==========================================
    // TAREA 5: Modificar un Periodo Existente
    // ==========================================
    public static function modificarPeriodo($id, $nombre, $inicio, $fin) {
        $db = self::conectar();
        $sql = "UPDATE periodos SET nombre_periodo = ?, fecha_inicio = ?, fecha_fin = ? WHERE id_periodo = ?";
        $stmt = $db->prepare($sql);
        return $stmt->execute([$nombre, $inicio, $fin, $id]);
    }

    public static function obtenerActivo() {
        $db = self::conectar();
        $sql = "SELECT * FROM periodos WHERE estado = 'Activo' LIMIT 1";
        $stmt = $db->query($sql);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function deshabilitarTodos() {
        $db = self::conectar();
        $sql = "UPDATE periodos SET estado = 'Inactivo' WHERE estado = 'Activo'";
        return $db->exec($sql);
    }
}
?>