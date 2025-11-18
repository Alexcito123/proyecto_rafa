<?php
session_start();

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game Shop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="cssBoot/bootstrap.min.css">
    <script src="js/bootstrap.min.js"></script>
        <link rel="stylesheet" href="Css/navbar.css">

    <link rel="stylesheet" href="Css/categorias.css">
    
    
 
 
 <!-- Start of ChatBot (www.chatbot.com) code -->
<script>
  window.__ow = window.__ow || {};
  window.__ow.organizationId = "7f56a5dd-125a-40f5-8ec8-52b0d7954e37";
  window.__ow.template_id = "647da6b0-981c-41f8-bb1b-4a2c7b427880";
  window.__ow.integration_name = "manual_settings";
  window.__ow.product_name = "chatbot";   
  ;(function(n,t,c){function i(n){return e._h?e._h.apply(null,n):e._q.push(n)}var e={_q:[],_h:null,_v:"2.0",on:function(){i(["on",c.call(arguments)])},once:function(){i(["once",c.call(arguments)])},off:function(){i(["off",c.call(arguments)])},get:function(){if(!e._h)throw new Error("[OpenWidget] You can't use getters before load.");return i(["get",c.call(arguments)])},call:function(){i(["call",c.call(arguments)])},init:function(){var n=t.createElement("script");n.async=!0,n.type="text/javascript",n.src="https://cdn.openwidget.com/openwidget.js",t.head.appendChild(n)}};!n.__ow.asyncInit&&e.init(),n.OpenWidget=n.OpenWidget||e}(window,document,[].slice))
</script>
<noscript>You need to <a href="https://www.chatbot.com/help/chat-widget/enable-javascript-in-your-browser/" rel="noopener nofollow">enable JavaScript</a> in order to use the AI chatbot tool powered by <a href="https://www.chatbot.com/" rel="noopener nofollow" target="_blank">ChatBot</a></noscript>
<!-- End of ChatBot code -->
    
    <!-- script de lidio-->
    <!-- <script src="//code.tidio.co/2uz6nc54kqiswaebv5vbz3xpo0al0hbq.js" async></script> -->
    
    
    
    

    
    
    
    
</head>

<style>
    {
        
    }
    
</style>

<body>
    
    <?php include "navbar.php"; ?>

    


    

<section class="banner">
    <div id="customCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#customCarousel" data-bs-slide-to="0" class="active" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#customCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#customCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>

        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="img_products/vida.png" alt="Imagen 1" class="carousel-img">
                <div class="carousel-caption">
                    <h2 class="neon-text">Bienvenido a G4G</h2>
                    <p>Descubre ofertas exclusivas y lo último en tecnología.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="img_products/ofertas.png" alt="Imagen 2" class="carousel-img">
                <div class="carousel-caption">
                    <h2 class="neon-text">Ofertas Especiales</h2>
                    <p>Descuentos de hasta el 50% en productos seleccionados.</p>
                </div>
            </div>
<div class="carousel-item">
    <img src="img_products/ofer2.png" alt="Imagen 3" class="carousel-img">
    <div class="carousel-caption">
        <h2 class="neon-text">¡Bienvenido a la Mejor Tienda Gamer!</h2>
        <p>Encuentra los productos más innovadores y de alta calidad para tu experiencia de juego.</p>
        <a href="landing.php" class="btn-neon">Explorar Productos</a>
    </div>
</div>

        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#customCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#customCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>
</section>



   <!-- Categorías -->
   
<!-- Categorías -->
<h2 style="text-align: center;">Categorías</h2>
<section class="categories" id="imagenesxd">
<?php
$categorias = [
    "Nintendo" => "img_products/1.jpg",
    "PlayStation" => "img_products/3.jpg",
    "Xbox" => "img_products/2.jpg",
    "Accesorios" => "img_products/acces.jpg",
    "Videojuegos" => "img_products/4.jpg"
];
$activeCategory = isset($_GET['search']) ? $_GET['search'] : '';
foreach ($categorias as $categoria => $imagen) {
    $isActive = ($categoria === $activeCategory) ? "active" : "";
    echo "
    <div class='category'>
        <a href='index.php?search=$categoria' class='$isActive'>
            <img src='$imagen' alt='$categoria'>
        </a>
    </div>";
}
?>
</section>



