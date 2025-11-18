<?php
session_start();
include "conexion.php";
include "procesos/select_datos_usuario.php";

if (!isset($_SESSION["UsuarioID"])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil - Game Shop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="icon" href="favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="Css/inicio_pri.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

     

        .container {
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
        }

        .profile-header {
    text-align: center;
    padding-bottom: 40px;
    border-bottom: 3px solid #ddd;
    margin-bottom: 30px;
}

        .profile-header h2 {
            color: #333;
        }

        .profile-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        @media (min-width: 768px) {
            .profile-options {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        .option-card {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            text-align: center;
            cursor: pointer;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .option-card:hover {
            background-color: #f0f0f0;
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .option-card i {
            font-size: 30px;
            color: #5955DD;
            margin-bottom: 10px;
        }

        .option-card h3 {
            font-size: 18px;
            color: #333;
        }

        .option-card p {
            font-size: 14px;
            color: #666;
            margin-top: 5px;
        }

        /* Botón de Cerrar Sesión */
        .logout-button {
    position: absolute;
    top: 30px;
    right: 20px;
    background-color: #ff4d4d;
    color: white;
    padding: 10px 15px;
    border-radius: 5px;
    cursor: pointer;
    transition: background 0.3s ease;
}
        .logout-button:hover {
            background-color: #d63333;
        }

        /* Modo Oscuro */
        .dark-mode {
            background-color: #1e1e1e;
            color: white;
        }

        .dark-mode .option-card {
            background-color: #333;
            color: white;
        }

        .dark-mode .option-card:hover {
            background-color: #444;
        }

        .dark-mode-toggle {
            position: absolute;
            top: 20px;
            left: 20px;
            background: none;
            border: none;
            font-size: 20px;
            cursor: pointer;
        }

        .dark-mode-toggle i {
            color: #333;
        }

        .dark-mode .dark-mode-toggle i {
            color: white;
        }

    </style>
</head>




<body>
    <!-- Barra de navegación de escritorio -->
    <?php include "navbar.php"; ?>


    


<body>

<br>
    <div class="container">
        <!-- Botón de Cerrar Sesión -->
        <div class="logout-button" onclick="cerrarSesion()">
            <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
        </div>


<script>
    function cerrarSesion() {
        window.location.href = 'procesos/cerrar_sesion.php';
    }
</script>


        <!-- Botón de Modo Oscuro -->
        <button class="dark-mode-toggle" onclick="toggleDarkMode()">
            <i class="fas fa-moon"></i>
        </button>

       <!-- Sección de Perfil -->
       <div class="profile-header">
            <h2>Bienvenido, <span id="user-name"> 
            <?php echo isset($_SESSION["PrimerNombre"]) ? $_SESSION["PrimerNombre"] : "Usuario"; ?>

            </span></h2>
<br>
        </div>

        <!-- Opciones del Perfil -->
        <div class="profile-options">
            <div class="option-card" onclick="location.href='informacion.php'">
                <i class="fas fa-user"></i>
                <h3>Tu información</h3>
                <p>Administra y actualiza tus datos personales, nombre, correo y más.</p>
            </div>
            <div class="option-card" onclick="location.href='seguridad.php'">
                <i class="fas fa-lock"></i>
                <h3>Seguridad</h3>
                <p>Cambia tu contraseña y ajusta la configuración de seguridad de tu cuenta.</p>
            </div>
            <div class="option-card" onclick="location.href='tarjetas.php'">
                <i class="fas fa-credit-card"></i>
                <h3>Tarjetas</h3>
                <p>Administra tus métodos de pago y agrega o elimina tarjetas de crédito/débito.</p>
            </div>
            <div class="option-card" onclick="location.href='direcciones.php'">
                <i class="fas fa-map-marker-alt"></i>
                <h3>Direcciones</h3>
                <p>Gestiona tus direcciones de envío para recibir tus pedidos sin problemas.</p>
            </div>
            <div class="option-card" onclick="location.href='mis_pedidos.php'">
                <i class="fas fa-box"></i>
                <h3>Mis Pedidos</h3>
                <p>Consulta el estado de tus compras y revisa el historial de pedidos.</p>
            </div>
            <div class="option-card" onclick="location.href='soporte_usuario.php'">
                <i class="fas fa-headset"></i>
                <h3>Soporte Técnico</h3>
                <p>Contacta con el soporte técnico para resolver dudas o problemas.</p>
            </div>
        </div>
    </div>

    <br><br><br><br>

    <script>
        // Función para alternar el modo oscuro
        function toggleDarkMode() {
            document.body.classList.toggle("dark-mode");
            localStorage.setItem("darkMode", document.body.classList.contains("dark-mode") ? "enabled" : "disabled");
        }

        // Guardar la preferencia de modo oscuro en localStorage
        window.onload = function() {
            if (localStorage.getItem("darkMode") === "enabled") {
                document.body.classList.add("dark-mode");
            }

        
        };
    </script>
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
