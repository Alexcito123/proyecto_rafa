<?php
// Archivo: demo_validacion_ar.php
// Página de demostración para ver las validaciones de AR

session_start();
include_once "procesos/validar_ar_producto.php";

// Obtener estadísticas generales
$estadisticas = obtenerEstadisticasAR();

// Obtener productos con AR
$productos_con_ar = obtenerProductosConAR();

// Obtener productos por categoría que tengan AR
$categorias = ['CONTROLES', 'VIDEOJUEGOS', 'CONSOLAS', 'ACCESORIOS'];
$productos_por_categoria = [];
foreach ($categorias as $categoria) {
    $productos_por_categoria[$categoria] = obtenerProductosARPorCategoria($categoria);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game For Reality - Demo de Realidad Aumentada</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
            <link rel="stylesheet" href="Css/navbar.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: #fafbfc;
            line-height: 1.6;
            color: #1a1a1a;
            overflow-x: hidden;
        }
        
        /* Header profesional inspirado en Apple */
        .hero-section {
            background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
            padding: 80px 0 120px 0;
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 30% 20%, rgba(99, 102, 241, 0.03) 0%, transparent 50%),
                radial-gradient(circle at 70% 80%, rgba(139, 92, 246, 0.02) 0%, transparent 50%);
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
            position: relative;
            z-index: 2;
        }
        
        .hero-content {
            text-align: center;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(99, 102, 241, 0.1);
            color: #6366f1;
            padding: 8px 16px;
            border-radius: 24px;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 24px;
            border: 1px solid rgba(99, 102, 241, 0.1);
        }
        
        .hero-title {
            font-size: clamp(3rem, 8vw, 4.5rem);
            font-weight: 700;
            letter-spacing: -0.02em;
            line-height: 1.1;
            margin-bottom: 24px;
            background: linear-gradient(135deg, #1a1a1a 0%, #4a5568 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .hero-subtitle {
            font-size: 20px;
            color: #64748b;
            font-weight: 400;
            margin-bottom: 40px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .hero-cta {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background: #1a1a1a;
            color: white;
            padding: 16px 32px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 4px 16px rgba(0,0,0,0.1);
        }
        
        .hero-cta:hover {
            background: #2d2d2d;
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.15);
            text-decoration: none;
            color: white;
        }
        
        /* Navegación */
        .nav-section {
            background: rgba(255,255,255,0.95);
            padding: 16px 0;
            position: sticky;
            top: 0;
            z-index: 100;
            backdrop-filter: blur(10px);
            box-shadow: 0 1px 3px rgba(0,0,0,0.04);
        }
        
        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .nav-brand {
            font-size: 18px;
            font-weight: 600;
            color: #1a1a1a;
        }
        
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #64748b;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s ease;
        }
        
        .back-link:hover {
            color: #1a1a1a;
            text-decoration: none;
        }
        
        /* Secciones principales */
        .main-content {
            background: white;
            padding: 60px 0;
        }
        
        .section {
            margin-bottom: 80px;
        }
        
        .section-header {
            text-align: center;
            margin-bottom: 48px;
        }
        
        .section-title {
            font-size: 36px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 16px;
            letter-spacing: -0.01em;
        }
        
        .section-description {
            font-size: 18px;
            color: #64748b;
            max-width: 600px;
            margin: 0 auto;
        }
        
        /* Grid de estadísticas estilo Apple */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 32px;
            margin-bottom: 80px;
        }
        
        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 40px 32px;
            text-align: center;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }
        
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
        }
        
        .stat-number {
            font-size: 48px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 8px;
            line-height: 1;
        }
        
        .stat-label {
            font-size: 16px;
            color: #64748b;
            font-weight: 500;
        }
        
        .stat-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #f0f9ff, #e0e7ff);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px auto;
            color: #6366f1;
            font-size: 20px;
        }
        
        /* Validador AR estilo Google Material */
        .ar-validator {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border-radius: 24px;
            padding: 48px;
            margin-bottom: 80px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.04);
        }
        
        .validator-content {
            max-width: 600px;
            margin: 0 auto;
            text-align: center;
        }
        
        .validator-title {
            font-size: 28px;
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 16px;
        }
        
        .validator-description {
            font-size: 16px;
            color: #64748b;
            margin-bottom: 32px;
        }
        
        .validator-form {
            display: flex;
            gap: 16px;
            max-width: 400px;
            margin: 0 auto 32px auto;
        }
        
        .validator-input {
            flex: 1;
            padding: 16px 20px;
            border: 2px solid #f1f5f9;
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.2s ease;
            background: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        }
        
        .validator-input:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }
        
        .validator-button {
            padding: 16px 24px;
            background: #6366f1;
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            white-space: nowrap;
        }
        
        .validator-button:hover {
            background: #4f46e5;
            transform: translateY(-1px);
        }
        
        .validator-result {
            background: white;
            border-radius: 16px;
            padding: 32px;
            margin-top: 24px;
            text-align: left;
            box-shadow: 0 4px 16px rgba(0,0,0,0.04);
        }
        
        /* Catálogo de productos estilo profesional */
        .product-categories {
            display: grid;
            gap: 48px;
        }
        
        .category-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 4px 16px rgba(0,0,0,0.04);
        }
        
        .category-card:hover {
            box-shadow: 0 16px 32px rgba(0,0,0,0.08);
            transform: translateY(-2px);
        }
        
        .category-header {
            background: linear-gradient(135deg, #1a1a1a 0%, #374151 100%);
            color: white;
            padding: 32px;
            position: relative;
        }
        
        .category-title {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        .category-count {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,255,255,0.15);
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
        }
        
        .category-content {
            padding: 40px;
        }
        
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 32px;
        }
        
        .product-card {
            background: #fafbfc;
            border-radius: 16px;
            padding: 24px;
            transition: all 0.3s ease;
            position: relative;
            box-shadow: 0 2px 8px rgba(0,0,0,0.02);
        }
        
        .product-card:hover {
            background: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.06);
        }
        
        .product-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 20px;
            background: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }
        
        .product-title {
            font-size: 18px;
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 8px;
            line-height: 1.3;
        }
        
        .product-price {
            font-size: 20px;
            font-weight: 700;
            color: #059669;
            margin-bottom: 16px;
        }
        
        .ar-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 16px;
        }
        
        .product-details {
            margin-top: 16px;
            padding-top: 16px;
            border-top: 1px solid #f1f5f9;
        }
        
        .product-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #6366f1;
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.2s ease;
        }
        
        .product-link:hover {
            color: #4f46e5;
            text-decoration: none;
        }
        
        .empty-state {
            text-align: center;
            padding: 80px 40px;
            color: #64748b;
        }
        
        .empty-icon {
            width: 80px;
            height: 80px;
            background: #f1f5f9;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px auto;
            font-size: 32px;
            color: #94a3b8;
        }
        
        .empty-title {
            font-size: 20px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
        }
        
        .empty-description {
            font-size: 16px;
            color: #64748b;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .hero-section {
                padding: 60px 0 80px 0;
            }
            
            .container {
                padding: 0 16px;
            }
            
            .validator-form {
                flex-direction: column;
            }
            
            .ar-validator {
                padding: 32px 24px;
            }
            
            .category-content {
                padding: 24px;
            }
            
            .products-grid {
                grid-template-columns: 1fr;
            }
        }

        
        /* Estilos para resultados de validación */
        .result-success {
            background: linear-gradient(135deg, #f0fdf4, #ecfdf5);
            box-shadow: 0 4px 16px rgba(16, 185, 129, 0.1);
        }
        
        .result-error {
            background: linear-gradient(135deg, #fef2f2, #fef2f2);
            box-shadow: 0 4px 16px rgba(239, 68, 68, 0.1);
        }
        
        .result-header {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 24px;
        }
        
        .result-icon {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
        }
        
        .result-icon.success {
            background: linear-gradient(135deg, #10b981, #059669);
        }
        
        .result-icon.error {
            background: linear-gradient(135deg, #ef4444, #dc2626);
        }
        
        .result-title {
            font-size: 20px;
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 4px;
        }
        
        .result-subtitle {
            font-size: 14px;
            color: #64748b;
        }
        
        .result-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }
        
        .result-item {
            padding: 16px;
            background: rgba(248, 250, 252, 0.8);
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
        }
        
        .result-label {
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 4px;
        }
        
        .result-value {
            font-size: 16px;
            font-weight: 500;
            color: #1a1a1a;
        }
        
        .result-action {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #6366f1;
            color: white;
            padding: 12px 24px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s ease;
            margin-top: 16px;
        }
        
        .result-action:hover {
            background: #4f46e5;
            transform: translateY(-1px);
            text-decoration: none;
            color: white;
        }
    </style>
</head>
<body>
            <?php include "navbar.php"; ?>

    <!-- Hero Section -->
    <div class="hero-section">
        <div class="container">
            <div class="hero-content">
                <div class="hero-badge">
                    <i class="fas fa-cube"></i>
                    <span>Tecnología AR</span>
                </div>
                <h1 class="hero-title">Game For Reality</h1>
                <p class="hero-subtitle">
                    Descubre cómo la realidad aumentada está transformando 
                    la experiencia de compra en gaming
                </p>
                <a href="#validator" class="hero-cta">
                    <span>Probar Validador</span>
                    <i class="fas fa-arrow-down"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <div class="nav-section">
        <div class="nav-container">
            <div class="nav-brand">AR Analytics</div>
            <a href="index.php" class="back-link">
                <i class="fas fa-arrow-left"></i>
                <span>Volver a la tienda</span>
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="container">
            <!-- Estadísticas -->
            <div class="section">
                <div class="section-header">
                    <h2 class="section-title">Estadísticas de AR</h2>
                    <p class="section-description">
                        Panorama general de la implementación de realidad aumentada en nuestro catálogo
                    </p>
                </div>
                
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-box"></i>
                        </div>
                        <div class="stat-number"><?php echo $estadisticas['total']; ?></div>
                        <div class="stat-label">Total de productos</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-cube"></i>
                        </div>
                        <div class="stat-number"><?php echo $estadisticas['con_ar']; ?></div>
                        <div class="stat-label">Con realidad aumentada</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-times-circle"></i>
                        </div>
                        <div class="stat-number"><?php echo $estadisticas['sin_ar']; ?></div>
                        <div class="stat-label">Sin realidad aumentada</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="stat-number"><?php echo $estadisticas['porcentaje_ar']; ?>%</div>
                        <div class="stat-label">Cobertura AR</div>
                    </div>
                </div>
            </div>

            <!-- Validador AR -->
            <div class="section" id="validator">
                <div class="ar-validator">
                    <div class="validator-content">
                        <h2 class="validator-title">Validador de AR</h2>
                        <p class="validator-description">
                            Ingresa el ID de cualquier producto para verificar 
                            si tiene experiencia de realidad aumentada disponible
                        </p>
                        <div class="validator-form">
                            <input 
                                type="number" 
                                id="producto-id" 
                                class="validator-input"
                                placeholder="ID del producto" 
                                min="1"
                            >
                            <button 
                                onclick="probarValidacion()" 
                                class="validator-button"
                            >
                                Validar
                            </button>
                        </div>
                        <div id="resultado-validacion"></div>
                    </div>
                </div>
            </div>

            <!-- Catálogo por categorías -->
            <div class="section">
                <div class="section-header">
                    <h2 class="section-title">Catálogo AR por Categoría</h2>
                    <p class="section-description">
                        Explora todos los productos que ofrecen experiencias de realidad aumentada
                    </p>
                </div>
                
                <div class="product-categories">
                    <?php foreach ($productos_por_categoria as $categoria => $productos): ?>
                        <div class="category-card">
                            <div class="category-header">
                                <div>
                                    <div class="category-title"><?php echo $categoria; ?></div>
                                    <div class="category-count">
                                        <i class="fas fa-cube"></i>
                                        <span><?php echo count($productos); ?> productos</span>
                                    </div>
                                </div>
                            </div>
                            <div class="category-content">
                                <?php if (empty($productos)): ?>
                                    <div class="empty-state">
                                        <div class="empty-icon">
                                            <i class="fas fa-cube"></i>
                                        </div>
                                        <div class="empty-title">Próximamente</div>
                                        <div class="empty-description">
                                            Estamos trabajando en experiencias AR para esta categoría
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <div class="products-grid">
                                        <?php foreach ($productos as $producto): ?>
                                            <div class="product-card">
                                                <img 
                                                    src="<?php echo htmlspecialchars($producto['ImagenURL']); ?>" 
                                                    alt="<?php echo htmlspecialchars($producto['Nombre']); ?>"
                                                    class="product-image"
                                                    loading="lazy"
                                                >
                                                <div class="product-title"><?php echo htmlspecialchars($producto['Nombre']); ?></div>
                                                <div class="product-price">$<?php echo number_format($producto['Precio'], 2); ?></div>
                                                <div class="ar-badge">
                                                    <i class="fas fa-cube"></i>
                                                    <span>AR Disponible</span>
                                                </div>
                                                <div class="product-details">
                                                    <a 
                                                        href="ver_detalles.php?id=<?php echo $producto['ProductoID']; ?>" 
                                                        target="_blank" 
                                                        class="product-link"
                                                    >
                                                        <span>Ver en AR</span>
                                                        <i class="fas fa-external-link-alt"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <script>
        function probarValidacion() {
            const productoId = document.getElementById('producto-id').value;
            const resultadoDiv = document.getElementById('resultado-validacion');
            
            if (!productoId) {
                resultadoDiv.innerHTML = `
                    <div class="validator-result result-error">
                        <div class="result-header">
                            <div class="result-icon error">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                            <div>
                                <div class="result-title">Error de validación</div>
                                <div class="result-subtitle">Por favor ingresa un ID de producto válido</div>
                            </div>
                        </div>
                    </div>
                `;
                return;
            }
            
            // Mostrar loading con diseño profesional
            resultadoDiv.innerHTML = `
                <div class="validator-result">
                    <div style="display: flex; align-items: center; justify-content: center; gap: 12px; padding: 40px;">
                        <div style="
                            width: 20px;
                            height: 20px;
                            border: 2px solid #e2e8f0;
                            border-top: 2px solid #6366f1;
                            border-radius: 50%;
                            animation: spin 1s linear infinite;
                        "></div>
                        <span style="color: #64748b; font-weight: 500;">Validando producto...</span>
                    </div>
                </div>
                <style>
                    @keyframes spin {
                        0% { transform: rotate(0deg); }
                        100% { transform: rotate(360deg); }
                    }
                </style>
            `;
            
            // Hacer petición AJAX
            fetch('procesar_validacion_ar.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'producto_id=' + encodeURIComponent(productoId)
            })
            .then(response => response.json())
            .then(data => {
                let html = '';
                
                if (data.error) {
                    html = `
                        <div class="validator-result result-error">
                            <div class="result-header">
                                <div class="result-icon error">
                                    <i class="fas fa-times"></i>
                                </div>
                                <div>
                                    <div class="result-title">Producto no encontrado</div>
                                    <div class="result-subtitle">ID: ${productoId}</div>
                                </div>
                            </div>
                            <div class="result-item">
                                <div class="result-label">Error</div>
                                <div class="result-value">${data.error}</div>
                            </div>
                        </div>
                    `;
                } else {
                    const isARAvailable = data.disponible;
                    const resultClass = isARAvailable ? 'result-success' : 'result-error';
                    const iconClass = isARAvailable ? 'success' : 'error';
                    const icon = isARAvailable ? 'fa-check' : 'fa-times';
                    
                    html = `
                        <div class="validator-result ${resultClass}">
                            <div class="result-header">
                                <div class="result-icon ${iconClass}">
                                    <i class="fas ${icon}"></i>
                                </div>
                                <div>
                                    <div class="result-title">${data.nombre_producto}</div>
                                    <div class="result-subtitle">Producto ID: ${productoId}</div>
                                </div>
                            </div>
                            
                            <div class="result-grid">
                                <div class="result-item">
                                    <div class="result-label">Categoría</div>
                                    <div class="result-value">${data.categoria}</div>
                                </div>
                                <div class="result-item">
                                    <div class="result-label">AR Disponible</div>
                                    <div class="result-value">${isARAvailable ? 'Sí' : 'No'}</div>
                                </div>
                                <div class="result-item">
                                    <div class="result-label">Estado</div>
                                    <div class="result-value">${data.mensaje}</div>
                                </div>
                    `;
                    
                    if (data.modelo_url) {
                        html += `
                                <div class="result-item">
                                    <div class="result-label">Modelo 3D</div>
                                    <div class="result-value">Disponible</div>
                                </div>
                        `;
                    }
                    
                    html += `</div>`;
                    
                    if (isARAvailable) {
                        html += `
                            <a href="ver_detalles.php?id=${productoId}" target="_blank" class="result-action">
                                <i class="fas fa-cube"></i>
                                <span>Experimentar en AR</span>
                            </a>
                        `;
                    }
                    
                    html += `</div>`;
                }
                
                resultadoDiv.innerHTML = html;
            })
            .catch(error => {
                resultadoDiv.innerHTML = `
                    <div class="validator-result result-error">
                        <div class="result-header">
                            <div class="result-icon error">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                            <div>
                                <div class="result-title">Error de conexión</div>
                                <div class="result-subtitle">No se pudo validar el producto</div>
                            </div>
                        </div>
                        <div class="result-item">
                            <div class="result-label">Acción recomendada</div>
                            <div class="result-value">Intenta nuevamente en unos momentos</div>
                        </div>
                    </div>
                `;
                console.error('Error:', error);
            });
        }
        
        // Permitir validar con Enter
        document.getElementById('producto-id').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                probarValidacion();
            }
        });
        
        // Scroll suave para el botón del hero
        document.querySelector('.hero-cta').addEventListener('click', function(e) {
            e.preventDefault();
            document.querySelector('#validator').scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        });
        
        // Añadir efecto parallax sutil al hero
        window.addEventListener('scroll', function() {
            const scrolled = window.pageYOffset;
            const hero = document.querySelector('.hero-section');
            if (hero) {
                hero.style.transform = `translateY(${scrolled * 0.1}px)`;
            }
        });
    </script>
</body>
    <?php include "footer.php"; ?>

</html>
