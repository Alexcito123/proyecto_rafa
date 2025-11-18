<?php
// Iniciar la sesión
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sitio Web Game for Gamers</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="Css/inicio_pri.css">
    <link rel="stylesheet" href="Css/categorias.css">
    <style>
        * {
            padding: 0;
            margin: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            color: #333;
        }

        html {
            scroll-behavior: smooth;
        }

        .head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 60px;
            background-color: #171717;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 100;
            padding: 0 30px;
        }

        .logo a {
            color: #fff;
            font-size: 20px;
            text-decoration: none;
            text-transform: uppercase;
        }

        .navbar {
            display: flex;
        }

        .navbar a {
            padding: 20px;
            color: #fff;
            font-size: 18px;
            text-decoration: none;
            text-transform: uppercase;
        }

        .navbar a:hover {
            background-color: #333;
        }

        .header {
            background-image: url('img/2.webp');
            background-size: cover;
            background-position: center;
            color: #fff;
            text-align: center;
            padding: 150px 0;
            box-shadow: inset 0 0 200px rgba(0,0,0,0.5);
        }

        .header h1 {
            font-size: 3rem;
            margin-bottom: 20px;
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.5);
        }

        .header p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.5);
        }

        .btn {
            padding: 10px 30px;
            background-color: #9c27b0;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            margin: 10px;
            font-size: 16px;
            transition: background-color 0.3s, transform 0.3s;
        }

        .btn:hover {
            background-color: #7b1fa2;
            transform: translateY(-5px);
        }

        .content {
            padding: 60px 15px;
            text-align: center;
        }

        .about-section {
            background-color: #fff;
            padding: 80px 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            margin-bottom: 40px;
        }

        .about-section h2 {
            font-size: 2.8rem;
            margin-bottom: 30px;
            text-align: center;
            color: #171717;
        }

        .about-section p {
            font-size: 1.1rem;
            line-height: 1.8;
            max-width: 900px;
            margin: 0 auto;
            color: #555;
        }

        .values-section {
            background-color: #f1f1f1;
            padding: 60px 15px;
            margin-bottom: 40px;
        }

        .values-section h3 {
            font-size: 2.5rem;
            margin-bottom: 40px;
            text-align: center;
        }

        .values-box {
            background-color: #fff;
            border-radius: 10px;
            padding: 40px;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .values-box:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
        }

        .values-box i {
            font-size: 3rem;
            color: #ffcc00;
            margin-bottom: 25px;
        }

        .values-box h4 {
            font-size: 1.8rem;
            margin-bottom: 15px;
        }

        .values-box p {
            font-size: 1.1rem;
            color: #777;
        }

        .portfolio {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
            margin-bottom: 40px;
        }

        .portfolio-item {
            width: 300px;
            text-align: center;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .portfolio-item:hover {
            transform: scale(1.05);
        }

        .portfolio-item img {
            width: 100%;
            height: auto;
        }

        .portfolio-item h3 {
            margin-top: 10px;
            font-size: 1.2rem;
            color: #9c27b0;
        }

        .contact {
            background-color: #171717;
            color: #fff;
            padding: 40px 0;
        }

        .contact img {
            width: 100%;
            max-width: 500px;
            margin: 20px 0;
            border-radius: 8px;
        }

        @media (max-width: 767px) {
            .header h1 {
                font-size: 2.5rem;
            }

            .header p {
                font-size: 1rem;
            }

            .about-section h2 {
                font-size: 2.2rem;
            }

            .values-section h3 {
                font-size: 2rem;
            }

            .values-box {
                padding: 30px;
            }

            .values-box i {
                font-size: 2.5rem;
            }

            .values-box h4 {
                font-size: 1.5rem;
            }

            .values-box p {
                font-size: 1rem;
            }

            .portfolio-item {
                width: 100%;
            }
        }
    </style>
</head>


<body>
    <!-- Barra de navegación de escritorio -->

    <?php include "navbar.php"; ?>

    

<body>

    <!-- Sección de Inicio -->
    <header class="header" id="inicio">
        <h1>Bienvenidos a Game for Gamers</h1>
        <p>Descubre lo mejor en productos y soluciones para gamers. Tu experiencia gaming comienza aquí.</p>
        <a href="#productos" class="btn">Nuestros Servicios</a>
        <a href="#contacto" class="btn">Contáctanos</a>
    </header>

    <!-- Sección Quiénes Somos -->
    <section class="about-section" id="nosotros">
        <h2>Sobre Game for Gamers (G4G)</h2>
        <p>En Game for Gamers, somos apasionados de los videojuegos y la tecnología. Nos dedicamos a ofrecer los mejores productos para gamers, desde periféricos de última generación hasta las consolas y PCs más potentes.</p>
        <p>Somos un equipo comprometido con la excelencia y la innovación, siempre buscando ofrecer a nuestros clientes la mejor experiencia de compra y soporte.</p>
    </section>

    <!-- Sección de Valores -->
    <section class="values-section" id="productos">
        <h3>Nuestros Valores</h3>
        <div class="row">
            <div class="col-md-4">
                <div class="values-box">
                    <i class="fas fa-trophy"></i>
                    <h4>Excelencia</h4>
                    <p>Nos esforzamos por ofrecer productos de la más alta calidad.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="values-box">
                    <i class="fas fa-users"></i>
                    <h4>Comunidad</h4>
                    <p>Fomentamos un ambiente inclusivo donde los gamers mejoran juntos.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="values-box">
                    <i class="fas fa-bolt"></i>
                    <h4>Innovación</h4>
                    <p>Estamos a la vanguardia en productos innovadores para gamers exigentes.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Sección Portafolio -->
    <section class="portfolio" id="portafolio">
        <div class="portfolio-item">
            <img src="img/1.jpg" alt="Producto 1">
            <h3>Producto 1</h3>
        </div>
        <div class="portfolio-item">
            <img src="img/2.jpg" alt="Producto 2">
            <h3>Producto 2</h3>
        </div>
        <div class="portfolio-item">
            <img src="img/3.jpg" alt="Producto 3">
            <h3>Producto 3</h3>
        </div>
    </section>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>

<br><br><br>

    <?php include "footer.php"; ?>



</html>
