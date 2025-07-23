<?php
include_once 'conexion.php'; // Incluir la conexión a la base de datos
include 'contacto.php';
// Verificar si el formulario fue enviado
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $mensaje = trim($_POST['mensaje']);

    // Validar que los campos no estén vacíos
    if (!empty($nombre) && !empty($email) && !empty($mensaje)) {
        // Preparar la consulta SQL con sentencias preparadas para evitar inyección SQL
        $stmt = $conn->prepare("INSERT INTO consultas (nombre, email, mensaje) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nombre, $email, $mensaje);

        if ($stmt->execute()) {
            echo "Consulta enviada con éxito.";
        } else {
            echo "Error al enviar la consulta: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Todos los campos son obligatorios.";
    }
}

// Cerrar la conexión
$conn->close();
?>