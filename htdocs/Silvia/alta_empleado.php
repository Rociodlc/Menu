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

// Verificar si se ha enviado el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recuperar los valores del formulario
    $ID_Empleado = $_POST['ID_Empleado'] ?? '';
    $Nombre = $_POST['Nombre'] ?? '';
    $Fecha_Contratacion = $_POST['Fecha_Contratacion'] ?? '';
    $Salario = $_POST['Salario'] ?? '';
    $Telefono = $_POST['Telefono'] ?? '';

    // Validar que todos los campos estén presentes
    if (empty($ID_Empleado) || empty($Nombre) || empty($Fecha_Contratacion) || empty($Salario) || empty($Telefono)) {
        $error = "Todos los campos son obligatorios.";
    } else {
        // Verificar si el ID ya existe
        $sql_verificar = "SELECT ID_Empleado FROM empleado WHERE ID_Empleado = '$ID_Empleado'";
        $result_verificar = $conn->query($sql_verificar);

        if ($result_verificar->num_rows > 0) {
            $error = "El ID del empleado ya existe.";
        } else {
            // Insertar el nuevo empleado
            $sql = "INSERT INTO empleado (ID_Empleado, Nombre, Fecha_Contratacion, Salario, Telefono) 
                    VALUES ('$ID_Empleado', '$Nombre', '$Fecha_Contratacion', $Salario, '$Telefono')";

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
    <title>Alta de Empleado - Florería ERP</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        /* Estilos iguales a alta_producto.php */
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
        <h1>Alta de Empleado</h1>
        <div class="form-container">
            <?php if (isset($error)): ?>
                <div class="error-message"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label class="form-label" for="ID_Empleado">ID Empleado:</label>
                    <input type="number" id="ID_Empleado" name="ID_Empleado" class="form-input" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="Nombre">Nombre:</label>
                    <input type="text" id="Nombre" name="Nombre" class="form-input" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="Fecha_Contratacion">Fecha de Contratación:</label>
                    <input type="date" id="Fecha_Contratacion" name="Fecha_Contratacion" class="form-input" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="Salario">Salario:</label>
                    <input type="number" step="0.01" id="Salario" name="Salario" class="form-input" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="Telefono">Teléfono:</label>
                    <input type="text" id="Telefono" name="Telefono" class="form-input" required>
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