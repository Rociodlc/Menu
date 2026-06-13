<?php
session_start();

// Verificar si el usuario está logueado
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

// Configuración de la base de datos
$servername = "localhost"; // Cambia esto si es necesario
$username = "root"; // Cambia esto por tu usuario
$password = ""; // Cambia esto por tu contraseña
$dbname = "floreria_erp"; // Cambia esto por tu base de datos

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Lógica para eliminar un producto
if (isset($_GET['eliminar'])) {
    $id_producto = $_GET['eliminar'];
    $sql_delete = "DELETE FROM producto WHERE ID_Producto = $id_producto";
    if ($conn->query($sql_delete)) {
        echo "<script>alert('Producto eliminado correctamente.');</script>";
    } else {
        echo "<script>alert('Error al eliminar el producto.');</script>";
    }
}

// Lógica para buscar productos
$search = '';
if (isset($_GET['search'])) {
    $search = $_GET['search'];
}

// Consulta para obtener productos (filtrados por búsqueda si existe)
$sql = "SELECT ID_Producto, ID_Proveedor, Tipo_Flores, Cantidad_Disponible FROM producto 
        WHERE ID_Producto LIKE '%$search%' OR Tipo_Flores LIKE '%$search%'";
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
    <title>Pantalla Principal - Florería ERP</title>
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
        .menu {
            background: rgba(255, 255, 255, 0.9);
            width: 100%;
            padding: 10px;
            display: flex;
            justify-content: center;
            position: fixed;
            top: 80px;
            left: 0;
            z-index: 999;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(5px);
        }
        .menu-item {
            position: relative;
            padding: 12px 24px;
            cursor: pointer;
            font-weight: bold;
            color: #333;
            transition: all 0.3s ease;
        }
        .menu-item:hover {
            background: #e9ecef;
            border-radius: 5px;
        }
        .dropdown {
            display: none;
            position: absolute;
            top: 50px;
            left: 0;
            background: white;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            width: 180px;
            z-index: 1001;
        }
        .dropdown .option {
            padding: 12px;
            cursor: pointer;
            transition: background 0.3s;
            border-bottom: 1px solid #eee;
            color: #555;
        }
        .dropdown .option:last-child {
            border-bottom: none;
        }
        .dropdown .option:hover {
            background: #f1f8e9;
            color: #28a745;
        }
        .container {
            margin-top: 140px;
            text-align: center;
            padding: 30px;
            background: rgba(255, 255, 255, 0.9);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            border-radius: 12px;
            width: 80%;
            max-width: 800px;
            backdrop-filter: blur(5px);
        }
        .logo {
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 1001;
            width: 120px;
            height: auto;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            animation: float 3s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-10px);
            }
        }
        .logout-btn {
            display: inline-block;
            background: #dc3545;
            color: white;
            text-decoration: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 16px;
            margin-top: 20px;
            transition: background 0.3s;
        }
        .logout-btn:hover {
            background: #c82333;
        }
        .welcome-message {
            font-size: 20px;
            color: #333;
            margin-bottom: 20px;
        }
        .decorative-line {
            width: 50px;
            height: 4px;
            background: #28a745;
            margin: 20px auto;
            border-radius: 2px;
        }
        .icon {
            margin-right: 8px;
        }
        .productos-section {
            margin-top: 20px;
            text-align: left;
            width: 100%;
        }
        .productos-section h2 {
            color: #28a745;
            margin-bottom: 10px;
        }
        .productos-section table {
            width: 100%;
            border-collapse: collapse;
        }
        .productos-section th, .productos-section td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .productos-section th {
            background-color: #28a745;
            color: white;
        }
        .productos-section tr:hover {
            background-color: #f1f1f1;
        } 
        .search-box {
            margin-bottom: 20px;
            display: flex;
            justify-content: center;
        }
        .search-box input[type="text"] {
            padding: 10px;
            width: 300px;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-right: 10px;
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
        .delete-btn {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
        }
        .delete-btn:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>

    <!-- Logo en la esquina superior izquierda -->
    <img src="foto.jpg" alt="Logo de la Florería" class="logo">

    <!-- Encabezado -->
    <div class="header">
        Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario']); ?> 👋
    </div>

    <!-- Menú superior -->
    <div class="menu">
        <!-- Menú anterior... -->
    </div>

    <!-- Contenedor principal -->
    <div class="container">
        <!-- Sección de bienvenida inicial -->
        <div id="welcome-section">
            <div class="welcome-message">Has ingresado correctamente al sistema.</div>
            <div class="decorative-line"></div>
            <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt icon"></i>Cerrar sesión</a>
        </div>

        <!-- Sección de productos -->
        <div class="productos-section">
            <h2>Productos Registrados</h2>
            <!-- Formulario de búsqueda -->
            <div class="search-box">
                <form method="GET" action="">
                    <input type="text" name="search" placeholder="Buscar por ID o nombre..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit"><i class="fas fa-search"></i> Buscar</button>
                </form>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>ID Producto</th>
                        <th>ID Proveedor</th>
                        <th>Tipo de Flores</th>
                        <th>Cantidad Disponible</th>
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
                                    <td>" . ($row["ID_Producto"] ?? 'N/A') . "</td>
                                    <td>" . ($row["ID_Proveedor"] ?? 'N/A') . "</td>
                                    <td>" . ($row["Tipo_Flores"] ?? 'N/A') . "</td>
                                    <td>" . ($row["Cantidad_Disponible"] ?? 'N/A') . "</td>
                                    <td>
                                        <button class='delete-btn' onclick=\"confirmarEliminar(" . ($row["ID_Producto"] ?? '0') . ")\">
                                            <i class='fas fa-trash'></i> Eliminar
                                        </button>
                                    </td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5'>No hay productos disponibles</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php
    // Cerrar conexión
    $conn->close();
    ?>
    <script>
        // Función para mostrar/ocultar los submenús
        function toggleDropdown(id) {
            let dropdown = document.getElementById(id);
            let allDropdowns = document.querySelectorAll('.dropdown');

            // Ocultar todos los dropdowns excepto el que se está mostrando
            allDropdowns.forEach(d => {
                if (d !== dropdown) {
                    d.style.display = 'none';
                }
            });

            // Mostrar u ocultar el dropdown actual
            dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
        }

        // Cerrar los submenús al hacer clic fuera de ellos
        document.addEventListener('click', function(event) {
            if (!event.target.closest('.menu-item')) {
                document.querySelectorAll('.dropdown').forEach(d => d.style.display = 'none');
            }
        });

        // Función para confirmar la eliminación de un producto
        function confirmarEliminar(id_producto) {
            if (confirm("¿Estás seguro de que deseas eliminar este producto?")) {
                window.location.href = "?eliminar=" + id_producto;
            }
        }
    </script>
</body>
</html>