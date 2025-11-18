<?php
// Archivo: procesos/mostrar_productos_con_ar.php
// Funciones para mostrar productos con indicadores de AR

include_once "validar_ar_producto.php";

/**
 * Genera HTML para mostrar productos con indicadores de AR
 * @param array $productos Array de productos
 * @return string HTML generado
 */
function mostrarProductosConIndicadorAR($productos) {
    $html = '';
    
    foreach ($productos as $producto) {
        $validacion_ar = verificarARDisponible($producto['ProductoID']);
        
        $html .= '<div class="producto-card">';
        $html .= '<div class="producto-imagen">';
        $html .= '<img src="' . htmlspecialchars($producto['ImagenURL']) . '" alt="' . htmlspecialchars($producto['Nombre']) . '">';
        
        // Indicador de AR
        if ($validacion_ar['disponible']) {
            $html .= '<div class="ar-badge-overlay">';
            $html .= '<i class="fas fa-vr-cardboard"></i>';
            $html .= '</div>';
        }
        
        $html .= '</div>';
        $html .= '<div class="producto-info">';
        $html .= '<h3>' . htmlspecialchars($producto['Nombre']) . '</h3>';
        $html .= '<p class="precio">$' . number_format($producto['Precio'], 2) . '</p>';
        $html .= '<p class="categoria">' . htmlspecialchars($producto['Categoria']) . '</p>';
        
        // Estado de AR
        if ($validacion_ar['disponible']) {
            $html .= '<div class="ar-status disponible">';
            $html .= '<i class="fas fa-check-circle"></i> AR Disponible';
            $html .= '</div>';
        } else {
            $html .= '<div class="ar-status no-disponible">';
            $html .= '<i class="fas fa-times-circle"></i> Sin AR';
            $html .= '</div>';
        }
        
        $html .= '<div class="producto-acciones">';
        $html .= '<a href="ver_detalles.php?id=' . $producto['ProductoID'] . '" class="btn btn-primary">Ver detalles</a>';
        
        if ($validacion_ar['disponible']) {
            $html .= '<a href="ar_modelo_plano.html?modelo=' . urlencode($validacion_ar['modelo_url']) . '" class="btn btn-ar" target="_blank">';
            $html .= '<i class="fas fa-vr-cardboard"></i> Ver AR';
            $html .= '</a>';
        }
        
        $html .= '</div>';
        $html .= '</div>';
        $html .= '</div>';
    }
    
    return $html;
}

/**
 * Genera CSS para los indicadores de AR
 * @return string CSS
 */
function obtenerEstilosIndicadorAR() {
    return '
    <style>
    .producto-card {
        border: 1px solid #ddd;
        border-radius: 8px;
        overflow: hidden;
        margin-bottom: 20px;
        transition: box-shadow 0.3s ease;
    }
    
    .producto-card:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    
    .producto-imagen {
        position: relative;
        width: 100%;
        height: 200px;
        overflow: hidden;
    }
    
    .producto-imagen img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .ar-badge-overlay {
        position: absolute;
        top: 10px;
        right: 10px;
        background: rgba(102, 126, 234, 0.9);
        color: white;
        padding: 6px 10px;
        border-radius: 15px;
        font-size: 14px;
        backdrop-filter: blur(5px);
    }
    
    .producto-info {
        padding: 15px;
    }
    
    .producto-info h3 {
        margin: 0 0 10px 0;
        font-size: 16px;
        font-weight: 600;
    }
    
    .precio {
        font-size: 18px;
        font-weight: bold;
        color: #28a745;
        margin: 5px 0;
    }
    
    .categoria {
        color: #666;
        font-size: 14px;
        margin: 5px 0;
    }
    
    .ar-status {
        padding: 4px 8px;
        border-radius: 12px;
        font-size: 12px;
        margin: 10px 0;
        display: inline-block;
    }
    
    .ar-status.disponible {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
    
    .ar-status.no-disponible {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
    
    .producto-acciones {
        display: flex;
        gap: 10px;
        margin-top: 15px;
    }
    
    .btn {
        padding: 8px 16px;
        border-radius: 4px;
        text-decoration: none;
        font-size: 14px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: all 0.3s ease;
    }
    
    .btn-primary {
        background: #667eea;
        color: white;
        border: 1px solid #667eea;
    }
    
    .btn-primary:hover {
        background: #5a67d8;
        text-decoration: none;
        color: white;
    }
    
    .btn-ar {
        background: #28a745;
        color: white;
        border: 1px solid #28a745;
    }
    
    .btn-ar:hover {
        background: #218838;
        text-decoration: none;
        color: white;
    }
    </style>';
}

/**
 * Filtra productos que tienen AR disponible
 * @param array $productos Array de productos
 * @return array Productos con AR
 */
function filtrarProductosConAR($productos) {
    $productos_con_ar = [];
    
    foreach ($productos as $producto) {
        $validacion_ar = verificarARDisponible($producto['ProductoID']);
        if ($validacion_ar['disponible']) {
            $producto['ar_info'] = $validacion_ar;
            $productos_con_ar[] = $producto;
        }
    }
    
    return $productos_con_ar;
}
?>
