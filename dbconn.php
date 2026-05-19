<?php
// dbconn.php - Conexión centralizada a la base de datos

$host = "localhost";
$user = "root";
$password = "";
$database = "newlogin";

// Crear la conexión
$conex = mysqli_connect($host, $user, $password, $database);

// Validar si la conexión fue exitosa
if (!$conex) {
    die("<div style='font-family:Arial; color:red; padding:20px;'>❌ Error crítico: No se pudo conectar a la base de datos. Detalles: " . mysqli_connect_error() . "</div>");
}
?>