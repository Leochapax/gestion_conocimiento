<?php
// Cargar controlador
require_once "controllers/EstudianteController.php";
// Crear controlador
$controller = new EstudianteController();
// Leer-recibir accion de la URL
$action = isset($_GET['action']) ? $_GET['action'] : "index";
// Decidir o evaluar la accion - que hacer
switch($action){

    case "registrar":
        $controller->registrar();
    break;

    case "guardar":
        $controller->guardar();
    break;

    case "editar":
        if(isset($_GET['id'])){
            $controller->editar($_GET['id']);
        }
    break;

    case "actualizar":
        $controller->actualizar();
    break;

    case "eliminar":
        if(isset($_POST['id'])){
            $controller->eliminar($_POST['id']);
        }
    break;
//
    default:
        $controller->index();
    break;
}

?>
