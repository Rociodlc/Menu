<?php
session_start();

$host = "localhost";
$usuario = "root";
$contrasena = "";
$base_de_datos = "floreria_ERP";

// Crear la conexión
$conexion = mysqli_connect($host, $usuario, $contrasena, $base_de_datos);

// Verificar si la conexión fue exitosa
if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>

// Verificar si el bloqueo está activo
if (isset($_SESSION['bloqueo_time'])) {
    $tiempo_restante = $_SESSION['bloqueo_time'] - time();
    if ($tiempo_restante > 0) {
        echo "<h2>Acceso bloqueado</h2>";
        echo "<p>Has excedido el número de intentos permitidos.</p>";
        echo "<p>Por favor, espera <span id='countdown'>$tiempo_restante</span> segundos antes de intentar nuevamente.</p>";
        echo "<script>
                // Función para actualizar el contador
                function actualizarContador() {
                    var tiempoRestante = $tiempo_restante;
                    var countdownElement = document.getElementById('countdown');

                    var intervalo = setInterval(function() {
                        tiempoRestante--;
                        countdownElement.textContent = tiempoRestante;

                        if (tiempoRestante <= 0) {
                            clearInterval(intervalo);
                            window.location.href = 'login.php'; // Redirigir al login
                        }
                    }, 1000);
                }

                // Iniciar el contador
                actualizarContador();
              </script>";
    } else {
        // Si el bloqueo ha expirado, redirigir al login
        unset($_SESSION['bloqueo_time']);
        $_SESSION['intentos'] = 0;
        header("Location: login.php");
        exit();
    }
} else {
    // Si no hay bloqueo activo, redirigir al login
    header("Location: login.php");
    exit();
}
?>