<?php
require_once "config/conexion.php";

class Estudiante {

    public static function obtenerTodos(){
        global $conn;
        $sql = "SELECT * FROM estudiantes";
        return $conn->query($sql);
    }

    public static function obtenerPorId($id){
        global $conn;
        $stmt = $conn->prepare("SELECT * FROM estudiantes WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public static function insertar($nombre, $correo){
        global $conn;
        $stmt = $conn->prepare("INSERT INTO estudiantes(nombre, correo) VALUES(?, ?)");
        $stmt->bind_param("ss", $nombre, $correo);
        return $stmt->execute();
    }

    public static function actualizar($id, $nombre, $correo){
        global $conn;
        $stmt = $conn->prepare("UPDATE estudiantes SET nombre=?, correo=? WHERE id=?");
        $stmt->bind_param("ssi", $nombre, $correo, $id);
        return $stmt->execute();
    }

    public static function eliminar($id){
        global $conn;
        $stmt = $conn->prepare("DELETE FROM estudiantes WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

}
?>