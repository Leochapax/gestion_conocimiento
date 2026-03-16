<?php
$host = "localhost";
$usuario = "root";
$clave = "123456789";
$bd = "universidad";

$conn = new mysqli($host, $usuario, $clave, $bd);

if($conn->connect_error){
    die("Error de conexión: " . $conn->connect_error);
}
?>