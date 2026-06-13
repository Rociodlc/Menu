<?php
session_start();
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

// Procesar el formulario de modificación
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    foreach ($_POST['empleados'] as $ID_Empleado => $datos) {
        $Nombre = $conn->real_escape_string($datos['Nombre']);
        $Fecha_Contratacion = $conn->real_escape_string($datos['Fecha_Contratacion']);
        $Salario = floatval($datos['Salario']);
        $Telefono = $conn->real_escape_string($datos['Telefono']);

        $sql = "UPDATE empleado SET 
                Nombre='$Nombre', 
                Fecha_Contratacion='$Fecha_Contratacion', 
                Salario=$Salario, 
                Telefono='$Telefono' 
                WHERE ID_Empleado=$ID_Empleado";

        if (!$conn->query($sql)) {
            echo "Error al actualizar el empleado con ID $ID_Empleado: " . $conn->error;
        }
    }
    header("Location: principal.php");
    exit();
}

// Consulta para obtener todos los empleados
$sql = "SELECT ID_Empleado, Nombre, Fecha_Contratacion, Salario, Telefono FROM empleado";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modificación de Empleados - Florería ERP</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        /* Estilos iguales a modificacion_producto.php */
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
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        input[type="text"], input[type="number"], input[type="date"] {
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
    </style>
</head>
<body>
    <div class="header">
        Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario']); ?> 👋
    </div>

    <div class="container">
        <h1>Modificación de Empleados</h1>
        <form method="POST" action="">
            <table>
                <thead>
                    <tr>
                        <th>ID Empleado</th>
                        <th>Nombre</th>
                        <th>Fecha Contratación</th>
                        <th>Salario</th>
                        <th>Teléfono</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>
                                    <td>{$row['ID_Empleado']}</td>
                                    <td><input type='text' name='empleados[{$row['ID_Empleado']}][Nombre]' value='{$row['Nombre']}'></td>
                                    <td><input type='date' name='empleados[{$row['ID_Empleado']}][Fecha_Contratacion]' value='{$row['Fecha_Contratacion']}'></td>
                                    <td><input type='number' step='0.01' name='empleados[{$row['ID_Empleado']}][Salario]' value='{$row['Salario']}'></td>
                                    <td><input type='text' name='empleados[{$row['ID_Empleado']}][Telefono]' value='{$row['Telefono']}'></td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5'>No hay empleados registrados</td></tr>";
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
</body>
</html>