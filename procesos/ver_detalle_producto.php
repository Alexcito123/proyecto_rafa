<?php
include "conexion.php";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Mejor seguridad: convertir a entero

    $sql = "SELECT * FROM productos WHERE ProductoID = '$id'";
    $resultado = mysqli_query($conexion, $sql);

    if (mysqli_num_rows($resultado) > 0) {
        $producto = mysqli_fetch_assoc($resultado);

        $ProductoID = $producto["ProductoID"];
        $Nombre = $producto["Nombre"];
        $ImagenURL = $producto["ImagenURL"];
        // Usar QR_URL como campo principal para AR
        $QR_URL = isset($producto["QR_URL"]) ? $producto["QR_URL"] : '';
        $Descripcion = $producto["Descripcion"];
        $Precio = $producto["Precio"];
        $Stock = $producto["Stock"];
        $Categoria = $producto["Categoria"];

    } else {
        echo "Producto no encontrado.";
        exit;
    }
} else {
    header("Location: index.php");
    exit;
}
?>
