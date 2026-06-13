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

// Consulta para obtener todos los productos
$sql = "SELECT ID_Producto, ID_Proveedor, Tipo_Flores, Cantidad_Disponible FROM producto";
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
        
    </style>
</head>
<body>

    <!-- Logo en la esquina superior izquierda -->
    <img src="foto.jpg" alt="Logo de la Florería" class="logo">

   <!-- Encabezado -->
<div class="header">
    <span class="logo-text">Florería ERP</span>
    Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario']); ?> 👋
    
</div>


    <!-- Menú superior -->
    <div class="menu">
        <div class="menu-item" onclick="toggleDropdown('empleado-dropdown')">
            <i class="fas fa-users icon"></i>Empleado
            <div id="empleado-dropdown" class="dropdown">
                <div class="option" onclick="window.location.href='alta_empleado.php'"><i class="fas fa-plus icon"></i>Alta</div>
                <div class="option" onclick="window.location.href='eliminar_empleado.php'"><i class="fas fa-minus icon"></i>Baja</div>
                <div class="option" onclick="window.location.href='modificacion_empleado.php'"><i class="fas fa-edit icon"></i>Modificación</div>
                <div class="option" onclick="window.location.href='consulta_empleado.php'"><i class="fas fa-search icon"></i>Consulta</div>
            </div>
        </div>
        <div class="menu-item" onclick="toggleDropdown('venta-dropdown')">
            <i class="fas fa-shopping-cart icon"></i>Venta
            <div id="venta-dropdown" class="dropdown">
                <div class="option"><i class="fas fa-plus icon"></i>Alta</div>
                <div class="option"><i class="fas fa-minus icon"></i>Baja</div>
                <div class="option"><i class="fas fa-edit icon"></i>Modificación</div>
                <div class="option"><i class="fas fa-search icon"></i>Consulta</div>
            </div>
        </div>
        <div class="menu-item" onclick="toggleDropdown('producto-dropdown')">
            <i class="fas fa-box icon"></i>Producto
            <div id="producto-dropdown" class="dropdown">
                <div class="option" onclick="window.location.href='alta_producto.php'"><i class="fas fa-plus icon"></i>Alta</div>
                <div class="option" onclick="window.location.href='eliminar_producto.php'"><i class="fas fa-minus icon"></i>Baja</div>
                <div class="option" onclick="window.location.href='modificacion_producto.php'"><i class="fas fa-edit icon"></i>Modificación</div>
                <div class="option" onclick="window.location.href='consulta_producto.php'"><i class="fas fa-search icon"></i>Consulta</div>
            </div>
        </div>
        <div class="menu-item" onclick="toggleDropdown('proveedor-dropdown')">
            <i class="fas fa-truck icon"></i>Proveedor
            <div id="proveedor-dropdown" class="dropdown">
                <div class="option" onclick="window.location.href='alta_proveedor.php'"><i class="fas fa-plus icon"></i>Alta</div>
                <div class="option" onclick="window.location.href='eliminar_proveedor.php'"><i class="fas fa-minus icon"></i>Baja</div>
                <div class="option" onclick="window.location.href='modificacion_proveedor.php'"><i class="fas fa-edit icon"></i>Modificación</div>
                <div class="option" onclick="window.location.href='consulta_proveedor.php'"><i class="fas fa-search icon"></i>Consulta</div>
            </div>
        </div>
        <div class="menu-item" onclick="toggleDropdown('cliente-dropdown')">
            <i class="fas fa-user icon"></i>Cliente
            <div id="cliente-dropdown" class="dropdown">
                <div class="option" onclick="window.location.href='alta_cliente.php'"><i class="fas fa-plus icon"></i>Alta</div>
                <div class="option" onclick="window.location.href='eliminar_cliente.php'"><i class="fas fa-minus icon"></i>Baja</div>
                <div class="option" onclick="window.location.href='modificacion_cliente.php'"><i class="fas fa-edit icon"></i>Modificación</div>
                <div class="option" onclick="window.location.href='consulta_cliente.php'"><i class="fas fa-search icon"></i>Consulta</div>
            </div>
        </div>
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
            <table>
    <thead>
        <tr>
            <th>ID Producto</th>
            <th>ID Proveedor</th>
            <th>Tipo de Flores</th>
            <th>Cantidad Disponible</th>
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
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No hay productos disponibles</td></tr>";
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
    </script>
</body>
</html>