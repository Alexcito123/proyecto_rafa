<?php
ob_start(); // Iniciar el búfer de salida
session_start();
include_once('conexion.php');

if (!isset($_SESSION['UsuarioID'])) {
    echo "<p class='msg-vacio'>Tu carrito está vacío. <a href='index.php'>Ver productos</a></p>";
    exit;
}

$usuarioID = $_SESSION['UsuarioID'];

// Actualizar cantidad del producto en el carrito
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['accion']) && isset($_POST['productoID'])) {
    $productoID = intval($_POST['productoID']);
    $accion = $_POST['accion'];

    // Obtener la cantidad actual
    $consultaCantidadSQL = "SELECT Cantidad FROM carritodecompras WHERE UsuarioID = $usuarioID AND ProductoID = $productoID";
    $resultadoCantidad = mysqli_query($conexion, $consultaCantidadSQL);
    $filaCantidad = mysqli_fetch_assoc($resultadoCantidad);
    $cantidadActual = intval($filaCantidad['Cantidad']);

    if ($accion == 'incrementar') {
        $nuevaCantidad = $cantidadActual + 1;
    } elseif ($accion == 'decrementar' && $cantidadActual > 1) {
        $nuevaCantidad = $cantidadActual - 1;
    } else {
        $nuevaCantidad = $cantidadActual;
    }

    $actualizarSQL = "UPDATE carritodecompras SET Cantidad = $nuevaCantidad WHERE UsuarioID = $usuarioID AND ProductoID = $productoID";
    mysqli_query($conexion, $actualizarSQL);
}

// Eliminar un producto del carrito
if (isset($_GET['eliminar']) && isset($_GET['productoID'])) {
    $productoID = intval($_GET['productoID']);
    $eliminarSQL = "DELETE FROM carritodecompras WHERE UsuarioID = $usuarioID AND ProductoID = $productoID";
    mysqli_query($conexion, $eliminarSQL);

    // Verificar si los headers ya han sido enviados antes de redirigir
    if (!headers_sent()) {
        header("Location: carrito_compras.php");
        exit;
    } else {
        echo "<script>window.location.href='carrito_compras.php';</script>";
        exit;
    }
}

// Obtener los productos del carrito
$sql = "SELECT p.ProductoID, p.Nombre, p.Precio, c.Cantidad, p.ImagenURL
        FROM carritodecompras c
        JOIN productos p ON c.ProductoID = p.ProductoID
        WHERE c.UsuarioID = $usuarioID";
$result = mysqli_query($conexion, $sql);

echo "<div class='carrito-container'>";

if (mysqli_num_rows($result) > 0) {
    echo "<ul class='lista-productos'>";

    while ($row = mysqli_fetch_assoc($result)) {
        echo "<li class='producto-item'>";
        echo "<img src='" . $row['ImagenURL'] . "' class='imagen-producto' alt='" . htmlspecialchars($row['Nombre']) . "'>";

        echo "<div class='info-producto'>";
        echo "<p class='nombre-producto'>" . htmlspecialchars($row['Nombre']) . "</p>";
        echo "<p class='precio-producto'>💲" . number_format($row['Precio'], 2) . "</p>";

        // Botones para modificar cantidad
        echo "<div class='cantidad-control'>
                <form action='' method='POST' class='form-cantidad'>
                    <input type='hidden' name='productoID' value='" . $row['ProductoID'] . "'>
                    <input type='hidden' name='accion' value='decrementar'>
                    <button type='submit' class='boton-cantidad'>&#8722;</button>
                </form>
                
                <span class='cantidad-texto'>Cantidad: " . $row['Cantidad'] . "</span>
                
                <form action='' method='POST' class='form-cantidad'>
                    <input type='hidden' name='productoID' value='" . $row['ProductoID'] . "'>
                    <input type='hidden' name='accion' value='incrementar'>
                    <button type='submit' class='boton-cantidad'>&#43;</button>
                </form>
              </div>";

        echo "</div>";

        // Botón de eliminar
        echo "<form action='carrito_compras.php' method='GET' class='form-eliminar'>
                <input type='hidden' name='productoID' value='" . $row['ProductoID'] . "'>
                <button type='submit' name='eliminar' value='1' class='boton-eliminar'>🗑️</button>
              </form>";

        echo "</li>";
    }

// Calcular el total del carrito
$totalCarritoSQL = "SELECT SUM(c.Cantidad * p.Precio) AS TotalCarrito
                    FROM carritodecompras c
                    JOIN productos p ON c.ProductoID = p.ProductoID
                    WHERE c.UsuarioID = $usuarioID";
$totalCarritoResultado = mysqli_query($conexion, $totalCarritoSQL);
$totalCarrito = mysqli_fetch_assoc($totalCarritoResultado)['TotalCarrito'];

// Verificar si el usuario ha ingresado un código de descuento
$descuento = 0;
if (isset($_POST['cupon'])) {
    $cupon = strtoupper(trim($_POST['cupon'])); // Obtener el cupón y convertir a mayúsculas

    // Comprobar el cupón
    if ($cupon == 'DESCUENTO10%') {
        $descuento = 0.10; // 10% de descuento
    } elseif ($cupon == 'DESCUENTO20%') {
        $descuento = 0.20; // 20% de descuento
    } elseif ($cupon == 'DESCUENTO30%') {
        $descuento = 0.30; // 30% de descuento
    } else {
        echo "<p class='msg-error'>Cupón no válido. Intenta nuevamente.</p>";
    }
}

// Aplicar el descuento al total
$totalConDescuento = $totalCarrito * (1 - $descuento);

echo "</ul>";
echo "<div class='caja-total'>
        <p>Total: <span class='total-precio'>$" . number_format($totalConDescuento, 2) . "</span></p>
        <form action='' method='POST'>
            <label for='cupon'>Código de descuento:</label>
            <input type='text' name='cupon' id='cupon' placeholder='Ingresa tu cupón'>
            <button type='submit' class='boton-aplicar'>Aplicar cupón</button>
        </form>
        <br>
        <form action='simu_pago_tarjeta.php' method='POST'>
            <button type='submit' class='boton-pagar'>💳 Pagar</button>
        </form>
      </div>";
} else {
    echo "<p class='msg-vacio'>Tu carrito está vacío. <a href='index.php'>Ver productos</a></p>";
}


