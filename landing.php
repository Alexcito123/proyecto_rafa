<?php
session_start();

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>G4G - Game For Gamers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="Css/inicio_pri.css">
    <link rel="stylesheet" href="Css/categorias.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="cssBoot/bootstrap.min.css">
    <style>
:root {
    --color-fondo: #ffffff;
    --color-texto: #212529;
    --color-primario: #ff4500;
    --color-secundario: #f8f9fa;
    --color-hover: #e03e00;
    --color-borde: #ddd;
    --transicion: 0.3s ease-in-out;
    --sombra: 0 4px 12px rgba(0, 0, 0, 0.15);
    --sombra-hover: 0 6px 16px rgba(0, 0, 0, 0.2);
}

body {
    background-color: var(--color-fondo);
    color: var(--color-texto);
    font-family: 'Arial', sans-serif;
    margin: 0;
    padding: 0;
    line-height: 1.6;
}

.navbar {
    background-color: var(--color-secundario);
    box-shadow: var(--sombra);
    padding: 15px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 2px solid var(--color-borde);
}

.btn-primario {
    background-color: var(--color-primario);
    border: none;
    transition: var(--transicion);
    color: white;
    padding: 12px 24px;
    border-radius: 30px;
    font-weight: bold;
    cursor: pointer;
    box-shadow: var(--sombra);
}

.btn-primario:hover {
    background-color: var(--color-hover);
    transform: translateY(-2px);
    box-shadow: var(--sombra-hover);
}

.category-card {
    transition: var(--transicion);
    border-radius: 15px;
    overflow: hidden;
    background: var(--color-secundario);
    box-shadow: var(--sombra);
    padding: 20px;
    text-align: center;
    border: 1px solid var(--color-borde);
}

.category-card img {
    border-radius: 10px;
    width: 100%;
    height: auto;
    transition: var(--transicion);
}

.category-card:hover {
    transform: scale(1.08);
    box-shadow: var(--sombra-hover);
}



.review-card, .blog-card {
    box-shadow: var(--sombra);
    border-radius: 10px;
    padding: 20px;
    background: var(--color-secundario);
    transition: var(--transicion);
    border: 1px solid var(--color-borde);
}

.review-card:hover, .blog-card:hover {
    box-shadow: var(--sombra-hover);
    transform: translateY(-5px);
}

/* El carrusel ocupa todo el ancho */
.carousel {
    width: 100vw; /* Ancho completo de la pantalla */
    max-width: 100%;
    margin: 0 auto;
}

/* Ajustar imágenes y videos sin deformarse */
.carousel-item img,
.carousel-item video {
    width: 100%;
    height: 80vh; /* Altura adaptable */
    object-fit: cover; /* Recorta sin deformar */
}

/* Personalización de los botones de navegación */
.carousel-control-prev, .carousel-control-next {
    width: 5%;
}

.carousel-control-prev-icon, 
.carousel-control-next-icon {
    background-color: rgba(0, 0, 0, 0.5);
    border-radius: 50%;
    padding: 10px;
}

/* Cambia color de botones al pasar el mouse */
.carousel-control-prev:hover .carousel-control-prev-icon,
.carousel-control-next:hover .carousel-control-next-icon {
    background-color: var(--color-primario);
}

/* Indicadores personalizados */
.carousel-indicators [data-bs-target] {
    background-color: var(--color-primario);
    width: 12px;
    height: 12px;
    border-radius: 50%;
    opacity: 0.7;
}

.carousel-indicators .active {
    opacity: 1;
    transform: scale(1.2);
}

/* 🎯 RESPONSIVIDAD */
@media (max-width: 1024px) {
    .carousel-item img,
    .carousel-item video {
        height: 60vh; /* Reduce la altura en tablets */
    }
}

@media (max-width: 768px) {
    .carousel-item img,
    .carousel-item video {
        height: 50vh; /* Reduce más en móviles */
    }
    
    .carousel-control-prev, .carousel-control-next {
        width: 8%; /* Hace los botones más grandes en móviles */
    }
}

@media (max-width: 480px) {
    .carousel-item img,
    .carousel-item video {
        height: 40vh; /* Menos altura en pantallas muy pequeñas */
    }

    .carousel-control-prev, .carousel-control-next {
        width: 10%;
    }
}


