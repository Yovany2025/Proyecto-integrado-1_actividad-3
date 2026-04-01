<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sparta Gym - Panel de Control</title>
    <style>
        :root {
        --principal: #ff6600; 
        --oscuro: #1a1a1a;    
        --gris: #2d2d2d;      
        --texto: #ffffff;     
    }

    body { 
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
        background-color: var(--oscuro); 
        color: var(--texto);
        margin: 0; padding: 20px;
    }

    .contenedor { 
        max-width: 1000px; 
        margin: auto; 
        background: var(--gris); 
        padding: 30px; 
        border-radius: 15px; 
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        border-top: 5px solid var(--principal);
    }

    h1, h2 { color: var(--principal); text-transform: uppercase; letter-spacing: 2px; }

    form { display: flex; flex-wrap: wrap; gap: 15px; margin-bottom: 30px; background: #3d3d3d; padding: 20px; border-radius: 10px; }
    input, select { padding: 12px; border-radius: 5px; border: none; background: #555; color: white; flex: 1; min-width: 150px; }
    button { background: var(--principal); color: white; border: none; padding: 12px 25px; border-radius: 5px; cursor: pointer; font-weight: bold; transition: 0.3s; }
    button:hover { background: #e65c00; transform: scale(1.05); }

    /* Estilo de la Tabla */
    table { width: 100%; border-collapse: collapse; margin-top: 20px; border-radius: 10px; overflow: hidden; }
    th { background-color: var(--principal); color: white; padding: 15px; text-transform: uppercase; font-size: 0.9em; }
    td { padding: 15px; background: #333; border-bottom: 1px solid #444; }
    tr:hover td { background: #444; }

    /* Botones de Acción */
    .btn-editar { color: #00ccff; text-decoration: none; font-weight: bold; }
    .btn-eliminar { color: #ff3333; text-decoration: none; font-weight: bold; margin-left: 10px; }
    .btn-editar:hover, .btn-eliminar:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="contenedor">
        <h1>Sparta Gym - Registro de Membresías</h1>
        
        <form action="guardar.php" method="POST">
            <input type="number" name="id_usuario" placeholder="Documento (ID)" required>
            <input type="text" name="nombre" placeholder="Nombre Completo" required>
            <input type="text" name="eps" placeholder="EPS">
            
            <label>Plan:</label>
            <select name="id_plan" required>
                <option value="1">Mensual ($80.000)</option>
                <option value="2">Trimestral ($210.000)</option>
                <option value="3">Anual ($700.000)</option>
            </select>
            
            <button type="submit">Registrar Cliente</button>
        </form>

        <hr>

        <h2>Clientes Registrados</h2>
        <div style="margin-bottom: 20px;">
    <form action="index.php" method="GET" style="background: none; padding: 0; box-shadow: none; display: flex; align-items: center; gap: 10px;">
        <input type="number" name="buscar" placeholder="Buscar por ID (Cédula)..." style="max-width: 250px; flex: none;">
        <button type="submit" style="background: #444; padding: 10px 20px;">🔍 Buscar</button>
        <a href="index.php" style="color: var(--principal); text-decoration: none; font-weight: bold;">Ver todos</a>
    </form>
</div>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Vencimiento</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php

$busqueda = isset($_GET['buscar']) ? $_GET['buscar'] : '';


if ($busqueda != '') {

    $consulta = "SELECT u.id_usuario, u.nombre, m.fecha_vencimiento, m.estado FROM usuarios u INNER JOIN membresias m ON u.id_usuario = m.id_usuario WHERE u.id_usuario = '$busqueda'";
} else {
    // Si NO hay búsqueda, mostramos todos
    $consulta = "SELECT u.id_usuario, u.nombre, m.fecha_vencimiento, m.estado FROM usuarios u INNER JOIN membresias m ON u.id_usuario = m.id_usuario";
}

$resultado = mysqli_query($conexion, $consulta);

while($fila = mysqli_fetch_array($resultado)) {
    echo "<tr>";
    echo "<td>" . $fila['id_usuario'] . "</td>";
    echo "<td>" . $fila['nombre'] . "</td>";
    echo "<td>" . $fila['fecha_vencimiento'] . "</td>";
    echo "<td>" . $fila['estado'] . "</td>";
    echo "<td>
            <a class='btn-editar' href='editar.php?id=" . $fila['id_usuario'] . "'>Editar</a> | 
            <a class='btn-eliminar' href='eliminar.php?id=" . $fila['id_usuario'] . "'>Eliminar</a>
        </td>";
    echo "</tr>";
}
?>
        </tbody>
        </table>
    </div>
</body>
</html>