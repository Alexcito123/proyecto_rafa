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
    <link rel="stylesheet" href="Css/categorias.css">

    <style>
        /* Reset some basic styling */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f8f8f8;
        }

        /* Header styling */
        header {
            background-color: #5955DD;
            padding: 10px 20px;
        }

        .header-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo {
            font-size: 24px;
            color: #333;
        }

        .logo span {
            color: white;
        }

        .search-bar {
            width: 100%;
            max-width: 300px;
            padding: 8px;
            border-radius: 5px;
            border: 1px solid #ddd;
        }

        /* Barra de navegación de escritorio */
        .nav-links-desktop {
            display: flex;
            justify-content: center;
            gap: 20px;
            padding: 10px 0;
            background-color: #FFA500;
        }

        .nav-links-desktop a {
            color: #333;
            text-decoration: none;
            font-size: 16px;
            font-weight: bold;
        }

        .nav-links-desktop a:hover {
            text-decoration: underline;
        }

        /* Barra de navegación móvil */
        .nav-links-mobile {
            display: none;
        }

        /* Mobile-specific adjustments */
        @media (max-width: 780px) {
            .header-container {
                flex-direction: column;
                gap: 10px;
            }

            .nav-links-desktop {
                display: none;
            }

            .nav-links-mobile {
                display: flex;
                justify-content: space-around;
                align-items: center;
                background-color: #5955DD;
                padding: 10px 0;
                position: fixed;
                bottom: 0;
                width: 100%;
                box-shadow: 0 -2px 5px rgba(0, 0, 0, 0.1);
            }

            .nav-links-mobile .nav-item {
                display: flex;
                flex-direction: column;
                align-items: center;
                color: white;
                text-decoration: none;
                font-size: 12px;
            }

            .nav-links-mobile .nav-item i {
                font-size: 20px;
                margin-bottom: 5px;
            }

            .nav-links-mobile .nav-item:hover {
                color: #fff5e6;
            }
        }

        /* Categorías */
        .categories {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            gap: 15px;
            padding: 15px 0;
            font-family: Impact, Haettenschweiler, 'Arial Narrow Bold', sans-serif;
        }

        .category {
            flex: 1 0 calc(50% - 20px);
            max-width: 150px;
            text-align: center;
        }

        .category img {
            width: 100%;
            height: auto;
            display: block;
            margin: 0 auto 10px;
        }

        @media (max-width: 780px) {
            #imagenesxd {
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
                gap: 10px;
                padding: 10px;
            }

            .category {
                flex: 1 0 45%;
                max-width: 120px;
            }
        }

        /* General styles */
        .search-form {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
        }

        .search-bar {
            padding: 8px;
            margin-right: 10px;
            width: 100%;
            max-width: 300px;
        }

        .search-button {
            background-color: #007bff;
            color: white;
            padding: 8px 16px;
            border: none;
            cursor: pointer;
        }

        .search-button i {
            margin-right: 5px;
        }

        .search-button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="header-container">
            <h1 class="logo">G4G<span>Shop</span></h1>
            <form method="GET" action="index.php" class="search-form">
                <input type="text" name="search" placeholder="Buscar productos" class="search-bar" value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
                <button type="submit" class="search-button">
                    <i class="fas fa-search"></i> Buscar
                </button>
            </form>
        </div>
    </header>

    <!-- Categorías -->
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
                    $categoria
                </a>
            </div>";
        }
        ?>
    </section>

   
    <!-- Barra de navegación móvil -->
    <nav class="nav-links-mobile">
        <?php
        if (isset($_SESSION["UsuarioID"])) {
            if ($_SESSION['Correo'] == 'max1@outlook.com') {
                echo "<a href='panel_admin.php' class='nav-item'>
                    <i class='fas fa-cogs'></i>
                    <span> ADMIN </span>
                </a>";
            }
            echo "
            <a href='perfil.php' class='nav-item'>
                <i class='fas fa-user'></i>
                <span>" . $_SESSION["PrimerNombre"] . "</span>
            </a>";
        } else {
            echo "
            <a href='registro.php' class='nav-item'>
                <i class='fas fa-user-plus'></i>
                <span>Crear</span>
            </a>
            <a href='login.php' class='nav-item'>
                <i class='fas fa-sign-in-alt'></i>
                <span>Ingresar</span>
            </a>";
        }
        ?>

        <a href="index.php" class="nav-item">
            <i class="fas fa-home"></i>
            <span>Inicio</span>
        </a>
        <a href="carrito_compras.php" class="nav-item">
            <i class="fas fa-shopping-cart"></i>
            <span>Carrito</span>
        </a>
        <a href="categorias.php" class="nav-item">
            <i class="fas fa-bars"></i>
            <span>Categorías</span>
        </a>
    </nav>
    <p style="margin-top: 100px;"></p>

</body>



<br><br><br><br><br>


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
