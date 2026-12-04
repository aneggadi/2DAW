<?php
// ============================================================
// db.php — Conexión a la base de datos
// ============================================================
// TODO 1: conecta con MySQLi y comprueba el error
// ============================================================

$conexion = new mysqli('db', 'root', 'rootpassword', 'biblioteca');   // ← sustituye esta línea

if ($conexion->connect_error){
    die('Error: ' . $conexion->connect_error);
}

$conexion->set_charset('utf8mb4');

// Pistas:
// $conexion = new mysqli('localhost', 'root', '', 'biblioteca');
// if ($conexion->connect_error) {
//     die('Error: ' . $conexion->connect_error);
// }