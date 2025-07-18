<?php
$servername = "localhost";
$username = "root";  // El nombre de usuario de MySQL
$password = "";      // La contraseña de MySQL
$dbname = "torneos_padel"; // El nombre de la base de datos

// Crear la conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar si la conexión es exitosa
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>
