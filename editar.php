<?php
include 'db.php';
$id = $_GET['id'];
$consulta = "SELECT * FROM usuarios WHERE id_usuario = '$id'";
$res = mysqli_query($conexion, $consulta);
$usuario = mysqli_fetch_array($res);
?>

<!DOCTYPE html>
<html>
<head><title>Editar Cliente</title></head>
<body>
    <h2>Editar Datos de Cliente</h2>
    <form action="actualizar.php" method="POST">
        <input type="hidden" name="id_antiguo" value="<?php echo $usuario['id_usuario']; ?>">
        
        <label>Documento:</label><br>
        <input type="number" name="id_usuario" value="<?php echo $usuario['id_usuario']; ?>"><br>
        
        <label>Nombre:</label><br>
        <input type="text" name="nombre" value="<?php echo $usuario['nombre']; ?>"><br>
        
        <label>EPS:</label><br>
        <input type="text" name="eps" value="<?php echo $usuario['eps']; ?>"><br><br>
        
        <button type="submit">Guardar Cambios</button>
        <a href="index.php">Cancelar</a>
    </form>
</body>
</html>