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
    $ID_Proveedor = $_POST['ID_Proveedor'] ?? '';
    $Tipo = $_POST['Tipo'] ?? '';
    $Dias_Entrega = $_POST['Dias_Entrega'] ?? '';
    $Venta_Producto = $_POST['Venta_Producto'] ?? '';

    if (empty($ID_Proveedor) || empty($Tipo) || empty($Dias_Entrega) || empty($Venta_Producto)) {
        $error = "Todos los campos son obligatorios.";
    } else {
        $sql_verificar = "SELECT ID_Proveedor FROM proveedor WHERE ID_Proveedor = '$ID_Proveedor'";
        $result_verificar = $conn->query($sql_verificar);

        if ($result_verificar->num_rows > 0) {
            $error = "El ID del proveedor ya existe.";
        } else {
            $sql = "INSERT INTO proveedor (ID_Proveedor, Tipo, Dias_Entrega, Venta_Producto) 
                    VALUES ('$ID_Proveedor', '$Tipo', $Dias_Entrega, '$Venta_Producto')";

            if ($conn->query($sql) === TRUE) {
                header("Location: principal.php");
                exit();
            } else {
                $error = "Error: " . $sql . "<br>" . $conn->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alta de Proveedor - Florería ERP</title>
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
        .form-container {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .form-input {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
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
        .error-message {
            color: #dc3545;
            margin-bottom: 15px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario']); ?> 👋
    </div>

    <div class="container">
        <h1>Alta de Proveedor</h1>
        <div class="form-container">
            <?php if (isset($error)): ?>
                <div class="error-message"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label class="form-label" for="ID_Proveedor">ID Proveedor:</label>
                    <input type="number" id="ID_Proveedor" name="ID_Proveedor" class="form-input" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="Tipo">Tipo:</label>
                    <select id="Tipo" name="Tipo" class="form-input" required>
                        <option value="1">Flores</option>
                        <option value="2">Materiales</option>
                        <option value="3">Otros</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label" for="Dias_Entrega">Días de Entrega:</label>
                    <input type="number" id="Dias_Entrega" name="Dias_Entrega" class="form-input" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="Venta_Producto">Producto Principal:</label>
                    <input type="text" id="Venta_Producto" name="Venta_Producto" class="form-input" required>
                </div>
                <div class="button-group">
                    <button type="submit" class="form-button"><i class="fas fa-save icon"></i> Guardar</button>
                    <button type="button" class="form-button cancel-button" onclick="window.location.href='principal.php'"><i class="fas fa-times icon"></i> Cancelar</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>