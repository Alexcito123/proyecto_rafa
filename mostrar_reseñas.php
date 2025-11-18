<?php
// Conectar a la base de datos
$host = "localhost";
$dbnombre = "u874534514_Tienda";
$usuario = "u874534514_Salomon";
$contrasena = "Mastersensei123@";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar la conexión
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Obtener las reseñas desde la base de datos
$sql = "SELECT nombre, email, resena FROM reseñas";
$result = $conn->query($sql);

// Mostrar las reseñas en formato JSON
$reseñas = [];
while($row = $result->fetch_assoc()) {
    $reseñas[] = $row;
}

// Devolver las reseñas en formato JSON
echo json_encode($reseñas);

$conn->close();
?>