echo "</div>";
mysqli_close($conexion);
ob_end_flush(); // Liberar el búfer de salida
?>



<style>
    /* Contenedor general */
    .carrito-container {
        background: white;
        border-radius: 10px;
        width: 90%;
        margin: 30px auto;
    }

    .lista-productos {
        list-style-type: none;
        padding: 0;
    }

    .producto-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #f9f9f9;
        padding: 15px;
        margin-bottom: 10px;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .imagen-producto {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 5px;
    }

    .info-producto {
        flex-grow: 1;
        padding: 0 10px;
    }

    .nombre-producto {
        font-size: 16px;
        font-weight: bold;
    }

    .precio-producto {
        font-size: 14px;
        color: #27ae60;
    }

    .cantidad-control {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .cantidad-texto {
        font-size: 16px;
        font-weight: bold;
    }

.boton-cantidad {
    background: #000000; /* Color de fondo negro */
    color: white;
    border: none;
    padding: 6px 12px;
    cursor: pointer;
    font-size: 16px;
    border-radius: 50px; /* Bordes redondeados para un aspecto moderno */
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Sombra suave */
    transition: all 0.3s ease-in-out;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.boton-cantidad:hover {
    background: #333333; /* Cambio a gris oscuro en hover */
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.3); /* Aumenta la sombra */
    transform: translateY(-4px); /* Eleva el botón al pasar el mouse */
}

.boton-cantidad:active {
    background: #222222; /* Gris aún más oscuro al hacer clic */
    transform: translateY(2px); /* Efecto de "presionar" el botón */
}


    .boton-eliminar {
        background: none;
        border: none;
        font-size: 18px;
        cursor: pointer;
        color: #ff4d4d;
        transition: 0.3s;
    }

    .caja-total {
        text-align: right;
        margin-top: 20px;
        font-size: 18px;
        font-weight: bold;
    }

    .total-precio {
        color: #27ae60;
    }

    .boton-pagar {
        background: #28a745;
        color: white;
        padding: 10px;
        border-radius: 5px;
        cursor: pointer;
    }
    
    
    /* Estilo para el campo de cupón */
input#cupon {
    padding: 10px;
    width: 250px;
    border: 2px solid #ddd;
    border-radius: 5px;
    font-size: 16px;
    margin-right: 10px;
    transition: border-color 0.3s;
}

input#cupon:focus {
    border-color: #6c5ce7;
    outline: none;
}

/* Estilo para el botón de aplicar cupón */
.boton-aplicar {
    padding: 10px 20px;
    background-color: #6c5ce7;
    color: white;
    font-size: 16px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s, transform 0.3s;
}

.boton-aplicar:hover {
    background-color: #5a4bde;
    transform: scale(1.05);
}

.boton-aplicar:active {
    background-color: #4a3eb1;
}

/* Estilo para el botón de pagar */
.boton-pagar {
    padding: 12px 30px;
    background-color: #27ae60;
    color: white;
    font-size: 16px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s, transform 0.3s;
}

.boton-pagar:hover {
    background-color: #2c9742;
    transform: scale(1.05);
}

.boton-pagar:active {
    background-color: #238a36;
}

/* Caja de total */
.caja-total {
    margin-top: 20px;

}

.caja-total p {
    font-size: 18px;
    font-weight: bold;
    margin-bottom: 20px;
}

.caja-total .total-precio {
    color: #e74c3c;
    font-size: 24px;
    font-weight: bold;
}

/* Mensaje de error en cupón */
.msg-error {
    color: #e74c3c;
    font-weight: bold;
    margin-top: 10px;
}

    
</style>
