<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "floreria_erp";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    foreach ($_POST['proveedores'] as $ID_Proveedor => $datos) {
        $Tipo = intval($datos['Tipo']);
        $Dias_Entrega = intval($datos['Dias_Entrega']);
        $Venta_Producto = $conn->real_escape_string($datos['Venta_Producto']);

        $sql = "UPDATE proveedor SET 
                Tipo=$Tipo, 
                Dias_Entrega=$Dias_Entrega, 
                Venta_Producto='$Venta_Producto' 
                WHERE ID_Proveedor=$ID_Proveedor";

        if (!$conn->query($sql)) {
            echo "Error al actualizar el proveedor con ID $ID_Proveedor: " . $conn->error;
        }
    }
    header("Location: principal.php");
    exit();
}

$sql = "SELECT ID_Proveedor, Tipo, Dias_Entrega, Venta_Producto FROM proveedor";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modificación de Proveedores - Florería ERP</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            background-image: url('fondo.jpg');
            background-size: cover;
            background-position: center;
        }
        .header {
            background: linear-gradient(135deg, #28a745, #218838);
            color: white;
            width: 100%;
            padding: 20px;
            text-align: center;
            font-size: 24px;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .container {
            margin-top: 80px;
            text-align: center;
            padding: 30px;
            background: rgba(255, 255, 255, 0.9);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            border-radius: 12px;
            width: 80%;
            max-width: 1000px;
            backdrop-filter: blur(5px);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #28a745;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        tr:hover {
            background-color: #e9e9e9;
        }
        input[type="text"], input[type="number"], select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .button-group {
            margin-top: 20px;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
        .form-button {
            background-color: #28a745;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .form-button.cancel-button {
            background-color: #6c757d;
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
        <h1>Modificación de Proveedores</h1>
        <form method="POST" action="">
            <table>
                <thead>
                    <tr>
                        <th>ID Proveedor</th>
                        <th>Tipo</th>
                        <th>Días Entrega</th>
                        <th>Producto Principal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>
                                    <td>{$row['ID_Proveedor']}</td>
                                    <td>
                                        <select name='proveedores[{$row['ID_Proveedor']}][Tipo]'>
                                            <option value='1'" . ($row['Tipo'] == 1 ? ' selected' : '') . ">Flores</option>
                                            <option value='2'" . ($row['Tipo'] == 2 ? ' selected' : '') . ">Materiales</option>
                                            <option value='3'" . ($row['Tipo'] == 3 ? ' selected' : '') . ">Otros</option>
                                        </select>
                                    </td>
                                    <td><input type='number' name='proveedores[{$row['ID_Proveedor']}][Dias_Entrega]' value='{$row['Dias_Entrega']}'></td>
                                    <td><input type='text' name='proveedores[{$row['ID_Proveedor']}][Venta_Producto]' value='{$row['Venta_Producto']}'></td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4' style='text-align: center;'>No hay proveedores registrados</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
            <div class="button-group">
                <button type="submit" class="form-button"><i class="fas fa-save"></i> Guardar Cambios</button>
                <a href="principal.php" class="form-button cancel-button"><i class="fas fa-times"></i> Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>