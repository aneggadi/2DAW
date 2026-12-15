<?php 
    $conexion = new mysqli("db", "usuario", "password", "tienda_db");

    if($conexion->connect_error){
        die("Error al conectar con la base de datos " . $conexion->connect_error);
    }

    $conexion->set_charset("utf8mb4");
?>