<!-- Suscripcion-->



  <style>
    .xYzBzD {
        background: linear-gradient(90deg, #5955dd, #76afbb);
        color: white;
        padding: 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .xYzBzD .kLmQzT {
        font-weight: bold;
        font-size: 18px;
    }
    .xYzBzD .tUzCwF {
        background-color: #ffffff50;
        color: white;
        border: none;
        padding: 8px 15px;
        border-radius: 5px;
        cursor: pointer;
    }
    .xYzBzD .tUzCwF:hover {
        background-color: #ffffff80;
    }
    .aBsDdG {
        background-color: #f4f4fa;
        padding: 20px;
        display: flex;
        justify-content: space-around;
        text-align: center;
    }
    .dFgPzX {
        display: flex;
        flex-direction: column;
        align-items: center;
        width: 30%;
    }
    .dFgPzX img {
        width: 50px;
        height: 50px;
        margin-bottom: 10px;
    }
    .bGhZzV {
        display: none;
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.2);
        text-align: center;
    }
    .bGhZzV .oFgQwX {
        margin-top: 10px;
        padding: 8px 12px;
        border: none;
        background: #7a0fc1;
        color: white;
        border-radius: 5px;
        cursor: pointer;
    }
    .iLpYwC {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
    }
</style>

    <div class="xYzBzD">
        <div class="kLmQzT">Game+ Suscríbete desde $160.00/mes</div>
<a href="landing.php">
    <button class="tUzCwF">Suscribirme a Game+</button>
</a>

    </div>

    <div class="aBsDdG">
        <div class="dFgPzX">
            <img src="img_products/sped.png" alt="Envíos Gratis">
            <p>Envíos gratis en productos desde $999</p>
        </div>
        <div class="dFgPzX">
            <img src="img_products/tarjess.webp" alt="Meses Sin Intereses">
            <p>Ofertas exclusivas en tus suscripciones</p>
        </div>
        <div class="dFgPzX">
            <img src="img_products/sup.png" alt="Cashback">
            <p>Soporte tecnico a cualquier hora</p>
        </div>
    </div>

    <div class="iLpYwC" id="modalOverlay"></div>
    <div class="bGhZzV" id="modal">
        <p>¡Te has suscrito a Meli+!</p>
        <button class="oFgQwX" onclick="cerrarModal()">Cerrar</button>
    </div>

    <script>
        function suscribirse() {
            document.getElementById("modal").style.display = "block";
            document.getElementById("modalOverlay").style.display = "block";
        }
        function cerrarModal() {
            document.getElementById("modal").style.display = "none";
            document.getElementById("modalOverlay").style.display = "none";
        }
    </script>

<br>
    <!-- Productos -->
    <h2 style="text-align: center;">Productos</h2>
    
    <!-- Promocional Galería 3D / Realidad Virtual (Nuevo) -->
    <div style="
        width: 100%;
        margin: 40px 0;
        background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
        position: relative;
        overflow: hidden;
    ">
        <!-- Estrellas de fondo animadas -->
        <div style="
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: 
                radial-gradient(2px 2px at 20% 30%, white, transparent),
                radial-gradient(2px 2px at 60% 70%, white, transparent),
                radial-gradient(1px 1px at 50% 50%, white, transparent),
                radial-gradient(1px 1px at 80% 10%, white, transparent),
                radial-gradient(2px 2px at 90% 60%, white, transparent),
                radial-gradient(1px 1px at 33% 50%, white, transparent),
                radial-gradient(1px 1px at 66% 25%, white, transparent);
            background-size: 200% 200%;
            animation: twinkle 4s ease-in-out infinite;
            opacity: 0.6;
        "></div>
        
        <div style="
            max-width: 1200px;
            margin: 0 auto;
            padding: 60px 20px;
            text-align: center;
            position: relative;
            z-index: 2;
        ">
            <!-- Cubo 3D animado -->
            <div style="margin-bottom: 30px;">
                <div style="
                    display: inline-flex;
                    align-items: center;
                    justify-content: center;
                    width: 100px;
                    height: 100px;
                    background: linear-gradient(135deg, #667eea, #764ba2);
                    border-radius: 20px;
                    box-shadow: 
                        0 20px 60px rgba(102, 126, 234, 0.4),
                        0 0 40px rgba(118, 75, 162, 0.3),
                        inset 0 1px 0 rgba(255,255,255,0.3);
                    animation: float3D 3s ease-in-out infinite;
                    transform-style: preserve-3d;
                ">
                    <i class="fas fa-vr-cardboard" style="
                        color: white;
                        font-size: 48px;
                        animation: spin3D 8s linear infinite;
                        filter: drop-shadow(0 4px 8px rgba(0,0,0,0.3));
                    "></i>
                </div>
            </div>
            
            <!-- Título impactante -->
            <h3 style="
                color: white;
                font-size: 48px;
                font-weight: 900;
                margin: 30px 0 20px 0;
                letter-spacing: -1px;
                line-height: 1.1;
                text-shadow: 
                    0 0 20px rgba(102, 126, 234, 0.6),
                    0 0 40px rgba(118, 75, 162, 0.4),
                    0 4px 8px rgba(0,0,0,0.3);
            ">
                🎮 <span style="
                    background: linear-gradient(135deg, #00f5ff, #00c6ff, #0072ff);
                    -webkit-background-clip: text;
                    -webkit-text-fill-color: transparent;
                    background-clip: text;
                    animation: shimmer 3s ease-in-out infinite;
                ">Galería 3D Interactiva</span>
            </h3>
            
            <!-- Subtítulo con efecto neón -->
            <p style="
                font-size: 26px;
                color: #00f5ff;
                font-weight: 700;
                margin: 20px 0 30px 0;
                letter-spacing: 2px;
                text-shadow: 
                    0 0 10px rgba(0, 245, 255, 0.8),
                    0 0 20px rgba(0, 245, 255, 0.5),
                    0 0 30px rgba(0, 245, 255, 0.3);
                animation: neonPulse 2s ease-in-out infinite;
            ">
                🕹️ EXPLORA EN REALIDAD VIRTUAL
            </p>
            
            <!-- Descripción -->
            <p style="
                color: #e0e0e0;
                font-size: 22px;
                line-height: 1.7;
                margin: 30px auto 40px auto;
                max-width: 700px;
                font-weight: 400;
            ">
                Entra a nuestra <strong style='color: #00f5ff;'>tienda virtual en 3D</strong>.<br>
                Camina, explora y visualiza productos gaming en <strong style='color: #00f5ff;'>primera persona</strong>.
            </p>
            
            <!-- Características con iconos -->
            <div style="
                display: flex;
                justify-content: center;
                align-items: center;
                gap: 50px;
                margin: 50px 0;
                flex-wrap: wrap;
            ">
                <div style="text-align: center;">
                    <div style="
                        width: 70px;
                        height: 70px;
                        background: rgba(0, 245, 255, 0.2);
                        border: 2px solid #00f5ff;
                        border-radius: 50%;
                        display: inline-flex;
                        align-items: center;
                        justify-content: center;
                        margin-bottom: 15px;
                        box-shadow: 0 0 20px rgba(0, 245, 255, 0.5);
                    ">
                        <i class="fas fa-walking" style="color: #00f5ff; font-size: 28px;"></i>
                    </div>
                    <p style="color: white; font-weight: 600; font-size: 16px;">Controles FPS</p>
                </div>
                
                <div style="text-align: center;">
                    <div style="
                        width: 70px;
                        height: 70px;
                        background: rgba(118, 75, 162, 0.2);
                        border: 2px solid #764ba2;
                        border-radius: 50%;
                        display: inline-flex;
                        align-items: center;
                        justify-content: center;
                        margin-bottom: 15px;
                        box-shadow: 0 0 20px rgba(118, 75, 162, 0.5);
                    ">
                        <i class="fas fa-cube" style="color: #a78bfa; font-size: 28px;"></i>
                    </div>
                    <p style="color: white; font-weight: 600; font-size: 16px;">Modelos 3D Reales</p>
                </div>
                
                <div style="text-align: center;">
                    <div style="
                        width: 70px;
                        height: 70px;
                        background: rgba(240, 147, 251, 0.2);
                        border: 2px solid #f093fb;
                        border-radius: 50%;
                        display: inline-flex;
                        align-items: center;
                        justify-content: center;
                        margin-bottom: 15px;
                        box-shadow: 0 0 20px rgba(240, 147, 251, 0.5);
                    ">
                        <i class="fas fa-mobile-alt" style="color: #f093fb; font-size: 28px;"></i>
                    </div>
                    <p style="color: white; font-weight: 600; font-size: 16px;">Compatible Móvil</p>
                </div>
            </div>
            
            <!-- Botón principal llamativo -->
            <a href="galeria-vr-aframe.html" style="
                display: inline-flex;
                align-items: center;
                gap: 15px;
                background: linear-gradient(135deg, #00f5ff, #00c6ff);
                color: #000;
                text-decoration: none;
                padding: 22px 45px;
                border-radius: 50px;
                font-weight: 900;
                font-size: 20px;
                transition: all 0.4s ease;
                box-shadow: 
                    0 0 30px rgba(0, 245, 255, 0.6),
                    0 0 60px rgba(0, 245, 255, 0.4),
                    0 10px 30px rgba(0, 0, 0, 0.3);
                position: relative;
                overflow: hidden;
                text-transform: uppercase;
                letter-spacing: 1px;
            " 
            onmouseover="
                this.style.transform='translateY(-5px) scale(1.05)';
                this.style.boxShadow='0 0 40px rgba(0, 245, 255, 0.8), 0 0 80px rgba(0, 245, 255, 0.6), 0 15px 40px rgba(0, 0, 0, 0.4)';
            " 
            onmouseout="
                this.style.transform='translateY(0) scale(1)';
                this.style.boxShadow='0 0 30px rgba(0, 245, 255, 0.6), 0 0 60px rgba(0, 245, 255, 0.4), 0 10px 30px rgba(0, 0, 0, 0.3)';
            ">
                <i class="fas fa-gamepad" style="font-size: 24px;"></i>
                <span>Entrar a la Tienda 3D</span>
                <i class="fas fa-chevron-right" style="
                    font-size: 18px; 
                    animation: slideRight 1s ease-in-out infinite;
                "></i>
            </a>
            
            <!-- Badge informativo -->
            <div style="
                margin-top: 40px;
                display: inline-flex;
                align-items: center;
                gap: 10px;
                background: rgba(0, 245, 255, 0.1);
                border: 1px solid rgba(0, 245, 255, 0.3);
                padding: 12px 25px;
                border-radius: 30px;
                color: white;
                font-size: 15px;
                backdrop-filter: blur(10px);
            ">
                <i class="fas fa-info-circle" style="color: #00f5ff;"></i>
                <span><strong>¡Nuevo!</strong> Explora consolas PS5, Xbox Series S, Nintendo Switch y más</span>
            </div>
        </div>
    </div>
    
    <!-- Animaciones CSS -->
    <style>
        @keyframes float3D {
            0%, 100% { transform: translateY(0px) rotateX(0deg) rotateY(0deg); }
            50% { transform: translateY(-15px) rotateX(10deg) rotateY(10deg); }
        }
        
        @keyframes spin3D {
            0% { transform: rotateY(0deg); }
            100% { transform: rotateY(360deg); }
        }
        
        @keyframes neonPulse {
            0%, 100% { 
                text-shadow: 
                    0 0 10px rgba(0, 245, 255, 0.8),
                    0 0 20px rgba(0, 245, 255, 0.5),
                    0 0 30px rgba(0, 245, 255, 0.3);
            }
            50% { 
                text-shadow: 
                    0 0 20px rgba(0, 245, 255, 1),
                    0 0 40px rgba(0, 245, 255, 0.7),
                    0 0 60px rgba(0, 245, 255, 0.5);
            }
        }
        
        @keyframes shimmer {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        @keyframes slideRight {
            0%, 100% { transform: translateX(0px); }
            50% { transform: translateX(5px); }
        }
        
        @keyframes twinkle {
            0%, 100% { opacity: 0.4; }
            50% { opacity: 0.8; }
        }
    </style>
    
    <!-- Promocional AR - Game For Reality (Ancho completo) -->
    <div style="
        width: 100%;
        margin: 40px 0;
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 50%, #f1f5f9 100%);
        position: relative;
        overflow: hidden;
    ">
        <!-- Efectos de fondo sutiles -->
        <div style="
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 10% 20%, rgba(102, 126, 234, 0.03) 0%, transparent 50%),
                radial-gradient(circle at 90% 80%, rgba(118, 75, 162, 0.03) 0%, transparent 50%);
        "></div>
        
        <!-- Patrón de puntos sutil -->
        <div style="
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: radial-gradient(circle at 1px 1px, rgba(102, 126, 234, 0.08) 1px, transparent 0);
            background-size: 30px 30px;
            opacity: 0.4;
        "></div>
        
        <div style="
            max-width: 1200px;
            margin: 0 auto;
            padding: 60px 20px;
            text-align: center;
            position: relative;
            z-index: 2;
        ">
            <!-- Animaciones flotantes decorativas -->
            <div style="
                position: absolute;
                top: 30px;
                left: 50px;
                width: 20px;
                height: 20px;
                background: linear-gradient(45deg, #667eea, #764ba2);
                border-radius: 50%;
                opacity: 0.2;
                animation: floatLeft 6s ease-in-out infinite;
            "></div>
            
            <div style="
                position: absolute;
                top: 80px;
                right: 80px;
                width: 15px;
                height: 15px;
                background: linear-gradient(45deg, #f093fb, #f5576c);
                border-radius: 50%;
                opacity: 0.15;
                animation: floatRight 8s ease-in-out infinite;
            "></div>
            
            <div style="
                position: absolute;
                bottom: 40px;
                left: 20%;
                width: 12px;
                height: 12px;
                background: linear-gradient(45deg, #764ba2, #f093fb);
                transform: rotate(45deg);
                opacity: 0.1;
                animation: rotateFloat 10s linear infinite;
            "></div>
            
            <!-- Contenido principal -->
            <div style="position: relative; z-index: 3;">
                <!-- Ícono AR elegante -->
                <div style="margin-bottom: 30px;">
                    <div style="
                        display: inline-flex;
                        align-items: center;
                        justify-content: center;
                        width: 90px;
                        height: 90px;
                        background: 
                            linear-gradient(135deg, rgba(255,255,255,0.9) 0%, rgba(255,255,255,0.7) 100%),
                            linear-gradient(135deg, #667eea, #764ba2);
                        border-radius: 50%;
                        box-shadow: 
                            0 10px 40px rgba(102, 126, 234, 0.15),
                            inset 0 1px 0 rgba(255,255,255,0.6);
                        animation: gentlePulse 4s ease-in-out infinite;
                        backdrop-filter: blur(10px);
                    ">
                        <i class="fas fa-cube" style="
                            color: #667eea;
                            font-size: 36px;
                            animation: subtleFloat 3s ease-in-out infinite alternate;
                            filter: drop-shadow(0 2px 4px rgba(102, 126, 234, 0.3));
                        "></i>
                    </div>
                </div>
                
                <!-- Título principal -->
                <h3 style="
                    color: #1a202c;
                    font-size: 42px;
                    font-weight: 800;
                    margin: 30px 0 20px 0;
                    letter-spacing: -1px;
                    line-height: 1.1;
                    text-shadow: 0 1px 3px rgba(0,0,0,0.1);
                ">
                    Descubre la 
                    <span style="
                        background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
                        -webkit-background-clip: text;
                        -webkit-text-fill-color: transparent;
                        background-clip: text;
                        position: relative;
                    ">Realidad Aumentada</span>
                </h3>
                
                <!-- Subtítulo con marca -->
                <p style="
                    font-size: 24px;
                    color: #4a5568;
                    font-weight: 600;
                    margin: 20px 0 30px 0;
                    letter-spacing: 0.5px;
                ">
                    de <span style="color: #667eea; font-weight: 700;">Game For Reality</span>
                </p>
                
                <!-- Descripción elegante -->
                <p style="
                    color: #718096;
                    font-size: 20px;
                    line-height: 1.7;
                    margin: 30px auto 40px auto;
                    max-width: 600px;
                    font-weight: 400;
                ">
                    Experimenta una nueva dimensión de compras.<br>
                    <strong style='color: #4a5568;'>Visualiza productos en 3D directamente en tu espacio</strong> antes de comprar.
                </p>
                
                <!-- Características mejoradas -->
                <div style="
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    gap: 50px;
                    margin: 50px 0;
                    flex-wrap: wrap;
                ">
                    <div style="
                        display: flex;
                        flex-direction: column;
                        align-items: center;
                        gap: 12px;
                        opacity: 0.9;
                    ">
                        <div style="
                            width: 60px;
                            height: 60px;
                            background: linear-gradient(135deg, rgba(255,255,255,0.8), rgba(255,255,255,0.4));
                            border-radius: 50%;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.15);
                            backdrop-filter: blur(10px);
                            border: 1px solid rgba(255,255,255,0.3);
                        ">
                            <i class="fas fa-eye" style="color: #667eea; font-size: 24px;"></i>
                        </div>
                        <span style="color: #4a5568; font-weight: 600; font-size: 16px;">Vista 360°</span>
                    </div>
                    
                    <div style="
                        display: flex;
                        flex-direction: column;
                        align-items: center;
                        gap: 12px;
                        opacity: 0.9;
                    ">
                        <div style="
                            width: 60px;
                            height: 60px;
                            background: linear-gradient(135deg, rgba(255,255,255,0.8), rgba(255,255,255,0.4));
                            border-radius: 50%;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            box-shadow: 0 8px 25px rgba(118, 75, 162, 0.15);
                            backdrop-filter: blur(10px);
                            border: 1px solid rgba(255,255,255,0.3);
                        ">
                            <i class="fas fa-expand-arrows-alt" style="color: #764ba2; font-size: 24px;"></i>
                        </div>
                        <span style="color: #4a5568; font-weight: 600; font-size: 16px;">Tamaño Real</span>
                    </div>
                    
                    <div style="
                        display: flex;
                        flex-direction: column;
                        align-items: center;
                        gap: 12px;
                        opacity: 0.9;
                    ">
                        <div style="
                            width: 60px;
                            height: 60px;
                            background: linear-gradient(135deg, rgba(255,255,255,0.8), rgba(255,255,255,0.4));
                            border-radius: 50%;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            box-shadow: 0 8px 25px rgba(240, 147, 251, 0.15);
                            backdrop-filter: blur(10px);
                            border: 1px solid rgba(255,255,255,0.3);
                        ">
                            <i class="fas fa-hand-pointer" style="color: #f093fb; font-size: 24px;"></i>
                        </div>
                        <span style="color: #4a5568; font-weight: 600; font-size: 16px;">Interactivo</span>
                    </div>
                </div>
                
                <!-- Botón principal mejorado -->
                <a href="demo_validacion_ar.php" style="
                    display: inline-flex;
                    align-items: center;
                    gap: 12px;
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    color: white;
                    text-decoration: none;
                    padding: 18px 36px;
                    border-radius: 50px;
                    font-weight: 700;
                    font-size: 18px;
                    transition: all 0.4s ease;
                    box-shadow: 
                        0 10px 30px rgba(102, 126, 234, 0.3),
                        0 1px 0 rgba(255,255,255,0.2) inset;
                    position: relative;
                    overflow: hidden;
                " 
                onmouseover="
                    this.style.transform='translateY(-3px) scale(1.02)';
                    this.style.boxShadow='0 15px 40px rgba(102, 126, 234, 0.4), 0 1px 0 rgba(255,255,255,0.2) inset';
                " 
                onmouseout="
                    this.style.transform='translateY(0) scale(1)';
                    this.style.boxShadow='0 10px 30px rgba(102, 126, 234, 0.3), 0 1px 0 rgba(255,255,255,0.2) inset';
                ">
                    <span>Explorar Demo AR</span>
                    <i class="fas fa-arrow-right" style="
                        font-size: 16px; 
                        transition: transform 0.3s ease;
                    " onmouseover="this.style.transform='translateX(4px)'"
                       onmouseout="this.style.transform='translateX(0)'"></i>
                </a>
                
                <!-- Información del badge -->
                <div style="
                    margin-top: 40px;
                    padding-top: 30px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    gap: 12px;
                    color: #718096;
                    font-size: 15px;
                    position: relative;
                ">
                    <div style="
                        position: absolute;
                        top: 0;
                        left: 50%;
                        transform: translateX(-50%);
                        width: 100px;
                        height: 1px;
                        background: linear-gradient(90deg, transparent, rgba(102, 126, 234, 0.3), transparent);
                    "></div>
                    
                    <i class="fas fa-lightbulb" style="color: #f6ad55;"></i>
                    <span><strong>Consejo:</strong> Busca el badge</span>
                    <span style="
                        background: linear-gradient(45deg, #667eea, #764ba2);
                        color: white;
                        padding: 4px 12px;
                        border-radius: 20px;
                        font-size: 13px;
                        font-weight: bold;
                        animation: subtleBadgeGlow 4s ease-in-out infinite;
                        box-shadow: 0 2px 8px rgba(102, 126, 234, 0.3);
                    ">AR</span>
                    <span>en los productos</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Estilos de animación sutiles y elegantes -->
    <style>
        @keyframes gentlePulse {
            0%, 100% { 
                transform: scale(1); 
                box-shadow: 0 10px 40px rgba(102, 126, 234, 0.15), inset 0 1px 0 rgba(255,255,255,0.6);
            }
            50% { 
                transform: scale(1.03); 
                box-shadow: 0 15px 50px rgba(102, 126, 234, 0.25), inset 0 1px 0 rgba(255,255,255,0.8);
            }
        }
        
        @keyframes subtleFloat {
            0% { transform: translateY(0px); }
            100% { transform: translateY(-4px); }
        }
        
        @keyframes floatLeft {
            0%, 100% { transform: translate(0px, 0px); opacity: 0.2; }
            50% { transform: translate(-20px, -15px); opacity: 0.4; }
        }
        
        @keyframes floatRight {
            0%, 100% { transform: translate(0px, 0px); opacity: 0.15; }
            50% { transform: translate(25px, -20px); opacity: 0.3; }
        }
        
        @keyframes rotateFloat {
            0% { transform: rotate(45deg) translate(0px, 0px); }
            50% { transform: rotate(225deg) translate(-10px, -10px); }
            100% { transform: rotate(405deg) translate(0px, 0px); }
        }
        
        @keyframes subtleBadgeGlow {
            0%, 100% { box-shadow: 0 2px 8px rgba(102, 126, 234, 0.3); }
            50% { box-shadow: 0 4px 16px rgba(102, 126, 234, 0.5); }
        }
        
        /* Responsivo mejorado */
        @media (max-width: 768px) {
            .ar-full-promo h3 {
                font-size: 32px !important;
            }
            
            .ar-full-promo .subtitle {
                font-size: 20px !important;
            }
            
            .ar-full-promo .description {
                font-size: 18px !important;
            }
            
            .ar-full-promo .features {
                gap: 30px !important;
            }
            
            .ar-full-promo .cta-button {
                padding: 16px 28px !important;
                font-size: 16px !important;
            }
        }
        
        @media (max-width: 480px) {
            .ar-full-promo .features {
                flex-direction: column !important;
                gap: 20px !important;
            }
        }
    </style>
    
    <br>

    
    <?php include "procesos/mostrar_productos.php"; ?>

    <p style="margin-top: 100px;"></p>





<script>
    let lastScrollTop = 0;
    const navbar = document.querySelector('.nav-links-mobile');

    window.addEventListener("scroll", function() {
        let scrollTop = window.scrollY || document.documentElement.scrollTop;
        
        if (scrollTop > lastScrollTop) {
            // Si el usuario baja, ocultar navbar
            navbar.classList.add("nav-hidden");
        } else {
            // Si el usuario sube, mostrar navbar
            navbar.classList.remove("nav-hidden");
        }
        lastScrollTop = scrollTop;
    });
</script>



</body>

    <?php include "footer.php"; ?>


</html>