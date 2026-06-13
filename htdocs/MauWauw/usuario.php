<?php
header('Content-Type: text/html; charset=UTF-8');

function asegurarUTF8($string) {
    if (mb_detect_encoding($string, 'UTF-8', true) == false) {
        return mb_convert_encoding($string, 'UTF-8', 'ISO-8859-1');
    }
    return $string;
}

// Configuración de conexión
$host = "192.168.1.94";
$usuario = "Chio";
$password = "12345678";
$database = "ActividadUsuario";

// Intenta conexión con manejo de errores
$conexion = new mysqli($host, $usuario, $password, $database);
$conexion->set_charset("utf8");

if ($conexion->connect_error) {
    die("<p style='color:red;'>Error de conexión: " . $conexion->connect_error . "<br><br>Revisa:<br>
    1. Que MySQL esté corriendo en {$host}<br>
    2. Que el usuario '{$usuario}' tenga permisos<br>
    3. Que el puerto 3306 esté abierto<br>
    4. Que la base de datos '{$database}' exista</p>");
}

// Consulta SQL
$sql = "SELECT ID, Nombre, Apellidopaterno, Carrera, Telefono, Correo FROM Usuario";
$resultado = $conexion->query($sql);

if (!$resultado) {
    die("<p style='color:red;'>Error en la consulta: " . $conexion->error . "</p>");
}

// Mostrar resultados
echo '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Usuarios</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <div class="driver-info">Conectado a MySQL Server</div>
    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Apellido Paterno</th>
            <th>Carrera</th>
            <th>Teléfono</th>
            <th>Correo</th>
        </tr>';

while ($row = $resultado->fetch_assoc()) {
    echo '<tr>';
    echo "<td>" . htmlspecialchars($row['ID']) . "</td>";
    echo "<td>" . htmlspecialchars(asegurarUTF8($row['Nombre']), ENT_QUOTES, "UTF-8") . "</td>";
    echo "<td>" . htmlspecialchars(asegurarUTF8($row['Apellidopaterno']), ENT_QUOTES, 'UTF-8') . "</td>";
    echo "<td>" . htmlspecialchars(asegurarUTF8($row['Carrera']), ENT_QUOTES, 'UTF-8') . "</td>";
    echo "<td>" . htmlspecialchars($row['Telefono']) . "</td>";
    echo "<td>" . htmlspecialchars(asegurarUTF8($row['Correo']), ENT_QUOTES, "UTF-8") . "</td>";
    echo "</tr>";
}

echo '</table>
</body>
</html>';

$conexion->close();
?>
