<?php
// Incluir el archivo de conexión
include 'conexion.php';

// Verificar que los datos fueron enviados por el método POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obtener los datos del formulario
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $reseña = trim($_POST['reseña']);

    // Verificar que los datos no están vacíos
    if (empty($nombre) || empty($email) || empty($reseña)) {
        echo "Todos los campos son obligatorios.";
        exit;
    }

    // Validar el formato del email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "El correo electrónico no es válido.";
        exit;
    }

    // Preparar la consulta SQL para insertar la reseña
    $sql = "INSERT INTO reseñas (nombre, email, reseña) VALUES (?, ?, ?)";

    // Preparar la declaración
    if ($stmt = $conexion->prepare($sql)) {
        // Enlazar los parámetros
        $stmt->bind_param("sss", $nombre, $email, $reseña);

        // Ejecutar la consulta
        if ($stmt->execute()) {
            echo "Reseña guardada correctamente";
        } else {
            echo "Error al guardar la reseña: " . $conexion->error;
        }

        // Cerrar la declaración
        $stmt->close();
    } else {
        echo "Error en la preparación de la consulta: " . $conexion->error;
    }

    // Cerrar la conexión
    $conexion->close();
}
?>

