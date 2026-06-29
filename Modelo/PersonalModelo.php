<?php
// Usamos la ruta absoluta hacia el archivo de conexión
require_once __DIR__ . '/../Modelo/conexion.php'; 

class PersonalModelo {
    
    public static function conectar() {
        return Conexion::conectar();
    }

    // ADAPTADO A 3FN: Trae la nómina limpia usando la tabla unificada y roles_personal
    public static function obtenerNominaCompleta() {
        $db = self::conectar();
        $sql = "SELECT r.nombre_rol AS tipo_personal, p.id_personal, p.cedula, p.nombre, p.apellido 
                FROM personal p
                INNER JOIN roles_personal r ON p.id_rol = r.id_rol
                ORDER BY p.apellido ASC";
        return $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
    // SOLUCIÓN 3: Modificación del método para capturar Género y Nivel Académico
    public static function listarTodoElPersonal($filtroTipo = '', $busqueda = '', $filtroSexo = '', $filtroNivel = '') {
        $db = self::conectar();
        $condiciones = [];
        $parametros = [];

        $sql = "SELECT p.*, r.nombre_rol AS tipo_personal 
                FROM personal p
                INNER JOIN roles_personal r ON p.id_rol = r.id_rol";

        if (!empty($filtroTipo)) {
            $condiciones[] = "r.nombre_rol = ?";
            $parametros[] = $filtroTipo;
        }

        if (!empty($filtroSexo)) {
            $condiciones[] = "p.sexo = ?";
            $parametros[] = $filtroSexo;
        }

        if (!empty($filtroNivel)) {
            $condiciones[] = "p.nivel_academico = ?";
            $parametros[] = $filtroNivel;
        }

        if (!empty($busqueda)) {
            $condiciones[] = "(p.cedula LIKE ? OR p.nombre LIKE ? OR p.apellido LIKE ?)";
            $parametros[] = "%$busqueda%";
            $parametros[] = "%$busqueda%";
            $parametros[] = "%$busqueda%";
        }

        if (!empty($condiciones)) {
            $sql .= " WHERE " . implode(" AND ", $condiciones);
        }

        $sql .= " ORDER BY p.id_personal DESC";
        
        $stmt = $db->prepare($sql);
        $stmt->execute($parametros);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // SOLUCIÓN 4: Función para actualizar disponibilidad/estado (0 o 1) sin borrar filas de la BD
    public static function actualizarEstado($id_personal, $estado) {
        $db = self::conectar();
        $sql = "UPDATE personal SET estado = ? WHERE id_personal = ?";
        return $db->prepare($sql)->execute([$estado, $id_personal]);
    }

    public static function registrar($cedula, $nombre, $apellido, $sexo, $nivel_academico, $anios_servicio, $telefono, $correo, $id_rol) {
        $db = self::conectar();
        $sql = "INSERT INTO personal (cedula, nombre, apellido, sexo, nivel_academico, anios_servicio, telefono, correo, id_rol, fecha_registro, estado) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), 1)";
        return $db->prepare($sql)->execute([$cedula, $nombre, $apellido, $sexo, $nivel_academico, $anios_servicio, $telefono, $correo, $id_rol]);
    }

    // ADAPTADO A 3FN: Actualizar datos
    public static function actualizar($id_personal, $cedula, $nombre, $apellido, $sexo, $nivel_academico, $anios_servicio, $telefono, $correo, $id_rol, $estado) {
        $db = self::conectar();
        $sql = "UPDATE personal SET cedula = ?, nombre = ?, apellido = ?, sexo = ?, nivel_academico = ?, 
                       anios_servicio = ?, telefono = ?, correo = ?, id_rol = ?, estado = ? 
                WHERE id_personal = ?";
        return $db->prepare($sql)->execute([$cedula, $nombre, $apellido, $sexo, $nivel_academico, $anios_servicio, $telefono, $correo, $id_rol, $estado, $id_personal]);
    }

    public static function eliminar($id_personal) {
        $db = self::conectar();
        $sql = "DELETE FROM personal WHERE id_personal = ?";
        return $db->prepare($sql)->execute([$id_personal]);
    }
}