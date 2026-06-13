<?php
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

// Obtener el código enviado por AJAX
$codigo = $_GET['codigo'] ?? '';

// Consulta para verificar si el código existe
$sql = "SELECT ID_Producto FROM producto WHERE ID_Producto = '$codigo'";
$result = $conn->query($sql);

// Devolver una respuesta en formato JSON
if ($result->num_rows > 0) {
    echo json_encode(['existe' => true]);
} else {
    echo json_encode(['existe' => false]);
}

// Cerrar conexión
$conn->close();
?>