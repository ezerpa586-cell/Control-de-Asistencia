<?php
class CargaFamiliarModelo {
    
    public static function conectar() {
        $host = "localhost"; $db = "sistema_login"; $user = "root"; $pass = ""; 
        try {
            $conexion = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $conexion;
        } catch (PDOException $e) { 
            die("Error de conexión: " . $e->getMessage()); 
        }
    }

    //Registrar usando id_personal numérico relacional
    public static function registrar($id_personal, $cedula_familiar, $nombre, $apellido, $parentesco, $fecha_nacimiento, $sexo, $condicion_especial) {
        $sql = "INSERT INTO carga_familiar (id_personal, cedula_familiar, nombre, apellido, parentesco, fecha_nacimiento, sexo, condicion_especial) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        try {
            $db = self::conectar();
            $stmt = $db->prepare($sql);
            return $stmt->execute([$id_personal, $cedula_familiar, $nombre, $apellido, $parentesco, $fecha_nacimiento, $sexo, $condicion_especial]);
        } catch (PDOException $e) { 
            return false; 
        }
    }

    //Listar los familiares en base al id_personal único
    public static function listarPorPersonal($id_personal) {
        $sql = "SELECT * FROM carga_familiar WHERE id_personal = ? ORDER BY id_familiar DESC";
        try {
            $db = self::conectar();
            $stmt = $db->prepare($sql);
            $stmt->execute([$id_personal]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    // Eliminar un familiar por ID único
    public static function eliminar($id_familiar) {
        $sql = "DELETE FROM carga_familiar WHERE id_familiar = ?";
        try {
            $db = self::conectar();
            $stmt = $db->prepare($sql);
            return $stmt->execute([$id_familiar]);
        } catch (PDOException $e) {
            return false;
        }
    }

    // NUEVO: Actualizar datos de un familiar existente en 3FN
    public static function actualizar($id_familiar, $cedula_familiar, $nombre, $apellido, $parentesco, $fecha_nacimiento, $sexo, $condicion_especial) {
        $sql = "UPDATE carga_familiar 
                SET cedula_familiar = ?, nombre = ?, apellido = ?, parentesco = ?, fecha_nacimiento = ?, sexo = ?, condicion_especial = ? 
                WHERE id_familiar = ?";
        try {
            $db = self::conectar();
            $stmt = $db->prepare($sql);
            return $stmt->execute([$cedula_familiar, $nombre, $apellido, $parentesco, $fecha_nacimiento, $sexo, $condicion_especial, $id_familiar]);
        } catch (PDOException $e) {
            return false;
        }
    }
}