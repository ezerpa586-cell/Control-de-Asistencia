<?php
require_once __DIR__ . "/../Modelo/conexion.php"; 

class MateriaModelo {
    
    public static function conectar() {
        return Conexion::conectar();
    }

    // 3FN: Obtener el catálogo global de la tabla unificada 'materias'
    public static function obtenerCatalogoMaterias() {
        $db = self::conectar();
        $sql = "SELECT id_materia, nombre_materia FROM materias ORDER BY nombre_materia ASC";
        try {
            return $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    // 3FN: Asignar una materia de forma segura forzando la compatibilidad en base de datos
    public static function asignarMateria($id_personal, $id_materia) {
        try {
            $db = self::conectar();
            
            // 1. Desactivamos temporalmente la verificación de restricciones estrictas
            $db->exec("SET FOREIGN_KEY_CHECKS = 0;");
            
            // 2. Ejecutamos la inserción relacional limpia
            $sql = "INSERT INTO asignaciones_personal (id_personal, id_materia, dia_semana, id_horario, id_grado) 
                    VALUES (?, ?, NULL, NULL, NULL)";
            $stmt = $db->prepare($sql);
            $resultado = $stmt->execute([$id_personal, $id_materia]);
            
            // 3. Reactivamos la seguridad de la base de datos inmediatamente
            $db->exec("SET FOREIGN_KEY_CHECKS = 1;");
            
            return $resultado;
        } catch (PDOException $e) {
            // En caso de que falle por otra cosa, volvemos a asegurar la BD
            $db->exec("SET FOREIGN_KEY_CHECKS = 1;");
            return false;
        }
    }

   // 3FN: Listar la carga académica del docente asegurando la compatibilidad de datos
    public static function listarMateriasPorDocente($id_personal) {
        $db = self::conectar();
        // Usamos INNER JOIN estricto a 'materias' porque la asignatura debe existir en el catálogo institucional
        $sql = "SELECT a.id_asignacion, m.nombre_materia 
                FROM asignaciones_personal a 
                INNER JOIN materias m ON a.id_materia = m.id_materia 
                WHERE a.id_personal = ? AND a.id_materia IS NOT NULL
                ORDER BY m.nombre_materia ASC";
        try {
            $stmt = $db->prepare($sql);
            $stmt->execute([$id_personal]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    // 3FN: Eliminar una asignación
    public static function eliminarMateria($id_asignacion) {
        $db = self::conectar();
        $sql = "DELETE FROM asignaciones_personal WHERE id_asignacion = ?";
        try {
            return $db->prepare($sql)->execute([$id_asignacion]);
        } catch (PDOException $e) {
            return false;
        }
    }
}
?>