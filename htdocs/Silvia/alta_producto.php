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
    $codigo = $_POST['codigo'] ?? '';
    $ID_Proveedor = $_POST['ID_Proveedor'] ?? '';
    $Tipo_Flores = $_POST['Tipo_Flores'] ?? '';
    $Tamaño = $_POST['Tamaño'] ?? '';
    $Color = $_POST['Color'] ?? '';
    $Ocasion = $_POST['Ocasion'] ?? '';
    $Tiempo_Elaboracion = $_POST['Tiempo_Elaboracion'] ?? '';
    $Cantidad_Disponible = $_POST['Cantidad_Disponible'] ?? '';

    // Validar que todos los campos estén presentes
    if (empty($codigo) || empty($ID_Proveedor) || empty($Tipo_Flores) || empty($Tamaño) || empty($Color) || empty($Ocasion) || empty($Tiempo_Elaboracion) || empty($Cantidad_Disponible)) {
        echo "Todos los campos son obligatorios.";
        exit();
    }

    // Verificar si el código ya existe en la base de datos
    $sql_verificar = "SELECT ID_Producto FROM producto WHERE ID_Producto = '$codigo'";
    $result_verificar = $conn->query($sql_verificar);

    if ($result_verificar->num_rows > 0) {
        // Si el código ya existe, mostrar un mensaje de error
        $error = "El código del producto ya existe. Por favor, ingrese un código único.";
    } else {
        // Si el código no existe, insertar el nuevo producto
        $sql = "INSERT INTO producto (ID_Producto, ID_Proveedor, Tipo_Flores, Tamaño, Color, Ocasion, Tiempo_Elaboracion, Cantidad_Disponible)
                VALUES ('$codigo', '$ID_Proveedor', '$Tipo_Flores', '$Tamaño', '$Color', '$Ocasion', '$Tiempo_Elaboracion', '$Cantidad_Disponible')";

        if ($conn->query($sql) === TRUE) {
            // Redirigir a pantalla_principal.php después de guardar
            header("Location: principal.php");
            exit();
        } else {
            $error = "Error: " . $sql . "<br>" . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alta de Producto - Florería ERP</title>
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
        #codigo-error {
            color: #dc3545;
            font-size: 14px;
            margin-top: 5px;
        }
    </style>
</head>
<body>

    <div class="header">
        Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario']); ?> 👋
    </div>

    <div class="container">
        <h1>Alta de Producto</h1>
        <div class="form-container">
            <!-- Mostrar mensaje de error si existe -->
            <?php if (isset($error)): ?>
                <div class="error-message"><?php echo $error; ?></div>
            <?php endif; ?>

            <form id="form-producto" method="POST" action="">
                <div class="form-group">
                    <label class="form-label" for="codigo">Código:</label>
                    <input type="text" id="codigo" name="codigo" class="form-input" required oninput="verificarCodigo(this.value)">
                    <div id="codigo-error"></div>
                </div>
                <div class="form-group">
                    <label class="form-label" for="ID_Proveedor">ID_Proveedor:</label>
                    <input type="text" id="ID_Proveedor" name="ID_Proveedor" class="form-input" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="Tipo_Flores">Tipo de Flores:</label>
                    <input type="text" id="Tipo_Flores" name="Tipo_Flores" class="form-input" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="Tamaño">Tamaño:</label>
                    <input type="text" id="Tamaño" name="Tamaño" class="form-input" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="Color">Color:</label>
                    <input type="text" id="Color" name="Color" class="form-input" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="Ocasion">Ocasión:</label>
                    <input type="text" id="Ocasion" name="Ocasion" class="form-input" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="Tiempo_Elaboracion">Tiempo de Elaboración:</label>
                    <input type="text" id="Tiempo_Elaboracion" name="Tiempo_Elaboracion" class="form-input" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="Cantidad_Disponible">Cantidad Disponible:</label>
                    <input type="number" id="Cantidad_Disponible" name="Cantidad_Disponible" class="form-input" required>
                </div>
                <div class="button-group">
                    <button type="submit" class="form-button"><i class="fas fa-save icon"></i>Guardar</button>
                    <button type="button" class="form-button cancel-button" onclick="window.location.href='pantalla_principal.php'"><i class="fas fa-times icon"></i>Cancelar</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Función para verificar si el código ya existe
        function verificarCodigo(codigo) {
            const codigoError = document.getElementById('codigo-error');

            if (codigo.length === 0) {
                codigoError.textContent = '';
                return;
            }

            // Realizar una solicitud AJAX al servidor
            const xhr = new XMLHttpRequest();
            xhr.open('GET', `verificar_codigo.php?codigo=${codigo}`, true);
            xhr.onload = function() {
                if (xhr.status === 200) {
                    const respuesta = JSON.parse(xhr.responseText);
                    if (respuesta.existe) {
                        codigoError.textContent = 'El código ya está registrado en el sistema.';
                    } else {
                        codigoError.textContent = '';
                    }
                }
            };
            xhr.send();
        }
    </script>
</body>
</html>