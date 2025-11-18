<?php
// Archivo: procesos/validar_ar_producto.php
// Funciones para validar si un producto tiene realidad aumentada disponible

include_once "conexion.php";

/**
 * Verifica si un producto tiene realidad aumentada disponible
 * @param int $producto_id ID del producto
 * @return array Información sobre disponibilidad de AR
 */
function verificarARDisponible($producto_id) {
    global $conexion;
    
    $producto_id = intval($producto_id);
    $sql = "SELECT ProductoID, Nombre, QR_URL, Categoria FROM productos WHERE ProductoID = ?";
    
    if ($stmt = mysqli_prepare($conexion, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $producto_id);
        mysqli_stmt_execute($stmt);
        $resultado = mysqli_stmt_get_result($stmt);
        
        if ($row = mysqli_fetch_assoc($resultado)) {
            $tiene_ar = !empty($row['QR_URL']) && $row['QR_URL'] !== NULL && $row['QR_URL'] !== 'NULL';
            
            return [
                'disponible' => $tiene_ar,
                'modelo_url' => $row['QR_URL'],
                'nombre_producto' => $row['Nombre'],
                'categoria' => $row['Categoria'],
                'tiene_modelo' => $tiene_ar,
                'mensaje' => obtenerMensajeAR($tiene_ar, $row['QR_URL']),
                'producto_id' => $row['ProductoID']
            ];
        }
        
        mysqli_stmt_close($stmt);
    }
    
    return [
        'disponible' => false,
        'modelo_url' => '',
        'nombre_producto' => '',
        'categoria' => '',
        'tiene_modelo' => false,
        'mensaje' => 'Producto no encontrado',
        'producto_id' => 0
    ];
}

/**
 * Obtiene mensaje apropiado según el estado de AR del producto
 * @param bool $tiene_ar Si AR está disponible
 * @param string $modelo_url URL del modelo 3D
 * @return string Mensaje descriptivo
 */
function obtenerMensajeAR($tiene_ar, $modelo_url) {
    if ($tiene_ar && !empty($modelo_url)) {
        return "¡Experiencia de realidad aumentada disponible!";
    } else {
        return "Realidad aumentada no disponible para este producto";
    }
}

/**
 * Obtiene todos los productos que tienen AR disponible
 * @return array Lista de productos con AR
 */
function obtenerProductosConAR() {
    global $conexion;
    
    $sql = "SELECT ProductoID, Nombre, ImagenURL, Precio, Categoria, QR_URL 
            FROM productos 
            WHERE QR_URL IS NOT NULL AND QR_URL != '' AND QR_URL != 'NULL'
            ORDER BY Nombre";
    
    $resultado = mysqli_query($conexion, $sql);
    $productos = [];
    
    if ($resultado) {
        while ($row = mysqli_fetch_assoc($resultado)) {
            $productos[] = $row;
        }
    }
    
    return $productos;
}

/**
 * Valida si el archivo del modelo 3D existe físicamente
 * @param string $modelo_url Ruta del modelo
 * @return bool Si el archivo existe
 */
function validarArchivoModelo($modelo_url) {
    if (empty($modelo_url) || $modelo_url === 'NULL') {
        return false;
    }
    
    // Si es una URL externa, asumimos que está disponible
    if (strpos($modelo_url, 'http') === 0) {
        return true;
    }
    
    // Si es una ruta local, verificar que existe
    $ruta_completa = $_SERVER['DOCUMENT_ROOT'] . '/' . ltrim($modelo_url, '/');
    return file_exists($ruta_completa) && is_readable($ruta_completa);
}

/**
 * Obtiene estadísticas de productos con AR
 * @return array Estadísticas
 */
function obtenerEstadisticasAR() {
    global $conexion;
    
    $sql = "SELECT 
                COUNT(*) as total_productos,
                SUM(CASE WHEN QR_URL IS NOT NULL AND QR_URL != '' AND QR_URL != 'NULL' THEN 1 ELSE 0 END) as con_ar,
                SUM(CASE WHEN QR_URL IS NULL OR QR_URL = '' OR QR_URL = 'NULL' THEN 1 ELSE 0 END) as sin_ar
            FROM productos";
    
    $resultado = mysqli_query($conexion, $sql);
    
    if ($row = mysqli_fetch_assoc($resultado)) {
        $total = (int)$row['total_productos'];
        $con_ar = (int)$row['con_ar'];
        
        return [
            'total' => $total,
            'con_ar' => $con_ar,
            'sin_ar' => (int)$row['sin_ar'],
            'porcentaje_ar' => $total > 0 ? round(($con_ar / $total) * 100, 2) : 0
        ];
    }
    
    return [
        'total' => 0,
        'con_ar' => 0,
        'sin_ar' => 0,
        'porcentaje_ar' => 0
    ];
}

/**
 * Valida múltiples productos para AR
 * @param array $productos_ids Array de IDs de productos
 * @return array Resultados de validación para cada producto
 */
function validarMultiplesProductosAR($productos_ids) {
    $resultados = [];
    
    foreach ($productos_ids as $id) {
        $resultados[$id] = verificarARDisponible($id);
    }
    
    return $resultados;
}

/**
 * Busca productos por categoría que tengan AR
 * @param string $categoria Categoría de productos
 * @return array Lista de productos con AR en esa categoría
 */
function obtenerProductosARPorCategoria($categoria) {
    global $conexion;
    
    $sql = "SELECT ProductoID, Nombre, ImagenURL, Precio, Categoria, QR_URL 
            FROM productos 
            WHERE Categoria = ? AND QR_URL IS NOT NULL AND QR_URL != '' AND QR_URL != 'NULL'
            ORDER BY Nombre";
    
    $productos = [];
    
    if ($stmt = mysqli_prepare($conexion, $sql)) {
        mysqli_stmt_bind_param($stmt, "s", $categoria);
        mysqli_stmt_execute($stmt);
        $resultado = mysqli_stmt_get_result($stmt);
        
        while ($row = mysqli_fetch_assoc($resultado)) {
            $productos[] = $row;
        }
        
        mysqli_stmt_close($stmt);
    }
    
    return $productos;
}
?>
