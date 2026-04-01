<?php
$host = "127.0.0.1:3307"; 
$user = "root";           
$pass = "";               
$db   = "sparta_gym";     

$conexion = mysqli_connect($host, $user, $pass, $db);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>