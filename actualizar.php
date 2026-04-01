<?php
include 'db.php';

$id_antiguo = $_POST['id_antiguo'];
$id_nuevo   = $_POST['id_usuario'];
$nombre     = $_POST['nombre'];
$eps        = $_POST['eps'];

$sql = "UPDATE usuarios SET id_usuario='$id_nuevo', nombre='$nombre', eps='$eps' 
        WHERE id_usuario='$id_antiguo'";

if (mysqli_query($conexion, $sql)) {
    header("Location: index.php");
} else {
    echo "Error al actualizar: " . mysqli_error($conexion);
}
?>