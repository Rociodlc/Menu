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

// Lógica para eliminar un empleado
if (isset($_GET['eliminar'])) {
    $id_empleado = $_GET['eliminar'];
    $sql_delete = "DELETE FROM empleado WHERE ID_Empleado = $id_empleado";
    if ($conn->query($sql_delete)) {
        echo "<script>alert('Empleado eliminado correctamente.');</script>";
    } else {
        echo "<script>alert('Error al eliminar el empleado.');</script>";
    }
}

// Lógica para buscar empleados
$search = '';
if (isset($_GET['search'])) {
    $search = $_GET['search'];
}

// Consulta para obtener empleados
$sql = "SELECT ID_Empleado, Nombre, Fecha_Contratacion, Salario, Telefono FROM empleado 
        WHERE ID_Empleado LIKE '%$search%' OR Nombre LIKE '%$search%'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eliminar Empleado - Florería ERP</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        /* Estilos iguales a eliminar_producto.php */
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
        }
        .search-box input {
            padding: 8px;
            width: 300px;
        }
        .delete-btn {
            background-color: #f44336;
            color: white;
            border: none;
            padding: 5px 10px;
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
        <h1>Eliminar Empleado</h1>
        
        <div class="search-box">
            <form method="GET" action="">
                <input type="text" name="search" placeholder="Buscar por ID o nombre..." value="<?php echo htmlspecialchars($search); ?>">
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
                    <th>Acciones</th>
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
                                <td>
                                    <button class='delete-btn' onclick=\"confirmarEliminar({$row['ID_Empleado']})\">
                                        <i class='fas fa-trash'></i> Eliminar
                                    </button>
                                </td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='6'>No hay empleados registrados</td></tr>";
                }
                ?>
            </tbody>
        </table>

        <div class="button-group">
            <button type="button" class="form-button" onclick="window.location.href='principal.php'"><i class="fas fa-arrow-left"></i> Volver</button>
        </div>
    </div>

    <script>
        function confirmarEliminar(id_empleado) {
            if (confirm("¿Estás seguro de que deseas eliminar este empleado?")) {
                window.location.href = "?eliminar=" + id_empleado;
            }
        }
    </script>
</body>
</html>