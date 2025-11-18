<?php
// Iniciar la sesión
session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trabaja con Nosotros</title>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="cssBoot/bootstrap.min.css">
    <script src="js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="Css/inicio_pri.css">
    <link rel="stylesheet" href="Css/categorias.css">
</head>

<style> 

/* Estilos Generales */
body {
    font-family: 'Arial', sans-serif;
}

/* Sección Hero */
.hero {
    background: linear-gradient(to right, #ff7e5f, #feb47b);
    height: 60vh;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    color: white;
}

/* Beneficios */
.benefit-icon {
    width: 80px;
    margin-bottom: 10px;
}

/* Cómo Funciona - Nuevo Diseño */
.how-it-works {
    background: linear-gradient(to right, #6a11cb, #2575fc);
    padding: 50px 0;
    color: white;
}

.how-it-works img {
    width: 100px;
    margin-bottom: 15px;
}

</style>

<body>
    
    
      <!-- Barra de navegación de escritorio -->
    <?php include "navbar.php"; ?>

    

    <!-- Sección Principal -->
    <header class="hero">
        <div class="container text-center">
            <h1>¡Únete a Nuestro Equipo!</h1>
            <p>Forma parte de una empresa en crecimiento y alcanza nuevas oportunidades.</p>
            <a href="#contacto" class="btn btn-light btn-lg">Postúlate Ahora</a>
        </div>
    </header>

    <!-- Sección de Beneficios -->
    <section class="container mt-5">
        <h2 class="text-center">Beneficios de Trabajar con Nosotros</h2>
        <div class="row text-center mt-4">
            <div class="col-md-4">
                <img src="img/icon1.png" alt="Beneficio 1" class="benefit-icon">
                <h4>Horarios Flexibles</h4>
                <p>Trabaja a tu propio ritmo y equilibra tu vida personal y profesional.</p>
            </div>
            <div class="col-md-4">
                <img src="img/icon2.png" alt="Beneficio 2" class="benefit-icon">
                <h4>Oportunidades de Crecimiento</h4>
                <p>Capacitaciones constantes y posibilidad de ascensos.</p>
            </div>
            <div class="col-md-4">
                <img src="img/icon3.png" alt="Beneficio 3" class="benefit-icon">
                <h4>Bonos e Incentivos</h4>
                <p>Gana más dinero con nuestro programa de incentivos.</p>
            </div>
        </div>
    </section>

    <!-- Sección Cómo Funciona con Imágenes -->
    <section class="how-it-works">
        <div class="container">
            <h2 class="text-center">¿Cómo Funciona?</h2>
            <div class="row mt-4">
                <div class="col-md-4 text-center">
                    <img src="img_products/regist.jpg" alt="Registro">
                    <h4>1. Regístrate</h4>
                    <p>Completa el formulario y envíanos tu solicitud.</p>
                </div>
                <div class="col-md-4 text-center">
                    <img src="img_products/capacitacion.png" alt="Capacitación">
                    <h4>2. Capacitación</h4>
                    <p>Aprende sobre nuestras estrategias y herramientas.</p>
                </div>
                <div class="col-md-4 text-center">
                    <img src="img/trabajo.png" alt="Trabajo">
                    <h4>3. Comienza a Trabajar</h4>
                    <p>Empieza a ganar dinero y disfruta los beneficios.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Sección de Contacto -->
    <section id="contacto" class="container mt-5 text-center">
        <h2>¿Interesado en unirte?</h2>
        <p>Déjanos tus datos y nos pondremos en contacto contigo.</p>
        <a href="mailto:contacto@tuempresa.com" class="btn btn-success btn-lg">Contáctanos</a>
    </section>

   
   
   <br><br><br><br><br>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>


<button id="backToTop" class="btn-back-to-top"> Ir Arriba  &#9650;	</button>

<footer class="footer-bg text-white pt-5 pb-4">

    <div class="container">
        <div class="row">
            <!-- Logo y Redes Sociales -->
            <div class="col-md-3">
                <h5 class="fw-bold">G4G - Game for Gamers</h5>
                <p>Tu tienda de videojuegos favorita.</p>
                <p>Sigamos conectados:</p>
                <div class="d-flex">
                    <a href="#" class="text-white me-3 social-icon"><i class="fab fa-facebook"></i></a>
                    <a href="#" class="text-white me-3 social-icon"><i class="fab fa-x-twitter"></i></a>
                    <a href="#" class="text-white me-3 social-icon"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="text-white me-3 social-icon"><i class="fab fa-tiktok"></i></a>
                    <a href="https://www.youtube.com/channel/UCfwX_LAEne_qKCF2WTyrAGA" class="text-white me-3 social-icon"><i class="fab fa-youtube"></i></a>
                </div>
            </div>

            <!-- Ayuda -->
            <div class="col-md-3">
                <h5 class="fw-bold">Ayuda</h5>
                <ul class="list-unstyled">
                    <li><a href="centro_ayuda.php" class="footer-link">Centro de ayuda</a></li>
                    <li><a href="contacto.php" class="footer-link">Contáctanos</a></li>
                    <li><a href="envios_devoluciones.php" class="footer-link">Envíos y devoluciones</a></li>
                </ul>
            </div>

            <!-- Nosotros -->
            <div class="col-md-3">
                <h5 class="fw-bold">Nosotros</h5>
                <ul class="list-unstyled">
                    <li><a href="quienes_somos.php" class="footer-link">Quiénes somos</a></li>
                    <li><a href="trabaja_con_nosotros.php" class="footer-link">Trabaja con nosotros</a></li>
                    <li><a href="blog.php" class="footer-link">Blog</a></li>
                </ul>
            </div>

            <!-- Descarga la app -->
            <div class="col-md-3">
                <h5 class="fw-bold">Descarga nuestra app</h5>
                <a href="#" class="d-block mb-2"><img src="img_products/descargaplay.webp" alt="App Store" class="store-btn"></a>
                <a href="#"><img src="img_products/appstore.png" alt="Google Play" class="store-btn"></a>
            </div>
        </div>

        <!-- Derechos y enlaces legales -->
        <div class="text-center mt-4 border-top border-light pt-3">
            <p class="mb-2">&copy; 2025 G4G - Game for Gamers. Todos los derechos reservados.</p>
            <a href="politicas.php" class="footer-link">Política de Privacidad</a> | 
            <a href="terminos_uso.php" class="footer-link">Términos de Uso</a> | 
            <a href="politica_cokies.php" class="footer-link">Política de Cookies</a>
        </div>

        <!-- Botón "Ir Arriba" de ancho completo -->
    </div>
</footer>

<!-- Agrega Bootstrap y FontAwesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>





    /* Imagen de fondo con efecto oscuro */
    .footer-bg {
        background: url('img_products/fondonegro.jpg') no-repeat center center;
        background-size: cover;
        position: relative;
            z-index: 1000; /* Asegura que esté sobre otros elementos */

    }

    /* Capa oscura para mejorar legibilidad */
    .footer-bg::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.7);
    }

    /* Asegurar que el contenido se vea sobre la capa oscura */
    .footer-bg .container {
        position: relative;
    z-index: 1000; /* Asegura que esté sobre otros elementos */
    }

    /* Estilos de iconos sociales */
    .social-icon {
        font-size: 20px;
        transition: transform 0.2s, color 0.2s;
    }

    .social-icon:hover {
        transform: scale(1.2);
        color: #ffcc00;
    }

    /* Estilos de enlaces */
    .footer-link {
        color: rgba(255, 255, 255, 0.8);
        text-decoration: none;
        transition: color 0.3s;
    }

    .footer-link:hover {
        color: #ffcc00;
        text-decoration: underline;
    }

    /* Botones de tienda */
    .store-btn {
        width: 130px;
        transition: transform 0.2s;
        border-radius: 5px;
    }

    .store-btn:hover {
        transform: scale(1.05);
    }

    /* Botón "Ir Arriba" de ancho completo */
    .btn-back-to-top {
        display: block;
        width: 100%;
        background: #5955DD;
        color: #000;
        font-size: 18px;
        font-weight: bold;
        padding: 12px;
        border: none;
        cursor: pointer;
        transition: background 0.3s, color 0.3s;
    }

    .btn-back-to-top:hover {
        background:rgb(133, 130, 211);
        color: #fff;
    }
</style>

<script>
    // Desplazamiento suave al hacer clic en "Ir Arriba"
    document.getElementById("backToTop").addEventListener("click", function () {
        window.scrollTo({
            top: 0,
            behavior: "smooth"
        });
    });
</script>




</html>
