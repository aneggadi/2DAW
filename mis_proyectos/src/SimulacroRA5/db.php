<?php 
$conexion = new mysqli('db', 'root', 'rootpassword', 'examen_clientes'); 

if ($conexion->connect_error){
    die('Error: ' . $conexion->connect_error);
}

$conexion->set_charset('utf8mb4');
?>