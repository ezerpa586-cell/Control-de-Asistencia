<?php
require_once __DIR__ . "/../Modelo/conexion.php";

class Asist {
    private $db;

    public function __construct() {
        $this->db = Conexion::conectar();
    }

    public static function conectar() {
        return Conexion::conectar();
    }

    public function buscarPersona($cedula) {
        $sql = "SELECT p.nombre, r.nombre_rol as tipo, p.id_personal
                FROM personal p
                INNER JOIN roles_personal r ON p.id_rol = r.id_rol
                WHERE p.cedula LIKE :c LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $cedulaLike = '%' . $cedula;
        $stmt->bindParam(':c', $cedulaLike);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function guardarAsistencia($id_personal, $estado, $horaActual) {
        $fecha = date('Y-m-d');

        $sqlCheck = "SELECT id_asistencia FROM asistencias 
                     WHERE id_personal = :id_personal 
                       AND fecha = :fecha 
                       AND hora_salida IS NULL 
                     LIMIT 1";
        
        $stmtCheck = $this->db->prepare($sqlCheck);
        $stmtCheck->execute([
            'id_personal' => $id_personal,
            'fecha'  => $fecha
        ]);
        
        $asistenciaExistente = $stmtCheck->fetch(PDO::FETCH_ASSOC);

        if ($asistenciaExistente) {
            $idAsistencia = $asistenciaExistente['id_asistencia'];
            $sqlUnicaSalida = "UPDATE asistencias 
                               SET hora_salida = :hora_salida 
                               WHERE id_asistencia = :id";
            
            $stmtUpdate = $this->db->prepare($sqlUnicaSalida);
            $stmtUpdate->execute([
                'hora_salida' => $horaActual,
                'id'          => $idAsistencia
            ]);
            
            return 'salida';
        } else {
            $sqlInsert = "INSERT INTO asistencias (id_personal, fecha, estado) 
                          VALUES (:id_personal, :fecha, :estado)";
            
            $stmtInsert = $this->db->prepare($sqlInsert);
            $stmtInsert->execute([
                'id_personal' => $id_personal,
                'fecha'  => $fecha,
                'estado' => $estado
            ]);
            
            return 'entrada';
        }
    }

    public static function eliminarAsistencia($id) {
        $db = self::conectar();
        $sql = "DELETE FROM asistencias WHERE id_asistencia = ?";
        return $db->prepare($sql)->execute([$id]);
    }

    public function esRegistroDeEntrada($id_personal) {
        $fecha = date('Y-m-d');
        $sqlCheck = "SELECT id_asistencia FROM asistencias 
                     WHERE id_personal = :id_personal 
                       AND fecha = :fecha 
                       AND hora_salida IS NULL 
                     LIMIT 1";
        
        $stmtCheck = $this->db->prepare($sqlCheck);
        $stmtCheck->execute([
            'id_personal' => $id_personal,
            'fecha'  => $fecha
        ]);
        
        return !$stmtCheck->fetch(PDO::FETCH_ASSOC);
    }
}
