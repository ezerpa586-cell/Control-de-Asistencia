<?php
require_once "Conexion.php";

class Usuario_Modelo {
    public static function login($user, $pass) {
        $sql = "SELECT * FROM usuarios WHERE usuario = :user";
        $stmt = Conexion::conectar()->prepare($sql);
        $stmt->bindParam(":user", $user);
        $stmt->execute();
        $usuario = $stmt->fetch();
        
        if ($usuario && password_verify($pass, $usuario['password'])) {
            return $usuario;
        }
        return false;
    }

    public static function recuperarPassword($usuario, $correo) {
        $db = Conexion::conectar();
        $sql = "SELECT id FROM usuarios WHERE usuario = ? AND correo = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$usuario, $correo]);
        if ($stmt->fetch()) {
            $tempPass = substr(str_shuffle('abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 8);
            $hash = password_hash($tempPass, PASSWORD_DEFAULT);
            $sql = "UPDATE usuarios SET password = ? WHERE usuario = ?";
            $stmt = $db->prepare($sql);
            $stmt->execute([$hash, $usuario]);
            return $tempPass;
        }
        return false;
    }

    public static function registrar($nombre, $correo, $usuario, $password, $rol) {
        $db = Conexion::conectar();
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO usuarios (nombre, correo, usuario, password, rol) VALUES (?, ?, ?, ?, ?)";
        $stmt = $db->prepare($sql);
        return $stmt->execute([$nombre, $correo, $usuario, $hash, $rol]);
    }
}