.btn-primario {
    background-color: #007bff; /* Color de fondo azul */
    color: white; /* Color de texto blanco */
    padding: 10px 20px; /* Espaciado interno */
    border: none; /* Sin borde */
    border-radius: 5px; /* Bordes redondeados */
    font-size: 16px; /* Tamaño de fuente */
    font-weight: bold; /* Texto en negrita */
    text-align: center; /* Centrado del texto */
    cursor: pointer; /* Cambio de cursor a puntero */
    transition: background-color 0.3s, transform 0.2s; /* Transición suave */
}

.btn-primario:hover {
    background-color: #0056b3; /* Color de fondo cuando el mouse pasa sobre el botón */
    transform: scale(1.05); /* Efecto de aumentar tamaño */
}

.btn-primario:active {
    background-color: #004085; /* Color de fondo cuando se hace clic */
    transform: scale(0.98); /* Efecto de reducción cuando se hace clic */
}


    </style>
</head>
<body>
  

     
  <!-- Barra de navegación de escritorio -->
    <?php include "navbar.php"; ?>


    
<div id="carouselExample" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
        <div class="carousel-item active">
            <video class="d-block w-100" autoplay loop muted>
                <source src="img_products/video3.mp4" type="video/mp4">
                Tu navegador no soporta el video.
            </video>
        </div>
        <div class="carousel-item">
            <video class="d-block w-100" autoplay loop muted>
                <source src="img_products/video2.mp4" type="video/mp4">
                Tu navegador no soporta el video.
            </video>
        </div>
        <div class="carousel-item">
            <video class="d-block w-100" autoplay loop muted>
                <source src="img_products/video.mp4" type="video/mp4">
                Tu navegador no soporta el video.
            </video>
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>


<?php
    $categorias = [
        "Videojuegos" => "img_products/4.jpg",
        "Xbox" => "img_products/2.jpg",
        "Nitendo" => "img_products/1.jpg"
    ];
    $activeCategory = isset($_GET['search']) ? $_GET['search'] : '';
?>

<div class="container mt-5">
    <h2 class="text-center mb-4">Categorías Populares</h2>
    <div class="row">
        <?php foreach ($categorias as $categoria => $imagen): ?>
            <?php $isActive = ($categoria === $activeCategory) ? "active" : ""; ?>
            <div class="col-md-4">
                <div class="category-card <?php echo $isActive; ?>">
                    <a href="index.php?search=<?php echo urlencode($categoria); ?>">
                        <img src="<?php echo $imagen; ?>" class="img-fluid" alt="<?php echo $categoria; ?>">
                        <h5 class="mt-3"> <?php echo $categoria; ?> </h5>
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
    <br>

<h2 style="text-align: center;">Suscripciones</h2>


<div class="subs-container">
    <div class="subs-card">
        <h3 class="subs-title">Paquete Básico</h3>
        <p class="subs-price">Gratis</p>
        <ul class="subs-list">
            <li>✔ Acceso a ofertas de hasta 10% de descuento</li>
            <li>✔ Noticias y novedades exclusivas</li>
        </ul>
        <br><br><br>
        <button class="subs-btn" onclick="openModal('Paquete Básico', '10%')">Suscribirse</button>
    </div>

    <div class="subs-card">
        <h3 class="subs-title">Paquete Avanzado</h3>
        <p class="subs-price">$160/mes</p>
        <ul class="subs-list">
            <li>✔ Acceso a ofertas de hasta 20% de descuento</li>
            <li>✔ Envío gratis en pedidos seleccionados</li>
            <li>✔ Noticias y novedades exclusivas</li>
        </ul><br>
        <button class="subs-btn" onclick="openModal('Paquete Avanzado', '20%')">Suscribirse</button>
    </div>

    <div class="subs-card">
        <h3 class="subs-title">Paquete Premium</h3>
        <p class="subs-price">$487/mes</p>
        <ul class="subs-list">
            <li>✔ Acceso a ofertas de hasta 30% de descuento</li>
            <li>✔ Envío gratis en todos los pedidos</li>
            <li>✔ Acceso anticipado a preventas</li>
            <li>✔ Noticias y novedades exclusivas</li>
        </ul>
        <button class="subs-btn" onclick="openModal('Paquete Premium', '30%')">Suscribirse</button>
    </div>
</div>

