<?php
session_start();

// Verificar si el usuario está logueado
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

// Configuración de la base de datos
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "floreria_erp";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Verificar si se ha enviado el formulario de guardar
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recorrer los datos enviados
    foreach ($_POST['productos'] as $ID_producto => $datos) {
        $Tipo_Flores = $conn->real_escape_string($datos['Tipo_Flores']);
        $Ocasion = $conn->real_escape_string($datos['Ocasion']);
        $Color = $conn->real_escape_string($datos['Color']);
        $Tamaño = $conn->real_escape_string($datos['Tamaño']);
        $Cantidad_Disponible = intval($datos['Cantidad_Disponible']);
        $Tiempo_Elaboracion = intval($datos['Tiempo_Elaboracion']);
        $ID_Proveedor = intval($datos['ID_Proveedor']);

        // Consulta para actualizar el producto
        $sql = "UPDATE producto SET 
                Tipo_Flores='$Tipo_Flores', 
                Ocasion='$Ocasion', 
                Color='$Color', 
                Tamaño='$Tamaño', 
                Cantidad_Disponible=$Cantidad_Disponible, 
                Tiempo_Elaboracion=$Tiempo_Elaboracion, 
                ID_Proveedor=$ID_Proveedor 
                WHERE ID_producto=$ID_producto";

        // Ejecutar la consulta y verificar si hubo errores
        if (!$conn->query($sql)) {
            echo "Error al actualizar el producto con ID $ID_producto: " . $conn->error;
        }
    }

    // Redirigir a la pantalla principal después de guardar
    header("Location: principal.php");
    exit();
}

// Consulta para obtener todos los productos
$sql = "SELECT ID_producto, Tipo_Flores, Ocasion, Color, Tamaño, Cantidad_Disponible, Tiempo_Elaboracion, ID_Proveedor FROM producto";
$result = $conn->query($sql);

// Verificar si la consulta se ejecutó correctamente
if ($result === false) {
    die("Error en la consulta SQL: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modificación de Productos - Florería ERP</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .header {
            background-color: #4CAF50;
            color: white;
            padding: 15px;
            text-align: center;
            font-size: 20px;
        }
        .container {
            padding: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        input[type="text"], input[type="number"], select {
            width: 100%;
            padding: 5px;
            box-sizing: border-box;
        }
        .button-group {
            margin-top: 20px;
            text-align: right;
        }
        .form-button {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .form-button.cancel-button {
            background-color: #f44336;
        }
        .form-button:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>

    <div class="header">
        Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario']); ?> 👋
    </div>

    <div class="container">
        <h1>Modificación de Productos</h1>
        <form method="POST" action="">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tipo de Flores</th>
                        <th>Ocasión</th>
                        <th>Color</th>
                        <th>Tamaño</th>
                        <th>Cantidad Disponible</th>
                        <th>Tiempo de Elaboración (días)</th>
                        <th>ID Proveedor</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>
                            <td>{$row['ID_producto']}</td>
                            <td><input type='text' name='productos[{$row['ID_producto']}][Tipo_Flores]' value='{$row['Tipo_Flores']}'></td>
                            <td><input type='text' name='productos[{$row['ID_producto']}][Ocasion]' value='{$row['Ocasion']}'></td>
                            <td><input type='text' name='productos[{$row['ID_producto']}][Color]' value='{$row['Color']}'></td>
                            <td><input type='text' name='productos[{$row['ID_producto']}][Tamaño]' value='{$row['Tamaño']}'></td>
                            <td><input type='number' name='productos[{$row['ID_producto']}][Cantidad_Disponible]' value='{$row['Cantidad_Disponible']}'></td>
                            <td><input type='number' name='productos[{$row['ID_producto']}][Tiempo_Elaboracion]' value='{$row['Tiempo_Elaboracion']}'></td>
                            <td><input type='number' name='productos[{$row['ID_producto']}][ID_Proveedor]' value='{$row['ID_Proveedor']}'></td>
                          </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='8'>No hay productos disponibles</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
            <div class="button-group">
                <button type="submit" class="form-button"><i class='fas fa-save'></i> Guardar</button>
                <button type="button" class="form-button cancel-button" onclick="window.location.href='principal.php'"><i class='fas fa-times'></i> Cancelar</button>
            </div>
        </form>
    </div>

    <?php
    // Cerrar conexión
    $conn->close();
    ?>
</body>
</html>