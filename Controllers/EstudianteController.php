<?php
require_once "models/Estudiante.php";

class EstudianteController {

    public function index(){
        $estudiantes = Estudiante::obtenerTodos(); // llama al Model
        require "views/ver_estudiantes.php";       // muestra la View
    }

    public function registrar(){
        require "views/registrar.php";             // muestra el formulario
    }

    public function guardar(){
        $nombre = $_POST['nombre'];
        $correo = $_POST['correo'];

        // Validación
        if(empty($nombre) || empty($correo)){
            echo "Todos los campos son obligatorios";
            exit();
        }

        Estudiante::insertar($nombre, $correo);   // llama al Model
        header("Location: index.php");            // redirige al listado
    }

    public function editar($id){
        $estudiante = Estudiante::obtenerPorId($id); // llama al Model
        require "views/editar.php";                  // muestra formulario con datos
    }

    public function actualizar(){
        $id = $_POST['id'];
        $nombre = $_POST['nombre'];
        $correo = $_POST['correo'];

        Estudiante::actualizar($id, $nombre, $correo); // llama al Model
        header("Location: index.php");                 // redirige al listado
    }

    public function eliminar($id){
        Estudiante::eliminar($id);                     // llama al Model
        header("Location: index.php");                 // redirige al listado
    }

}
?>