<?php
require_once __DIR__ . "/../Modelo/conexion.php";

class AdministrativoModelo {
    public static function conectar() {
        return Conexion::conectar();
    }

    public static function listarFiltrado($buscar = '', $sexo = '') {
        $db = self::conectar();
        $sql = "SELECT p.*, r.nombre_rol AS tipo_personal 
                FROM personal p
                INNER JOIN roles_personal r ON p.id_rol = r.id_rol
                WHERE r.nombre_rol = 'Administrativo'";
        $params = [];

        if (!empty($buscar)) {
            $sql .= " AND (p.cedula LIKE ? OR p.nombre LIKE ? OR p.apellido LIKE ?)";
            $termino = "%$buscar%";
            $params[] = $termino; $params[] = $termino; $params[] = $termino;
        }
        if (!empty($sexo)) {
            $sql .= " AND p.sexo = ?";
            $params[] = $sexo;
        }
        $sql .= " ORDER BY p.estado DESC, p.id_personal DESC";

        try {
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) { 
            return []; 
        }
    }

    public static function registrar($cedula, $nombre, $apellido, $sexo, $arg5, $arg6 = null, $arg7 = null, $arg8 = null) {
        if ($arg8 === null) {
            $nivel_academico = 'No especificado';
            $anios           = $arg5;
            $tel             = $arg6;
            $correo          = $arg7;
        } else {
            $nivel_academico = $arg5;
            $anios           = $arg6;
            $tel             = $arg7;
            $correo          = $arg8;
        }
        $db = self::conectar();
        $sql = "INSERT INTO personal (cedula, nombre, apellido, sexo, nivel_academico, anios_servicio, telefono, correo, id_rol, estado) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, 2, 1)";
        try {
            $stmt = $db->prepare($sql);
            return $stmt->execute([$cedula, $nombre, $apellido, $sexo, $nivel_academico, $anios, $tel, $correo]);
        } catch (PDOException $e) { 
            return false; 
        }
    }

    public static function cambiarEstado($id, $nuevoEstado) {
        $db = self::conectar();
        $sql = "UPDATE personal SET estado = ? WHERE id_personal = ?";
        try {
            $stmt = $db->prepare($sql);
            return $stmt->execute([$nuevoEstado, $id]);
        } catch (PDOException $e) { 
            return false; 
        }
    }

    public static function actualizar($id, $cedula, $nombre, $apellido, $sexo, $arg5, $arg6 = null, $arg7 = null, $arg8 = null) {
        if ($arg8 === null) {
            $nivel_academico = 'No especificado';
            $anios           = $arg5;
            $tel             = $arg6;
            $correo          = $arg7;
        } else {
            $nivel_academico = $arg5;
            $anios           = $arg6;
            $tel             = $arg7;
            $correo          = $arg8;
        }
        $db = self::conectar();
        $sql = "UPDATE personal SET cedula = ?, nombre = ?, apellido = ?, sexo = ?, nivel_academico = ?, anios_servicio = ?, telefono = ?, correo = ? WHERE id_personal = ?";
        try {
            $stmt = $db->prepare($sql);
            return $stmt->execute([$cedula, $nombre, $apellido, $sexo, $nivel_academico, $anios, $tel, $correo, $id]);
        } catch (PDOException $e) { 
            return false; 
        }
    }
}
