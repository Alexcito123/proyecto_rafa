<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .products {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }
        .product {
            position: relative;
            width: 220px;
            padding: 15px;
            background:rgb(255, 255, 255);
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            overflow: hidden;
            text-align: center;
            color: white;
        }
        .product:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.4);
        }
        .product img {
            width: 100%;
            border-radius: 5px;
        }
        .product p, .product .price {
            text-align: center;
            margin: 10px 0;
        }
        .product .info {
            position: absolute;
            bottom: -100%;
            left: 0;
            width: 100%;
            background: rgba(0, 0, 0, 0.8);
            color: white;
            padding: 10px;
            text-align: center;
            transition: bottom 0.3s ease;
        }
        .product:hover .info {
            bottom: 0;
        }
        .product a {
            text-decoration: none;
            color: white;
            display: block;
        }
        .add-to-cart {
            position: absolute;
            top: 10px;
            right: 10px;
            background: #5955DD;
            border: none;
            color: white;
            cursor: pointer;
            transition: transform 0.3s, background 0.3s;
            padding: 8px;
            border-radius: 50%;
        }
        .add-to-cart:hover {
            background: #4a47c9;
            transform: scale(1.2);
        }

        /* Indicador de AR en esquina superior izquierda */
        .ar-indicator {
            position: absolute;
            top: 10px;
            left: 10px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            padding: 6px 10px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: bold;
            z-index: 10;
            box-shadow: 0 2px 6px rgba(0,0,0,0.3);
            display: flex;
            align-items: center;
            gap: 4px;
            animation: arGlow 2s ease-in-out infinite alternate;
        }
        
        .ar-indicator i {
            font-size: 14px;
        }
        
        @keyframes arGlow {
            0% { box-shadow: 0 2px 6px rgba(102, 126, 234, 0.3); }
            100% { box-shadow: 0 2px 12px rgba(102, 126, 234, 0.6); }
        }
        
        .ar-indicator:hover {
            transform: scale(1.1);
            cursor: pointer;
        }

/* 🟢 MODAL PERSONALIZADO 🟢 */
.fondoOscuroXD {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    justify-content: center;
    align-items: center;
}
.cuadroMagicoWOW {
    background: white;
    padding: 20px;
    border-radius: 12px;
    text-align: center;
    width: 300px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
    animation: aparecerSuave 0.3s ease-out;
}
.cuadroMagicoWOW i {
    color: green;
    font-size: 40px;
    margin-bottom: 10px;
}
.cuadroMagicoWOW p {
    font-size: 16px;
    color: #333;
}
.botonCierreX {
    background: #5955DD;
    color: white;
    border: none;
    padding: 8px 15px;
    cursor: pointer;
    border-radius: 5px;
    margin-top: 10px;
}
.botonCierreX:hover {
    background: #4a47c9;
}
@keyframes aparecerSuave {
    from { opacity: 0; transform: scale(0.9); }
    to { opacity: 1; transform: scale(1); }
}

    </style>
</head>
<body>

<!-- 🟢 MODAL ACTUALIZADO 🟢 -->
<div id="fondoOscuroXD" class="fondoOscuroXD">
    <div class="cuadroMagicoWOW">
        <i class="fas fa-check-circle"></i>
        <p id="textoModal">¡Producto agregado al carrito!</p>
        <button class="botonCierreX" onclick="cerrarModalXD()">Aceptar</button>
    </div>
</div>


    <?php
    include "conexion.php";
    include_once "validar_ar_producto.php"; // Incluir funciones de validación AR

    $search = isset($_GET['search']) ? $_GET['search'] : '';

    if ($search) {
        $sql = "SELECT * FROM productos WHERE Nombre LIKE ? OR Categoria LIKE ? ";
        $stmt = mysqli_prepare($conexion, $sql);
        $searchTerm = "%" . $search . "%";
        mysqli_stmt_bind_param($stmt, "ss", $searchTerm, $searchTerm);
        mysqli_stmt_execute($stmt);
        $resultado = mysqli_stmt_get_result($stmt);
    } else {
        $sql = "SELECT * FROM productos";
        $resultado = mysqli_query($conexion, $sql);
    }

    if (mysqli_num_rows($resultado) > 0) {
        echo "<section class='products'>";
        while ($fila = mysqli_fetch_assoc($resultado)) {
            // Validar si el producto tiene AR disponible
            $validacion_ar = verificarARDisponible($fila["ProductoID"]);
            
            echo "<div class='product'>";
            
            // Agregar indicador AR si está disponible
            if ($validacion_ar['disponible']) {
                echo "<div class='ar-indicator' onclick='abrirAR(\"" . htmlspecialchars($validacion_ar['modelo_url']) . "\")'>";
                echo "<i class='fas fa-vr-cardboard'></i>";
                echo "<span>AR</span>";
                echo "</div>";
            }
            
            echo "<a href='ver_detalles.php?id=" . $fila["ProductoID"] . "'>";
            echo "<img src='" . $fila["ImagenURL"] . "' alt='" . $fila["Nombre"] . "'>";
            echo "<p>" . $fila["Nombre"] . "</p>";
            echo "<span class='price'>$" . $fila["Precio"] . "</span>";
            echo "<div class='info'>" . $fila["Nombre"] . "</div>";
            echo "</a>";
            echo "<button class='add-to-cart' onclick='agregarAlCarrito(" . $fila["ProductoID"] . ")'><i class='fas fa-cart-plus'></i></button>";
            echo "</div>";
        }
        echo "</section>";
    } else {
        echo "No se encontraron productos.";
    }

    mysqli_close($conexion);
    ?>

    <script>
// Función para abrir AR
function abrirAR(modeloUrl) {
    if (modeloUrl && modeloUrl.length > 5) {
        const urlAR = `ar_modelo_plano.html?modelo=${encodeURIComponent(modeloUrl)}`;
        window.open(urlAR, '_blank');
    } else {
        mostrarModalXD("⚠️ Modelo AR no disponible");
    }
}

function agregarAlCarrito(productoID) {
    let datos = new FormData();
    datos.append('ProductoID', productoID);
    datos.append('Cantidad', 1); // Puedes cambiar la cantidad si lo deseas

    fetch('agregar_al_carrito.php', {
        method: 'POST',
        body: datos
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            actualizarContadorCarrito(data.totalProductos);
            mostrarModalXD("✅ " + data.message);
        } else {
            mostrarModalXD("⚠️ " + (data.message || "Ocurrió un error inesperado."));
        }
    })
    .catch(error => {
        mostrarModalXD("❌ Error de conexión con el servidor.");
    });
}

function actualizarContadorCarrito(total) {
    document.querySelectorAll("#contador-carrito").forEach(element => {
        element.textContent = total;
    });
}

document.addEventListener("DOMContentLoaded", function() {
    fetch('obtener_total_carrito.php')
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            actualizarContadorCarrito(data.totalProductos);
        }
    });

    document.querySelectorAll(".add-to-cart").forEach(button => {
        button.addEventListener("click", function() {
            let productoID = this.getAttribute("data-id");
            agregarAlCarrito(productoID);
        });
    });
});

function mostrarModalXD(mensaje) {
    let modal = document.getElementById('fondoOscuroXD');
    let texto = document.getElementById('textoModal');
    texto.innerHTML = mensaje;
    modal.style.display = 'flex';

    setTimeout(() => {
        modal.style.display = 'none';
    }, 1000);
}

    </script>

</body>
</html>  