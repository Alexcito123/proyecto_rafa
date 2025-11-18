<?php
include_once("conexion.php");

$sql_relacionados = "SELECT * FROM productos 
                    WHERE Categoria = '$Categoria' 
                    AND ProductoID != '$id'
                    LIMIT 4";
                    
$productos_relacionados_resultado = mysqli_query($conexion, $sql_relacionados);

if (mysqli_num_rows($productos_relacionados_resultado) > 0) {
    echo "<div class='productos-relacionados-container'>";
    while ($producto_relacionado = mysqli_fetch_assoc($productos_relacionados_resultado)) {
        $nombre_relacionado = $producto_relacionado["Nombre"];
        $imagen_relacionada = $producto_relacionado["ImagenURL"];
        $precio_relacionado = $producto_relacionado["Precio"];
        $id_relacionado = $producto_relacionado["ProductoID"];
        echo "
                <div class='producto-relacionado'>
                    <a href='ver_detalles.php?id=$id_relacionado'>
                        <div class='imagen-container'>
                            <img src='$imagen_relacionada' alt='$nombre_relacionado'>
                        </div>
                        <p class='nombre'>$nombre_relacionado</p>
                        <span class='precio'>$$precio_relacionado</span>
                    </a>
                </div>
                ";
    }
    echo "</div>";
}

mysqli_close($conexion);
?>

<style>
/* Contenedor de productos con Grid */
.productos-relacionados-container {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); /* Ajusta el número de columnas */
    gap: 15px; /* Espaciado entre los productos */
    padding: 20px;
    justify-content: center;
}

/* Estilo para las tarjetas de productos */
.producto-relacionado {
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.producto-relacionado:hover {
    transform: translateY(-5px);
    box-shadow: 0px 6px 12px rgba(0, 0, 0, 0.15);
}

/* Contenedor de la imagen */
.imagen-container {
    width: 100%;
    height: 180px; /* Mantén una altura fija para las imágenes */
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Imagen de producto ajustada sin distorsión */
.producto-relacionado img {
    max-width: 100%; /* Limita el tamaño de la imagen */
    max-height: 100%; /* Limita la altura para no exceder el contenedor */
    object-fit: contain; /* Mantiene la proporción de la imagen sin recortar ni distorsionar */
}

/* Estilo para el nombre del producto */
.producto-relacionado .nombre {
    font-size: 16px;
    font-weight: bold;
    color: #333;
    text-align: center;
    padding: 10px;
}

/* Estilo para el precio del producto */
.producto-relacionado .precio {
    display: block;
    font-size: 14px;
    color: #ff5722;
    font-weight: bold;
    text-align: center;
    padding-bottom: 10px;
}

/* Estilos responsive para diferentes tamaños de pantalla */

/* Para pantallas pequeñas (móviles) */
@media (max-width: 480px) {
    .productos-relacionados-container {
        grid-template-columns: repeat(2, 1fr); /* 2 productos por fila */
    }
}

/* Para pantallas medianas (tablets) */
@media (min-width: 481px) and (max-width: 767px) {
    .productos-relacionados-container {
        grid-template-columns: repeat(2, 1fr); /* 2 productos por fila */
    }
}

/* Para pantallas grandes (escritorios) */
@media (min-width: 768px) {
    .productos-relacionados-container {
        grid-template-columns: repeat(4, 1fr); /* 4 productos por fila */
    }
}

</style>
