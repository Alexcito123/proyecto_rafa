<?php
include_once('conexion.php');
session_start();

// Verificar si la sesión está activa y si el usuario es administrador
if (!isset($_SESSION['UsuarioID']) || $_SESSION['Correo'] !== 'max1@outlook.com') {
    header("Location: index.php");
    exit;
}

// Verificar si el formulario fue enviado para actualizar el estado
if (isset($_POST['PedidoID']) && isset($_POST['nuevo_estado'])) {
    $pedidoID = mysqli_real_escape_string($conexion, $_POST['PedidoID']);
    $nuevoEstado = mysqli_real_escape_string($conexion, $_POST['nuevo_estado']);

    $sql = "UPDATE pedidos SET Estado = '$nuevoEstado' WHERE PedidoID = '$pedidoID'";
    if (mysqli_query($conexion, $sql)) {
        echo "<div class='alert alert-success'>Estado del pedido actualizado correctamente.</div>";
    } else {
        echo "<div class='alert alert-danger'>Error al actualizar el estado del pedido: " . mysqli_error($conexion) . "</div>";
    }
}

// Consulta para obtener pedidos con información del usuario y productos
$sql = "SELECT 
    p.PedidoID,
    p.FechaPedido,
    p.Estado AS EstadoPedido,
    p.Total AS TotalPedido,
    p.DireccionEnvio,
    u.Nombre AS NombreUsuario,
    u.Correo AS CorreoUsuario,
    GROUP_CONCAT(CONCAT(pr.Nombre, ' (', dp.Cantidad, 'x $', dp.PrecioUnitario, ')') ORDER BY dp.ProductoID SEPARATOR '<br>') AS Productos
FROM pedidos p
JOIN usuarios u ON p.UsuarioID = u.UsuarioID
JOIN detallesdepedido dp ON p.PedidoID = dp.PedidoID
JOIN productos pr ON dp.ProductoID = pr.ProductoID
GROUP BY p.PedidoID
ORDER BY p.FechaPedido DESC";

$resultado = mysqli_query($conexion, $sql);

if (mysqli_num_rows($resultado) > 0) {
    echo "<div class='container mt-4'>";
    while ($fila = mysqli_fetch_assoc($resultado)) {
        // Definir color del estado
        $estadoColor = match ($fila['EstadoPedido']) {
            'Pendiente' => 'warning',
            'Enviado' => 'primary',
            'Entregado' => 'success',
            'Cancelado' => 'danger',
            default => 'secondary',
        };

        echo "<div class='card mb-3 shadow-sm'>
                <div class='card-body'>
                    <h5 class='card-title'>Pedido ID: " . $fila['PedidoID'] . "</h5>
                    <p class='card-text'><strong>Fecha:</strong> " . $fila['FechaPedido'] . "</p>
                    <p class='card-text'><strong>Cliente:</strong> " . $fila['NombreUsuario'] . "</p>
                    <p class='card-text'><strong>Correo:</strong> " . $fila['CorreoUsuario'] . "</p>
                    <p class='card-text'><strong>Dirección:</strong> " . $fila['DireccionEnvio'] . "</p>
                    <p class='card-text'><strong>Total:</strong> $" . $fila['TotalPedido'] . "</p>
                    <p class='card-text'><strong>Estado:</strong> <span class='badge bg-$estadoColor'>" . $fila['EstadoPedido'] . "</span></p>
                    <p class='card-text'><strong>Productos:</strong> <br>" . $fila['Productos'] . "</p>
                    <form action='' method='POST' class='mt-2'>
                        <input type='hidden' name='PedidoID' value='" . $fila['PedidoID'] . "'>
                        <div class='input-group'>
                            <select name='nuevo_estado' class='form-select'>
                                <option value='Pendiente' " . ($fila['EstadoPedido'] == 'Pendiente' ? 'selected' : '') . ">Pendiente</option>
                                <option value='Enviado' " . ($fila['EstadoPedido'] == 'Enviado' ? 'selected' : '') . ">Enviado</option>
                                <option value='Entregado' " . ($fila['EstadoPedido'] == 'Entregado' ? 'selected' : '') . ">Entregado</option>
                                <option value='Cancelado' " . ($fila['EstadoPedido'] == 'Cancelado' ? 'selected' : '') . ">Cancelado</option>
                            </select>
                            <button type='submit' class='btn btn-primary'>Actualizar</button>
                        </div>
                    </form>
                </div>
            </div>";
    }
    echo "</div>";
} else {
    echo "<div class='container mt-4 alert alert-warning'>No se encontraron pedidos.</div>";
}

mysqli_close($conexion);
?>
