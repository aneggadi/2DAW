<?php 
$host = "db";
$user = "root";
$password = "rootpassword";
$database = "Login";

$conn = new mysqli($host, $user, $password, $database);

if($conn->connect_error){
    die("Conexion fallida" . $conn->connect_error);
}
?>