<!-- Modal de confirmación -->
<div id="modal" class="modal">
    <div class="modal-content">
        <span class="close-icon" onclick="closeModal()">&times;</span>
        <p id="modal-text"></p>
        <button class="confirm-btn" onclick="confirmPurchase()">Confirmar</button>
        <button class="cancel-btn" onclick="closeModal()">Cancelar</button>
    </div>
</div>

<!-- Modal de cupón -->
<div id="coupon-modal" class="modal">
    <div class="modal-content">
        <span class="close-icon" onclick="closeCouponModal()">&times;</span>
        <p id="coupon-text"></p>
        <button class="close-btn" onclick="closeCouponModal()">Cerrar</button>
    </div>
</div>

<style>
/* Contenedor de suscripciones */
.subs-container {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    justify-content: center;
    margin-top: 20px;
    padding: 20px;
}

.subs-card {
    background: #1e293b;
    color: #f8fafc;
    padding: 20px;
    border-radius: 12px;
    width: 100%;
    max-width: 320px;
    text-align: center;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    transition: transform 0.3s ease-in-out;
}

.subs-card:hover {
    transform: scale(1.05);
}

.subs-title {
    font-size: 22px;
    font-weight: bold;
}

.subs-price {
    font-size: 20px;
    margin-bottom: 10px;
    color: #38bdf8;
}

/* Botones mejorados */
.subs-btn, .confirm-btn, .cancel-btn, .close-btn {
    background: linear-gradient(135deg, #4F46E5, #3B82F6);
    color: #fff;
    border: none;
    padding: 12px 20px;
    border-radius: 8px;
    cursor: pointer;
    width: 100%;
    font-size: 16px;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 1px;
    transition: all 0.3s ease-in-out;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
    position: relative;
    overflow: hidden;
}

/* Efecto de iluminación al pasar el mouse */
.subs-btn:hover, .confirm-btn:hover, .cancel-btn:hover, .close-btn:hover {
    background: linear-gradient(135deg, #6366F1, #2563EB);
    transform: scale(1.05);
    box-shadow: 0 6px 15px rgba(59, 130, 246, 0.6);
}

/* Efecto de glow */
.subs-btn::before, .confirm-btn::before, .cancel-btn::before, .close-btn::before {
    content: "";
    position: absolute;
    top: -5px;
    left: -5px;
    right: -5px;
    bottom: -5px;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.2) 10%, transparent 80%);
    opacity: 0;
    transition: opacity 0.3s ease-in-out;
}
/* Espaciado entre los botones */
.subs-btn, .confirm-btn, .cancel-btn, .close-btn {
    margin-top: 10px; /* Agrega espacio arriba de cada botón */
    margin-bottom: 10px; /* Espacio entre botones */
}


/* Glow aparece cuando se presiona */
.subs-btn:active::before, .confirm-btn:active::before, .cancel-btn:active::before, .close-btn:active::before {
    opacity: 1;
}

/* Estilos para el modal */
.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.6);
    display: flex;
    justify-content: center;
    align-items: center;
    opacity: 0;
    transform: scale(0.9);
    transition: opacity 0.3s ease, transform 0.3s ease;
}

.modal.show {
    display: flex;
    opacity: 1;
    transform: scale(1);
}

