<?php
include_once('conexion.php');
session_start();

if (!isset($_SESSION['UsuarioID'])) {
    echo json_encode(['success' => false, 'message' => 'Debes iniciar sesión para agregar productos al carrito.']);
    exit;
}

$usuarioID = $_SESSION['UsuarioID'];
$productoID = intval($_POST['ProductoID']);
$cantidad = intval($_POST['Cantidad']);

if ($cantidad < 1) {
    echo json_encode(['success' => false, 'message' => 'Cantidad inválida.']);
    exit;
}

// Verificar si el producto ya está en el carrito
$consulta = "SELECT Cantidad FROM carritodecompras WHERE UsuarioID = $usuarioID AND ProductoID = $productoID";
$resultado = mysqli_query($conexion, $consulta);
if (mysqli_num_rows($resultado) > 0) {
    // Si ya existe, sumar la cantidad
    $fila = mysqli_fetch_assoc($resultado);
    $nuevaCantidad = $fila['Cantidad'] + $cantidad;
    $actualizarSQL = "UPDATE carritodecompras SET Cantidad = $nuevaCantidad WHERE UsuarioID = $usuarioID AND ProductoID = $productoID";
    mysqli_query($conexion, $actualizarSQL);
} else {
    // Si no existe, insertar el producto
    $insertarSQL = "INSERT INTO carritodecompras (UsuarioID, ProductoID, Cantidad) VALUES ($usuarioID, $productoID, $cantidad)";
    mysqli_query($conexion, $insertarSQL);
}

// Obtener el total de productos en el carrito
$totalSQL = "SELECT SUM(Cantidad) AS TotalProductos FROM carritodecompras WHERE UsuarioID = $usuarioID";
$totalResultado = mysqli_query($conexion, $totalSQL);
$totalProductos = mysqli_fetch_assoc($totalResultado)['TotalProductos'];

echo json_encode([
    'success' => true,
    'message' => 'Producto agregado correctamente.',
    'totalProductos' => $totalProductos
]);

mysqli_close($conexion);
?>
