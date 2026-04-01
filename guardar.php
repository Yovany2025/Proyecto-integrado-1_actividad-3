<?php
include 'db.php';

// Recibimos datos
$id_usuario = $_POST['id_usuario'];
$nombre     = $_POST['nombre'];
$eps        = $_POST['eps'];
$id_plan    = $_POST['id_plan'];

$sql_user = "INSERT INTO usuarios (id_usuario, nombre, eps) VALUES ('$id_usuario', '$nombre', '$eps')";
mysqli_query($conexion, $sql_user);


$fecha_inicio = date('Y-m-d'); 

if ($id_plan == 1) { $dias = 30; }
elseif ($id_plan == 2) { $dias = 90; }
else { $dias = 365; }

$fecha_vencimiento = date('Y-m-d', strtotime($fecha_inicio . " + $dias days"));
$sql_mem = "INSERT INTO membresias (id_usuario, id_plan, fecha_inicio, fecha_vencimiento, estado) 
            VALUES ('$id_usuario', '$id_plan', '$fecha_inicio', '$fecha_vencimiento', 'Activo')";

if (mysqli_query($conexion, $sql_mem)) {
    echo "<script>alert('¡Cliente y Membresía registrados! Vence el: $fecha_vencimiento'); window.location='index.php';</script>";
} else {
    echo "Error: " . mysqli_error($conexion);
}
?>