.modal-content {
    background: linear-gradient(135deg, #c1c7d1, #b3b1b9);
    padding: 25px;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
    max-width: 350px;
    color: white;
    position: relative;
    animation: fadeIn 0.3s ease-in-out;
}

/* Icono de cierre */
.close-icon {
    position: absolute;
    top: 10px;
    right: 15px;
    font-size: 20px;
    cursor: pointer;
    color: #f8fafc;
}

.close-icon:hover {
    color: #94a3b8;
}
</style>

<script>
let selectedPackage = "";
let selectedDiscount = "";

function openModal(packageName, discount) {
    selectedPackage = packageName;
    selectedDiscount = discount;
    document.getElementById('modal-text').innerText = `¿Confirmar compra de ${packageName}?`;
    
    let modal = document.getElementById('modal');
    modal.style.display = "flex";
    setTimeout(() => modal.classList.add('show'), 10);
}

function closeModal() {
    let modal = document.getElementById('modal');
    modal.classList.remove('show');
    setTimeout(() => modal.style.display = "none", 300);
}

function confirmPurchase() {
    closeModal();
    setTimeout(() => {
        document.getElementById('coupon-text').innerText = `Cupón: DESCUENTO${selectedDiscount.replace('%', '')}%`;
        let couponModal = document.getElementById('coupon-modal');
        couponModal.style.display = "flex";
        setTimeout(() => couponModal.classList.add('show'), 10);
    }, 300);
}

function closeCouponModal() {
    let couponModal = document.getElementById('coupon-modal');
    couponModal.classList.remove('show');
    setTimeout(() => couponModal.style.display = "none", 300);
}
</script>

    
    
    

    <div class="container mt-5">
        <h2 class="text-center mb-4">Últimas Noticias</h2>
        <div class="row">
            <div class="col-md-6">
                <div class="blog-card">
                    <h5>Nuevos Lanzamientos</h5>
                    <p>Descubre los juegos más esperados de este mes y prepárate para vivir nuevas aventuras.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="blog-card">
                    <h5>Actualizaciones y Ofertas</h5>
                    <p>No te pierdas nuestras promociones especiales y las últimas actualizaciones del mercado gamer.</p>
                </div>
            </div>
        </div>
    </div>


    <div class="container mt-5">
        <h2 class="text-center mb-4">Deja tu Reseña</h2>
        <form id="reseñaForm">
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre de Usuario</label>
                <input type="text" class="form-control" id="nombre" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Correo Electrónico</label>
                <input type="email" class="form-control" id="email" required>
            </div>
            <div class="mb-3">
                <label for="resena" class="form-label">Tu Reseña</label>
                <textarea class="form-control" id="resena" rows="3" required></textarea>
            </div>
            <button type="submit" class="btn custom-btn-rojo">Enviar Reseña</button>
        </form>
    </div>

    <!-- Contenedor para mostrar las reseñas -->
    <div class="container mt-5">
        <h2 class="text-center mb-4">Reseñas de Usuarios</h2>
        <div id="reseñasContenedor" class="row">
            <!-- Las reseñas se agregarán aquí dinámicamente -->
            <br>
        </div>
    </div>

<script>
    // Función para cargar las reseñas desde el servidor
    function cargarReseñas() {
        fetch('obtener_resenas.php') // Llamar al archivo PHP que obtiene las reseñas
            .then(response => response.json()) // Convertir la respuesta a JSON
            .then(data => {
                const reseñasContenedor = document.getElementById('reseñasContenedor');
                reseñasContenedor.innerHTML = ''; // Limpiar el contenedor antes de agregar nuevas reseñas

                // Recorrer las reseñas y agregarlas al contenedor
                data.forEach(reseña => {
                    const newReview = document.createElement('div');
                    newReview.classList.add('col-md-6');
                    newReview.innerHTML = `
                        <div class="review-card">
                            <p><strong>${reseña.nombre}:</strong> "${reseña.reseña}"</p>
                            <p><small>Correo: ${reseña.email}</small></p>
                        </div>
                    `;
                    // Agregar la nueva reseña al contenedor
                    reseñasContenedor.appendChild(newReview);
                });
            })
            .catch(error => {
                console.error('Error al cargar las reseñas:', error);
            });
    }

    // Llamar a la función cargarReseñas cuando la página se haya cargado
    window.onload = cargarReseñas;

    // Enviar la reseña al servidor
    const form = document.getElementById('reseñaForm');
    form.addEventListener('submit', function(event) {
        event.preventDefault(); // Evita que el formulario se envíe de forma tradicional

        // Obtener los valores de los campos
        const nombre = document.getElementById('nombre').value;
        const email = document.getElementById('email').value;
        const reseña = document.getElementById('resena').value;

        // Crear un objeto FormData para enviar los datos por POST
        const formData = new FormData();
        formData.append('nombre', nombre);
        formData.append('email', email);
        formData.append('reseña', reseña);

        // Enviar los datos con AJAX
        fetch('guardar_resena.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            console.log(data); // Mostrar la respuesta del servidor

            // Limpiar el formulario después de enviar la reseña
            form.reset();

            // Recargar las reseñas
            cargarReseñas();
        })
        .catch(error => {
            console.error('Error:', error);
        });
    });
</script>

    <br><br><br>

 



</body>

    <?php include "footer.php"; ?>

</html>
