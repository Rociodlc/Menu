<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

// Configuración de la base de datos
$servername = "localhost";
$username = "admin";
$password = "1234";
$dbname = "floreria_erp";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Obtener el ID del producto a editar
$idproducto = $_GET['id'];

// Consulta para obtener los datos del producto
$sql = "SELECT * FROM producto WHERE idproducto = $idproducto";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
} else {
    echo "Producto no encontrado.";
    exit();
}

// Procesar el formulario de edición
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $referencia = $_POST['referencia'];
    $nombre = $_POST['nombre'];
    $stock = $_POST['stock'];
    $precio = $_POST['precio'];
    $activo = isset($_POST['activo']) ? 1 : 0;

    $sql = "UPDATE producto SET referencia='$referencia', nombre='$nombre', stock=$stock, precio=$precio, activo=$activo WHERE idproducto=$idproducto";

    if ($conn->query($sql) === TRUE) {
        header("Location: inventario.php");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Producto - Florería ERP</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Estilos similares a alta_producto.php */
    </style>
</head>
<body>
    <div class="header">
        Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario']); ?> 👋
    </div>

    <div class="container">
        <h1>Editar Producto</h1>
        <form method="POST" action="">
            <div class="form-group">
                <label for="referencia">Referencia:</label>
                <input type="text" id="referencia" name="referencia" value="<?php echo $row['referencia']; ?>" required>
            </div>
            <div class="form-group">
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre" value="<?php echo $row['nombre']; ?>" required>
            </div>
            <div class="form-group">
                <label for="stock">Stock:</label>
                <input type="number" id="stock" name="stock" value="<?php echo $row['stock']; ?>" required>
            </div>
            <div class="form-group">
                <label for="precio">Precio:</label>
                <input type="number" id="precio" name="precio" step="0.01" value="<?php echo $row['precio']; ?>" required>
            </div>
            <div class="form-group">
                <label for="activo">Activo:</label>
                <input type="checkbox" id="activo" name="activo" <?php echo $row['activo'] ? 'checked' : ''; ?>>
            </div>
            <div class="button-group">
                <button type="submit" class="form-button"><i class="fas fa-save"></i> Guardar</button>
                <button type="button" class="form-button cancel-button" onclick="window.location.href='inventario.php'"><i class="fas fa-times"></i> Cancelar</button>
            </div>
        </form>
    </div>
</body>
</html>