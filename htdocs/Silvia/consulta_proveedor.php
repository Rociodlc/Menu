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

$search_id = '';
$search_producto = '';
if (isset($_GET['search_id'])) {
    $search_id = $_GET['search_id'];
}
if (isset($_GET['search_producto'])) {
    $search_producto = $_GET['search_producto'];
}

$sql = "SELECT ID_Proveedor, Tipo, Dias_Entrega, Venta_Producto FROM proveedor 
        WHERE (ID_Proveedor LIKE '%$search_id%') 
        AND (Venta_Producto LIKE '%$search_producto%')";
$result = $conn->query($sql);

function getTipoProveedor($tipo) {
    switch($tipo) {
        case 1: return 'Flores';
        case 2: return 'Materiales';
        case 3: return 'Otros';
        default: return 'Desconocido';
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta de Proveedores - Florería ERP</title>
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
        .search-box {
            margin-bottom: 20px;
            display: flex;
            justify-content: center;
            gap: 10px;
        }
        .search-box input[type="text"] {
            padding: 10px;
            width: 250px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .search-box button {
            padding: 10px 20px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .search-box button:hover {
            background-color: #218838;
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
        .button-group {
            margin-top: 20px;
            text-align: right;
        }
        .back-button {
            background-color: #6c757d;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .back-button:hover {
            background-color: #5a6268;
        }
    </style>
</head>
<body>
    <div class="header">
        Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario']); ?> 👋
    </div>

    <div class="container">
        <h1>Consulta de Proveedores</h1>
        
        <div class="search-box">
            <form method="GET" action="">
                <input type="text" name="search_id" placeholder="Buscar por ID..." value="<?php echo htmlspecialchars($search_id); ?>">
                <input type="text" name="search_producto" placeholder="Buscar por Producto..." value="<?php echo htmlspecialchars($search_producto); ?>">
                <button type="submit"><i class="fas fa-search"></i> Buscar</button>
            </form>
        </div>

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
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>
                                <td>{$row['ID_Proveedor']}</td>
                                <td>".getTipoProveedor($row['Tipo'])."</td>
                                <td>{$row['Dias_Entrega']}</td>
                                <td>{$row['Venta_Producto']}</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='4' style='text-align: center;'>No hay proveedores registrados</td></tr>";
                }
                ?>
            </tbody>
        </table>

        <div class="button-group">
            <a href="principal.php" class="back-button"><i class="fas fa-arrow-left"></i> Volver al Menú</a>
        </div>
    </div>
</body>
</html>