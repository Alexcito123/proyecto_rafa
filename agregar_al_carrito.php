<?php
session_start();
include_once('conexion.php');

header('Content-Type: application/json');

if (!isset($_SESSION['UsuarioID'])) {
    echo json_encode(['success' => false, 'message' => 'Debes iniciar sesión para agregar productos.']);
    exit;
}

$usuarioID = $_SESSION['UsuarioID'];
$productoID = isset($_POST['ProductoID']) ? intval($_POST['ProductoID']) : 0;
$cantidad = isset($_POST['Cantidad']) ? intval($_POST['Cantidad']) : 1;

if ($productoID <= 0) {
    echo json_encode(['success' => false, 'message' => 'Producto agregado al carrito.']);
    exit;
}

// Verificar si el producto ya está en el carrito
$sqlCheck = "SELECT Cantidad FROM carritodecompras WHERE UsuarioID = ? AND ProductoID = ?";
$stmtCheck = mysqli_prepare($conexion, $sqlCheck);
mysqli_stmt_bind_param($stmtCheck, "ii", $usuarioID, $productoID);
mysqli_stmt_execute($stmtCheck);
$resultCheck = mysqli_stmt_get_result($stmtCheck);

if ($row = mysqli_fetch_assoc($resultCheck)) {
    // Si el producto ya está en el carrito, actualizar la cantidad
    $nuevaCantidad = $row['Cantidad'] + $cantidad;
    $sqlUpdate = "UPDATE carritodecompras SET Cantidad = ? WHERE UsuarioID = ? AND ProductoID = ?";
    $stmtUpdate = mysqli_prepare($conexion, $sqlUpdate);
    mysqli_stmt_bind_param($stmtUpdate, "iii", $nuevaCantidad, $usuarioID, $productoID);
    mysqli_stmt_execute($stmtUpdate);
    $message = "Cantidad actualizada en el carrito.";
} else {
    // Si el producto no está en el carrito, insertarlo
    $sqlInsert = "INSERT INTO carritodecompras (UsuarioID, ProductoID, Cantidad) VALUES (?, ?, ?)";
    $stmtInsert = mysqli_prepare($conexion, $sqlInsert);
    mysqli_stmt_bind_param($stmtInsert, "iii", $usuarioID, $productoID, $cantidad);
    mysqli_stmt_execute($stmtInsert);
    $message = "Producto agregado al carrito.";
}

// Obtener el total de productos en el carrito
$sqlTotal = "SELECT SUM(Cantidad) AS TotalProductos FROM carritodecompras WHERE UsuarioID = ?";
$stmtTotal = mysqli_prepare($conexion, $sqlTotal);
mysqli_stmt_bind_param($stmtTotal, "i", $usuarioID);
mysqli_stmt_execute($stmtTotal);
$resultTotal = mysqli_stmt_get_result($stmtTotal);
$totalProductos = mysqli_fetch_assoc($resultTotal)['TotalProductos'];

echo json_encode([
    'success' => true,
    'message' => $message,
    'totalProductos' => $totalProductos
]);

mysqli_close($conexion);
?>
