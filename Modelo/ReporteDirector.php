<?php
require_once __DIR__ . "/../Modelo/conexion.php";

class ReporteDirectorModelo {
    public static function conectar() {
        return Conexion::conectar();
    }

    public static function obtenerHistorialCompleto($fecha_inicio = null, $fecha_fin = null) {
        $db = self::conectar();
        
        $sql = "SELECT a.*, CONCAT(p.nombre, ' ', p.apellido) as nombre_completo, r.nombre_rol as tipo
                FROM asistencias a
                INNER JOIN personal p ON a.id_personal = p.id_personal
                INNER JOIN roles_personal r ON p.id_rol = r.id_rol
                WHERE 1=1";
        
        $params = [];
        if ($fecha_inicio && $fecha_fin) {
            $sql .= " AND a.fecha BETWEEN ? AND ?";
            $params[] = $fecha_inicio;
            $params[] = $fecha_fin;
        }
        
        $sql .= " ORDER BY a.fecha DESC, r.nombre_rol ASC";
        
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function obtenerEstadisticas($fecha_inicio = null, $fecha_fin = null) {
        $db = self::conectar();
        
        $sql = "SELECT estado, COUNT(*) as total FROM asistencias WHERE 1=1";
        $params = [];
        if ($fecha_inicio && $fecha_fin) {
            $sql .= " AND fecha BETWEEN ? AND ?";
            $params[] = $fecha_inicio;
            $params[] = $fecha_fin;
        }
        $sql .= " GROUP BY estado";
        
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $datos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $conteo = ['Presente' => 0, 'Ausente' => 0, 'Retraso' => 0];
        foreach($datos as $d) { 
            $conteo[$d['estado']] = $d['total']; 
        }
        return $conteo;
    }
}
