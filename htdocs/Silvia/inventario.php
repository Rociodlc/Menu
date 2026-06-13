<?php
session_start(); // Iniciar sesión para verificar si el usuario está logueado

// Verificar si el usuario está logueado
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php"); // Redirigir al login si no hay sesión
    exit();
}

// Configuración de la base de datos
$servername = "localhost"; // Servidor de la base de datos
$username = "root"; // Usuario de la base de datos
$password = ""; // Contraseña de la base de datos
$dbname = "floreria_erp"; // Nombre de la base de datos

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Consulta para obtener todos los productos
$sql = "SELECT * FROM producto"; // Asegúrate de que el nombre de la tabla sea correcto
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Productos - Florería ERP</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 20px;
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
            margin-top: 100px; /* Espacio para evitar que la cabecera cubra el contenido */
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
            background-color: #28a745;
            color: white;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        .btn {
            padding: 5px 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            margin-right: 5px;
        }
        .btn-edit {
            background-color: #ffc107;
            color: black;
        }
        .btn-delete {
            background-color: #dc3545;
            color: white;
        }
        .btn-add {
            background-color: #28a745;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

    <!-- Encabezado -->
    <div class="header">
        Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario']); ?> 👋
    </div>

    <!-- Contenedor principal -->
    <div class="container">
        <h1>Lista de Productos</h1>

        <!-- Botón para agregar nuevo producto -->
        <a href="alta_producto.php" class="btn btn-add"><i class="fas fa-plus"></i> Agregar Producto</a>

        <!-- Tabla de productos -->
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Referencia</th>
                    <th>Nombre</th>
                    <th>Stock</th>
                    <th>Precio</th>
                    <th>Activo</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Verificar si hay resultados
                if ($result->num_rows > 0) {
                    // Salida de cada fila
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>
                                <td>" . $row["idproducto"] . "</td>
                                <td>" . $row["referencia"] . "</td>
                                <td>" . $row["nombre"] . "</td>
                                <td>" . $row["stock"] . "</td>
                                <td>" . $row["precio"] . "</td>
                                <td>" . ($row["activo"] ? 'Sí' : 'No') . "</td>
                                <td>
                                    <button class='btn btn-edit' onclick=\"window.location.href='editar_producto.php?id=" . $row["idproducto"] . "'\"><i class='fas fa-edit'></i> Editar</button>
                                    <button class='btn btn-delete' onclick=\"if(confirm('¿Estás seguro de eliminar este producto?')) { window.location.href='eliminar_producto.php?id=" . $row["idproducto"] . "'; }\"><i class='fas fa-trash'></i> Eliminar</button>
                                </td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='7'>No hay productos disponibles</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <?php
    // Cerrar conexión
    $conn->close();
    ?>
</body>
</html>