<?php
session_start();
include_once "conexion.php";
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
    <title>Inventario</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="cssBoot/bootstrap.min.css">
    <script src="js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="Css/anadir_inventario.css">
</head>
<body>

    <!-- Barra de navegación de escritorio -->
    <?php include "navbar.php"; ?>

   

<!-- Sidebar -->
<div class="col-md-4">
    <div class="card text-center shadow-sm p-3 mb-4 bg-white rounded">
        <div class="card-body">
            <h5 class="card-title text-primary">Añadir Inventario</h5>
            <img src="img_products/logo.png" alt="Agregar producto" class="img-fluid mb-3" style="max-width: 100px;">
            <button class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#addProductModal">Añadir Producto</button>
        </div>
    </div>
</div>

<?php include_once "procesos/mostrar_inventario.php"; ?>

<!-- Modal para agregar producto -->
<div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="addProductModalLabel">Agregar Nuevo Producto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <form action="procesos/agregar_producto.php" method="POST" enctype="multipart/form-data">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="productName" class="form-label">Nombre del Producto</label>
                            <input type="text" class="form-control" id="productName" name="nombre" required>
                        </div>
                        <div class="col-md-6">
                            <label for="productPrice" class="form-label">Precio ($)</label>
                            <input type="number" class="form-control" id="productPrice" name="precio" step="0.01" required>
                        </div>
                        <div class="col-md-6">
                            <label for="productCategory" class="form-label">Categoría</label>
                            <select id="productCategory" class="form-select" name="categoria" required>
                                <option value="" selected>Seleccione una categoría</option>
                                <option value="CONSOLAS">Consolas</option>
                                <option value="ACCESORIOS">Accesorios</option>
                                <option value="VIDEOJUEGOS">Videojuegos</option>
                                <option value="CONTROLES">Controles</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="productStock" class="form-label">Cantidad en Inventario</label>
                            <input type="number" class="form-control" id="productStock" name="stock" required>
                        </div>
                        <div class="col-12">
                            <label for="productImage" class="form-label">Imagen del Producto</label>
                            <input type="file" class="form-control" id="productImage" name="imagenURL" required>
                        </div>
                        <div class="col-12">
                            <label for="productDescription" class="form-label">Descripción</label>
                            <textarea class="form-control" id="productDescription" name="descripcion" rows="3" required></textarea>
                        </div>
                    </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary">Agregar Producto</button>
            </div>
            </form>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

<style>
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f4f6f9;
    }

    .card {
        border: none;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
    }

    .modal-content {
        border-radius: 8px;
    }

    .form-label {
        font-weight: bold;
    }

    .btn-primary {
        background-color: #007bff;
        border: none;
    }

    .btn-primary:hover {
        background-color: #0056b3;
    }
</style>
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
