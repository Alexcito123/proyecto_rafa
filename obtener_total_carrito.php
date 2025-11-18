<?php
include_once('conexion.php');
session_start();

if (!isset($_SESSION['UsuarioID'])) {
    echo json_encode(['success' => false, 'totalProductos' => 0]);
    exit;
}

$usuarioID = $_SESSION['UsuarioID'];
$totalSQL = "SELECT SUM(Cantidad) AS TotalProductos FROM carritodecompras WHERE UsuarioID = $usuarioID";
$totalResultado = mysqli_query($conexion, $totalSQL);
$totalProductos = mysqli_fetch_assoc($totalResultado)['TotalProductos'];

echo json_encode([
    'success' => true,
    'totalProductos' => $totalProductos
]);

mysqli_close($conexion);
?>
