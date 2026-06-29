<?php
class GradoModelo {
    public static function conectar() {
        try {
            return new PDO("mysql:host=localhost;dbname=sistema_login;charset=utf8", "root", "");
        } catch (PDOException $e) { die("Error: " . $e->getMessage()); }
    }

    // Cuenta cuántos grados hay en total para saber cuántas páginas crear
    public static function contarTotalGrados() {
        $db = self::conectar();
        return $db->query("SELECT COUNT(*) FROM grados")->fetchColumn();
    }

    // ADAPTADO A 3FN: Paginación usando la tabla unificada 'personal'
    public static function listarGradosPaginados($limite, $offset) {
        $db = self::conectar();
        $sql = "SELECT g.*, CONCAT(p.nombre, ' ', p.apellido) as nombre_guia 
                FROM grados g 
                LEFT JOIN personal p ON g.id_docente_guia = p.id_personal
                ORDER BY g.grado_nombre ASC, g.seccion ASC
                LIMIT :limite OFFSET :offset";
        $stmt = $db->prepare($sql);
        $stmt->bindValue(':limite', (int)$limite, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ADAPTADO A 3FN: Corrección de la Línea 31 usando INNER/LEFT JOIN hacia 'personal'
    public static function listarGrados() {
        $db = self::conectar();
        $sql = "SELECT g.*, CONCAT(p.nombre, ' ', p.apellido) as nombre_guia 
                FROM grados g 
                LEFT JOIN personal p ON g.id_docente_guia = p.id_personal";
        return $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // ADAPTADO A 3FN: Cambiado cedula_guia por id_docente_guia
    public static function registrar($nombre, $seccion, $capacidad, $id_docente_guia) {
        $db = self::conectar();
        $sql = "INSERT INTO grados (grado_nombre, seccion, capacidad, id_docente_guia) VALUES (?, ?, ?, ?)";
        return $db->prepare($sql)->execute([$nombre, $seccion, $capacidad, $id_docente_guia]);
    }

    // ADAPTADO A 3FN: Cambiado cedula_guia por id_docente_guia
    public static function actualizar($id, $nombre, $seccion, $capacidad, $id_docente_guia) {
        $db = self::conectar();
        $sql = "UPDATE grados SET grado_nombre = ?, seccion = ?, capacidad = ?, id_docente_guia = ? WHERE id_grado = ?";
        return $db->prepare($sql)->execute([$nombre, $seccion, $capacidad, $id_docente_guia, $id]);
    }

    public static function eliminar($id) {
        $db = self::conectar();
        $sql = "DELETE FROM grados WHERE id_grado = ?";
        return $db->prepare($sql)->execute([$id]);
    }

    public static function obtenerPorId($id) {
        $db = self::conectar();
        $sql = "SELECT * FROM grados WHERE id_grado = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}