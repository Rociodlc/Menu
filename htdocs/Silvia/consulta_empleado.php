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

// Inicializar variables de búsqueda
$search_id = '';
$search_nombre = '';
if (isset($_GET['search_id'])) {
    $search_id = $_GET['search_id'];
}
if (isset($_GET['search_nombre'])) {
    $search_nombre = $_GET['search_nombre'];
}

// Consulta para obtener empleados
$sql = "SELECT ID_Empleado, Nombre, Fecha_Contratacion, Salario, Telefono FROM empleado 
        WHERE (ID_Empleado LIKE '%$search_id%') 
        AND (Nombre LIKE '%$search_nombre%')";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta de Empleados - Florería ERP</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        /* Estilos iguales a consulta_producto.php */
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
        .search-box {
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
        }
        .search-box input {
            padding: 8px;
            width: 200px;
        }
        .search-box button {
            padding: 8px 16px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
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
    </style>
</head>
<body>
    <div class="header">
        Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario']); ?> 👋
    </div>

    <div class="container">
        <h1>Consulta de Empleados</h1>
        
        <div class="search-box">
            <form method="GET" action="">
                <input type="text" name="search_id" placeholder="Buscar por ID..." value="<?php echo htmlspecialchars($search_id); ?>">
                <input type="text" name="search_nombre" placeholder="Buscar por Nombre..." value="<?php echo htmlspecialchars($search_nombre); ?>">
                <button type="submit" class="form-button"><i class="fas fa-search"></i> Buscar</button>
            </form>
        </div>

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
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>
                                <td>{$row['ID_Empleado']}</td>
                                <td>{$row['Nombre']}</td>
                                <td>{$row['Fecha_Contratacion']}</td>
                                <td>{$row['Salario']}</td>
                                <td>{$row['Telefono']}</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>No hay empleados registrados</td></tr>";
                }
                ?>
            </tbody>
        </table>

        <div class="button-group">
            <button type="button" class="form-button" onclick="window.location.href='principal.php'"><i class="fas fa-arrow-left"></i> Volver</button>
        </div>
    </div>
</body>
</html>