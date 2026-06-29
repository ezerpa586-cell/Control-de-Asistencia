<?php
require_once __DIR__ . "/../Modelo/conexion.php";

class ReporteModelo {
    public static function conectar() {
        return Conexion::conectar();
    }

    public static function obtenerHistorial($fecha_inicio = null, $fecha_fin = null, $cargo = null, $estado = null, $busqueda = null) {
        $db = self::conectar();
        
        $sql = "SELECT a.*, p.cedula,
                       CONCAT(SUBSTRING_INDEX(p.nombre, ' ', 1), ' ', SUBSTRING_INDEX(p.apellido, ' ', 1)) as nombre_completo,
                       r.nombre_rol as tipo,
                       a.fecha_registro as hora_entrada, '' as observacion
                FROM asistencias a
                INNER JOIN personal p ON a.id_personal = p.id_personal
                INNER JOIN roles_personal r ON p.id_rol = r.id_rol
                WHERE 1=1";
        
        $params = [];

        if (!empty($fecha_inicio) && !empty($fecha_fin)) {
            $sql .= " AND a.fecha BETWEEN :fecha_inicio AND :fecha_fin";
            $params[':fecha_inicio'] = $fecha_inicio;
            $params[':fecha_fin'] = $fecha_fin;
        }
        
        if (!empty($cargo)) {
            $sql .= " AND r.nombre_rol = :cargo";
            $params[':cargo'] = $cargo;
        }

        if (!empty($estado)) {
            $sql .= " AND a.estado LIKE :estado";
            $params[':estado'] = "%$estado%";
        }

        if (!empty($busqueda)) {
            $sql .= " AND (CONCAT(p.nombre, ' ', p.apellido) LIKE :busqueda OR p.cedula LIKE :busqueda)";
            $params[':busqueda'] = "%$busqueda%";
        }
        
        $sql .= " ORDER BY a.fecha DESC, a.fecha_registro DESC";
        
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Agregar registros "Justificado" desde justificativos aprobados con reposo
        if (empty($estado) || stripos($estado, 'Justificado') !== false) {
            $sqlJ = "SELECT p.cedula,
                            CONCAT(SUBSTRING_INDEX(p.nombre, ' ', 1), ' ', SUBSTRING_INDEX(p.apellido, ' ', 1)) as nombre_completo,
                            r.nombre_rol as tipo,
                            j.fecha_registro as fecha,
                            'Justificado' as estado,
                            '' as hora_entrada,
                            j.causa as observacion
                     FROM justificativos j
                     INNER JOIN personal p ON j.id_personal = p.id_personal
                     INNER JOIN roles_personal r ON p.id_rol = r.id_rol
                     WHERE j.estado = 'aprobado'
                       AND j.fecha_fin_reposo IS NOT NULL";
            
            $paramsJ = [];
            if (!empty($fecha_inicio) && !empty($fecha_fin)) {
                $sqlJ .= " AND DATE(j.fecha_registro) BETWEEN :fi AND :ff";
                $paramsJ[':fi'] = $fecha_inicio;
                $paramsJ[':ff'] = $fecha_fin;
            }
            if (!empty($cargo)) {
                $sqlJ .= " AND r.nombre_rol = :cargo";
                $paramsJ[':cargo'] = $cargo;
            }
            if (!empty($busqueda)) {
                $sqlJ .= " AND (CONCAT(p.nombre, ' ', p.apellido) LIKE :busqueda OR p.cedula LIKE :busqueda)";
                $paramsJ[':busqueda'] = "%$busqueda%";
            }
            $sqlJ .= " ORDER BY j.fecha_registro DESC";

            $stmtJ = $db->prepare($sqlJ);
            $stmtJ->execute($paramsJ);
            $justificados = $stmtJ->fetchAll(PDO::FETCH_ASSOC);

            $resultados = array_merge($resultados, $justificados);
            usort($resultados, function($a, $b) {
                return strcmp($b['fecha'] ?? '', $a['fecha'] ?? '');
            });
        }

        return $resultados;
    }

    public static function obtenerEstadisticas($fecha_inicio = null, $fecha_fin = null, $cargo = null, $estado = null, $busqueda = null) {
        $db = self::conectar();
        
        $sql = "SELECT a.estado, COUNT(*) as total 
                FROM asistencias a
                INNER JOIN personal p ON a.id_personal = p.id_personal
                INNER JOIN roles_personal r ON p.id_rol = r.id_rol
                WHERE 1=1";
        
        $params = [];

        if (!empty($fecha_inicio) && !empty($fecha_fin)) {
            $sql .= " AND a.fecha BETWEEN :fecha_inicio AND :fecha_fin";
            $params[':fecha_inicio'] = $fecha_inicio;
            $params[':fecha_fin'] = $fecha_fin;
        }
        if (!empty($cargo)) {
            $sql .= " AND r.nombre_rol = :cargo";
            $params[':cargo'] = $cargo;
        }
        if (!empty($estado)) {
            $sql .= " AND a.estado LIKE :estado";
            $params[':estado'] = "%$estado%";
        }
        if (!empty($busqueda)) {
            $sql .= " AND (CONCAT(p.nombre, ' ', p.apellido) LIKE :busqueda OR p.cedula LIKE :busqueda)";
            $params[':busqueda'] = "%$busqueda%";
        }

        $sql .= " GROUP BY a.estado";
        
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $datos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $conteo = ['Presente' => 0, 'Ausente' => 0, 'Retraso' => 0, 'Justificado' => 0];
        
        foreach($datos as $d) {
            if (strpos($d['estado'], 'Presente') !== false)  $conteo['Presente'] += $d['total'];
            if (strpos($d['estado'], 'Ausente') !== false)   $conteo['Ausente'] += $d['total'];
            if (strpos($d['estado'], 'Retraso') !== false)   $conteo['Retraso'] += $d['total'];
            if (strpos($d['estado'], 'Justificado') !== false) $conteo['Justificado'] += $d['total'];
        }

        // Agregar conteo de justificativos aprobados con reposo en el rango
        $sqlJ = "SELECT COUNT(*) as total
                 FROM justificativos j
                 WHERE j.estado = 'aprobado'
                   AND j.fecha_fin_reposo IS NOT NULL";
        $paramsJ = [];
        if (!empty($fecha_inicio) && !empty($fecha_fin)) {
            $sqlJ .= " AND DATE(j.fecha_registro) BETWEEN :fi AND :ff";
            $paramsJ[':fi'] = $fecha_inicio;
            $paramsJ[':ff'] = $fecha_fin;
        }
        if (!empty($cargo)) {
            $sqlJ .= " AND j.id_personal IN (SELECT id_personal FROM personal WHERE id_rol = (SELECT id_rol FROM roles_personal WHERE nombre_rol = :cargo))";
            $paramsJ[':cargo'] = $cargo;
        }
        $stmtJ = $db->prepare($sqlJ);
        $stmtJ->execute($paramsJ);
        $totalJ = $stmtJ->fetch(PDO::FETCH_ASSOC)['total'];
        $conteo['Justificado'] += $totalJ;

        return $conteo;
    }
}
