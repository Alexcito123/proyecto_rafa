<?php
// Iniciar la sesión
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog - Game For Gamers (G4G)</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="Css/inicio_pri.css">
    <link rel="stylesheet" href="Css/categorias.css">
</head>

<style>
/* Asegura que no haya desbordamientos inesperados */
*,
*::before,
*::after {
    box-sizing: border-box;
}

/* Asegura que el body no se desborde */
body {
    font-family: 'Arial', sans-serif;
    overflow-x: hidden; /* Evitar desbordamiento horizontal */
}

/* Estilo para la imagen del header */
.hero {
    background: linear-gradient(to right, #ff7e5f, #feb47b);
    color: white;
    padding: 60px 0;
    text-align: center;
    overflow: hidden; /* Evita que el contenido del header se desborde */
}

.blog-card {
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease-in-out;
    overflow: hidden; /* Evitar que el contenido se desborde */
}

.blog-card:hover {
    transform: scale(1.05);
}

/* Asegura que las imágenes dentro de las tarjetas mantengan su proporción */
.card-img-top {
    width: 100%;
    height: auto;
    object-fit: cover; /* Mantiene la proporción de la imagen sin distorsión */
    max-height: 200px; /* Puedes ajustar la altura máxima según tu preferencia */
    overflow: hidden; /* Previene cualquier desbordamiento de la imagen */
}

/* Asegura que todas las tarjetas tengan el mismo alto */
.blog-card {
    display: flex;
    flex-direction: column;
    height: 100%;
    overflow: hidden; /* Asegura que no haya desbordamiento en las tarjetas */
}

/* Asegura que el contenido de la tarjeta se ajuste bien */
.card-body {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    overflow: hidden; /* Evita que el contenido de la tarjeta se desborde */
}

/* Ajustes de margen y paddings para que las tarjetas no se desborden */
.container {
    margin-top: 40px;
    overflow: hidden; /* Previene cualquier desbordamiento en los contenedores */
}

/* Sección de Categorías */
section.container.mt-5 {
    overflow: hidden; /* Evitar desbordamiento */
}

/* Texto adicional en los botones de categoría */
.btn-outline-secondary {
    white-space: nowrap; /* Asegura que el texto de los botones no se desborde */
    overflow: hidden;
    text-overflow: ellipsis; /* Asegura que el texto largo se recorte */
}

/* Asegura que las tarjetas no tengan desbordamiento */
.card {
    overflow: hidden;
}

</style>

<!-- Barra de navegación de escritorio -->
<?php include "navbar.php"; ?>

<body>

<header class="hero">
    <div class="container">
        <h1>Bienvenido al Blog de Game For Gamers (G4G)</h1>
        <p>Descubre las últimas noticias, tendencias y consejos del mundo gamer. Prepárate para conocer todo lo que necesitas saber para mejorar tu experiencia en el universo de los videojuegos.</p>
    </div>
</header>

<section class="container mt-5">
    <div class="row">
        <div class="col-md-4">
            <div class="card blog-card">
                <img src="img_products/mercado.webp" class="card-img-top" alt="Artículo 1">
                <div class="card-body">
                    <h5 class="card-title">Innovación en el Mercado</h5>
                    <p class="card-text">Cómo la innovación impulsa el crecimiento empresarial en la industria gamer. El mercado de videojuegos está en constante evolución y las innovaciones tecnológicas desempeñan un papel crucial en su expansión. Conoce las tendencias más recientes y cómo los desarrolladores están dando forma al futuro del gaming.</p>
                    <a href="articulo1.php" class="btn btn-primary">Leer más</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card blog-card">
                <img src="img_products/tendencia.webp" class="card-img-top" alt="Artículo 2">
                <div class="card-body">
                    <h5 class="card-title">Tendencias Digitales</h5>
                    <p class="card-text">Exploramos las tecnologías clave en el mundo empresarial gamer. Desde la realidad aumentada hasta la inteligencia artificial, las tecnologías emergentes están transformando la forma en que jugamos y las empresas interactúan con los usuarios. Te damos un vistazo al futuro de los videojuegos.</p>
                    <a href="articulo2.php" class="btn btn-primary">Leer más</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card blog-card">
                <img src="img_products/clave.jpg" class="card-img-top" alt="Artículo 3">
                <div class="card-body">
                    <h5 class="card-title">Claves del Emprendimiento</h5>
                    <p class="card-text">Consejos esenciales para lanzar tu negocio con éxito en la industria del gaming. Emprender en el mundo de los videojuegos no es fácil, pero con las estrategias correctas, puedes convertirte en un líder en este campo. Descubre las mejores prácticas para construir una marca que los gamers adoren.</p>
                    <a href="articulo3.php" class="btn btn-primary">Leer más</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container mt-5">
    <h2 class="text-center">Categorías</h2>
    <div class="row text-center mt-3">
        <div class="col-md-3">
            <a href="#" class="btn btn-outline-secondary">Negocios</a>
            <p class="text-muted">Entérate de las últimas novedades sobre cómo las empresas están adaptándose al mundo gamer y cómo puedes empezar tu propio negocio en este sector.</p>
        </div>
        <div class="col-md-3">
            <a href="#" class="btn btn-outline-secondary">Tecnología</a>
            <p class="text-muted">La tecnología es el motor que impulsa la evolución de los videojuegos. Aquí exploramos las herramientas y plataformas que están cambiando la industria.</p>
        </div>
        <div class="col-md-3">
            <a href="#" class="btn btn-outline-secondary">Emprendimiento</a>
            <p class="text-muted">Si eres un emprendedor o estás pensando en crear un proyecto gamer, esta categoría es para ti. Consejos, entrevistas y más para ayudarte a iniciar tu camino.</p>
        </div>
        <div class="col-md-3">
            <a href="#" class="btn btn-outline-secondary">Tendencias</a>
            <p class="text-muted">Mantente al día con las últimas tendencias que están marcando la pauta en el mundo del gaming, desde nuevos lanzamientos hasta cambios en el mercado.</p>
        </div>
    </div>
</section>

<!-- Información sobre la empresa -->
<section class="container mt-5">
    <h3 class="text-center">Sobre Game For Gamers (G4G)</h3>
    <p class="text-center">
        Game For Gamers (G4G) es una empresa líder en el mundo del gaming, proporcionando a los jugadores una amplia gama de productos, servicios y contenido exclusivo para mejorar su experiencia en el universo digital. Nos apasiona la tecnología, los videojuegos y todo lo relacionado con la cultura gamer.
    </p>
    <p class="text-center">
        En G4G, creemos en la importancia de mantener una comunidad vibrante y en constante crecimiento. Nos enfocamos en crear contenido relevante y de calidad para que todos los amantes del gaming, desde los jugadores casuales hasta los más profesionales, encuentren en nuestro blog información útil, innovadora y entretenida. Además, apoyamos a las nuevas empresas del sector gamer para que puedan sobresalir en un mercado tan competitivo.
    </p>
</section>

<br><br><br><br><br>

<?php include "footer.php"; ?>

</body>
</html>

