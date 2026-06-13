<?php
session_start();

// Lista de usuarios y contraseñas
$usuarios = [
    "admin" => "1234",
    "usuario1" => "abc123"
];

// Inicializar el contador de intentos si no existe
if (!isset($_SESSION['intentos'])) {
    $_SESSION['intentos'] = 0;
}

// Manejo del bloqueo por intentos fallidos
if (isset($_SESSION['bloqueo_time'])) {
    $tiempo_restante = $_SESSION['bloqueo_time'] - time();
    if ($tiempo_restante <= 0) {
        unset($_SESSION['bloqueo_time']); // Eliminar bloqueo al expirar
        $_SESSION['intentos'] = 0; // Reiniciar intentos
    } else {
        header("Location: error.php"); // Si aún está bloqueado, mostrar error
        exit();
    }
}

$usuario = $_POST['usuario'] ?? '';
$clave = $_POST['clave'] ?? '';

if (isset($usuarios[$usuario]) && $usuarios[$usuario] === $clave) {
    // Credenciales correctas
    $_SESSION['usuario'] = $usuario;
    $_SESSION['intentos'] = 0; // Reiniciar intentos en caso de éxito
    header("Location: principal.php");
    exit();
} else {
    // Credenciales incorrectas
    $_SESSION['intentos']++;

    if ($_SESSION['intentos'] >= 3) {
        $_SESSION['bloqueo_time'] = time() + 30; // Bloqueo por 30 segundos
        header("Location: error.php");
        exit();
    } else {
        $_SESSION['error'] = "Datos incorrectos. Intento " . $_SESSION['intentos'] . " de 3.";
        header("Location: login.php");
        exit();
    }
}
?>