<?php
include 'conexion.php';

// Consulta para obtener todas las reseñas
$sql = "SELECT nombre, email, reseña FROM reseñas ORDER BY id DESC"; // Si tienes un campo "id" como clave primaria

// Ejecutar la consulta
$resultado = $conexion->query($sql);

// Verificar si hay resultados
if ($resultado->num_rows > 0) {
    $reseñas = array();

    // Recorrer los resultados y agregar las reseñas al arreglo
    while ($row = $resultado->fetch_assoc()) {
        $reseñas[] = $row;
    }

    // Convertir el arreglo a formato JSON y devolverlo
    echo json_encode($reseñas);
} else {
    echo json_encode(array()); // Si no hay reseñas, devolver un arreglo vacío
}

// Cerrar la conexión
$conexion->close();
?>
