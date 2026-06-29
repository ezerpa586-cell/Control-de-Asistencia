<?php
require_once __DIR__ . "/../Modelo/conexion.php"; 

class HorarioModelo {
    
    public static function conectar() {
        return Conexion::conectar();
    }

    public static function listarHorarios() {
        $db = self::conectar();
        $sql = "SELECT * FROM horarios ORDER BY hora_entrada ASC";
        return $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // ADAPTADO A 3FN: Cambiado $cedula por $id_personal
    public static function guardarAsignacion($id_personal, $id_materia, $dia, $id_horario, $id_grado, $id_periodo) {
        $db = self::conectar();

        // Verificar si otro docente ya tiene asignado ese mismo grado+bloque+día+periodo
        $stmt = $db->prepare("SELECT COUNT(*) FROM asignaciones_personal
                              WHERE id_grado = ? AND id_horario = ? AND dia_semana = ? AND id_periodo = ? AND id_personal != ?");
        $stmt->execute([$id_grado, $id_horario, $dia, $id_periodo, $id_personal]);
        if ($stmt->fetchColumn() > 0) {
            return 'conflicto';
        }

        // Evita duplicidad eliminando si ya existe algo en el mismo bloque, día y periodo para ese personal
        $db->prepare("DELETE FROM asignaciones_personal WHERE id_personal = ? AND dia_semana = ? AND id_horario = ? AND id_periodo = ?")
           ->execute([$id_personal, $dia, $id_horario, $id_periodo]);

        $sql = "INSERT INTO asignaciones_personal (id_personal, id_materia, dia_semana, id_horario, id_grado, id_periodo) \r\n                VALUES (?, ?, ?, ?, ?, ?)";
        return $db->prepare($sql)->execute([$id_personal, $id_materia, $dia, $id_horario, $id_grado, $id_periodo]);
    }

    // ADAPTADO A 3FN: Trae el horario de cualquier miembro del personal usando INNER JOINs en cascada
    public static function obtenerHorarioDocente($id_personal, $id_periodo) {
        $db = self::conectar();
        $sql = "SELECT ap.id_asignacion, ap.dia_semana, ap.id_horario, m.nombre_materia, \r\n                       g.grado_nombre, g.seccion\r\n                FROM asignaciones_personal ap\r\n                LEFT JOIN materias m ON ap.id_materia = m.id_materia\r\n                LEFT JOIN grados g ON ap.id_grado = g.id_grado\r\n                WHERE ap.id_personal = ? AND ap.id_periodo = ?";
        
        $stmt = $db->prepare($sql);
        $stmt->execute([$id_personal, $id_periodo]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ADAPTADO A 3FN: Para control de asistencia diario usando id_personal
    public static function obtenerBloqueMasCercano($id_personal, $diaSemana, $horaActual) {
        $db = Conexion::conectar();
        
        $sql = "SELECT h.hora_entrada, h.hora_salida \r\n                FROM asignaciones_personal ap\r\n                INNER JOIN horarios h ON ap.id_horario = h.id_horario\r\n                WHERE ap.id_personal = :id_personal \r\n                  AND ap.dia_semana = :dia\r\n                ORDER BY ABS(TIMEDIFF(h.hora_entrada, :hora_actual)) ASC \r\n                LIMIT 1";

        $stmt = $db->prepare($sql);
        $stmt->bindParam(':id_personal', $id_personal, PDO::PARAM_INT);
        $stmt->bindParam(':dia', $diaSemana);
        $stmt->bindParam(':hora_actual', $horaActual);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function eliminarAsignacion($id) {
        $db = self::conectar();
        $sql = "DELETE FROM asignaciones_personal WHERE id_asignacion = ?";
        return $db->prepare($sql)->execute([$id]);
    }

    public static function registrarBloque($nombre_horario, $hora_entrada, $hora_salida) {
        $db = self::conectar();
        $sql = "INSERT INTO horarios (nombre_horario, hora_entrada, hora_salida) VALUES (?, ?, ?)";
        return $db->prepare($sql)->execute([$nombre_horario, $hora_entrada, $hora_salida]);
    }

    public static function actualizarHoraBloque($id_horario, $hora_entrada, $hora_salida) {
        $db = self::conectar();
        $sql = "UPDATE horarios SET hora_entrada = ?, hora_salida = ? WHERE id_horario = ?";
        return $db->prepare($sql)->execute([$hora_entrada, $hora_salida, $id_horario]);
    }
}