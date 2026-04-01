<?php
include 'db.php';
$id = $_GET['id'];

mysqli_query($conexion, "DELETE FROM membresias WHERE id_usuario = '$id'");
mysqli_query($conexion, "DELETE FROM usuarios WHERE id_usuario = '$id'");

header("Location: index.php");
?>