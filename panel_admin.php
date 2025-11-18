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
    <title>Panel Admin - Game Shop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="Css/navbar.css">
</head>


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
<body>


<link rel="stylesheet" href="Css/inicio_pri.css">


<body>


    
  <!-- Barra de navegación de escritorio -->
<header>
    <div class="header-container">

<h1 class="logo">
  <a href="index.php" style="
    display: inline-flex;
    align-items: center;
    background: linear-gradient(145deg, #000000, #1A1A1A);
    color: #ffffff;
    border-radius: 12px;
    text-decoration: none;
    font-family: 'Bebas Neue', sans-serif;
    font-size: 24px; /* ↓ Reduje el tamaño de 32px a 24px */
    font-weight: bold;
    letter-spacing: 1.5px; /* ↓ Ajusté el espaciado para mejor proporción */
    padding: 4px 8px; /* ↓ Hice el botón más compacto */
    box-shadow: 4px 4px 10px rgba(0, 0, 0, 0.8), -4px -4px 10px rgba(255, 255, 255, 0.1);
    transition: all 0.3s ease-in-out;
  ">
    <span style="color: #ffffff; text-shadow: 0 0 5px #ffffff;">G4G</span>
    <span style="
      background: #ffffff;
      color: #000000;
      padding: 4px 8px; /* ↓ Ajusté el padding para que no se vea tan grande */
      margin-left: 8px; /* ↓ Un poco menos de separación */
      border-radius: 6px; /* ↓ Bordes más suaves */
      text-shadow: none;
      box-shadow: inset 2px 2px 5px rgba(0,0,0,0.2), inset -2px -2px 5px rgba(255,255,255,0.2);
    ">
      Shop
    </span>
  </a>
</h1>


        <!-- Formulario de búsqueda -->
        <form method="GET" action="index.php" class="search-form">
            <input type="text" name="search" placeholder="Buscar productos" class="search-bar" value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
            <button type="submit" class="search-button">
                <i class="fas fa-search"></i> Buscar
            </button>
        </form>
        <nav class="nav-links-desktop">
            <?php
            if (isset($_SESSION["UsuarioID"])) {
                if ($_SESSION['Correo'] == 'max1@outlook.com') {
                    echo "<a href='panel_admin.php' class='nav-link'><i class='fas fa-cogs'></i> Panel de administrador</a>";
                }
                echo "<a href='perfil.php'><i class='fas fa-user'></i> " . $_SESSION["PrimerNombre"] . "</a>";
                echo "<a href='procesos/cerrar_sesion.php'><i class='fas fa-sign-out-alt'></i> Cerrar Sesión</a>";
            } else {
                echo "<a href='registro.php'><i class='fas fa-user-plus'></i> Crear cuenta</a>";
                echo "<a href='login.php'><i class='fas fa-sign-in-alt'></i> Ingresar</a>";
            }
            ?>
            <a href="carrito_compras.php"><i class="fas fa-shopping-cart"></i> Carrito (<span id="contador-carrito">0</span>)</a>
            <a href="mis_pedidos.php"><i class="fas fa-history"></i> Historial</a>
        </nav>
    </div>
</header>

<!-- Barra de navegación móvil -->
<nav class="nav-links-mobile">
    <?php
    if (isset($_SESSION["UsuarioID"])) {
        if ($_SESSION['Correo'] == 'max1@outlook.com') {
            echo "<a href='panel_admin.php' class='nav-item'><i class='fas fa-cogs'></i><span> ADMIN </span></a>";
        }
        echo "<a href='perfil.php' class='nav-item'><i class='fas fa-user'></i><span>" . $_SESSION["PrimerNombre"] . "</span></a>";
    } else {
        echo "<a href='registro.php' class='nav-item'><i class='fas fa-user-plus'></i><span>Crear</span></a>";
        echo "<a href='login.php' class='nav-item'><i class='fas fa-sign-in-alt'></i><span>Ingresar</span></a>";
    }
    ?>
    <a href="index.php" class="nav-item"><i class="fas fa-home"></i><span>Inicio</span></a>
    <a href="carrito_compras.php" class="nav-item"><i class="fas fa-shopping-cart"></i><span>Carrito (<span id="contador-carrito">0</span>)</span></a>
    <a href="categorias.php" class="nav-item"><i class="fas fa-bars"></i><span>Categorías</span></a>
</nav>

<script>
function cambiarCantidad(cambio) {
    let inputCantidad = document.getElementById('cantidad');
    let nuevaCantidad = parseInt(inputCantidad.value) + cambio;
    if (nuevaCantidad > 0) {
        inputCantidad.value = nuevaCantidad;
    }
}

function agregarAlCarrito() {
    let formData = new FormData(document.getElementById("form-carrito"));

    fetch('agregar_al_carrito.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            actualizarContadorCarrito();
            alert('Producto agregado al carrito');
        } else {
            alert(data.message);
        }
    })
    .catch(error => {
        alert("Error al agregar el producto al carrito.");
    });
}

function actualizarContadorCarrito() {
    fetch('obtener_total_carrito.php')
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.querySelectorAll("#contador-carrito").forEach(element => {
                element.textContent = data.totalProductos;
            });
        }
    });
}

document.addEventListener("DOMContentLoaded", function() {
    actualizarContadorCarrito();
    document.getElementById("form-carrito").addEventListener("submit", function(event) {
        event.preventDefault();
        agregarAlCarrito();
    });
});
</script>
   

   

    <div class="container">
        <div class="logout-button" onclick="cerrarSesion()">
            <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
        </div>
        <button class="dark-mode-toggle" onclick="toggleDarkMode()">
            <i class="fas fa-moon"></i>
        </button>
        <div class="profile-header">
            <h2>Bienvenido, Admin <span><?php echo $_SESSION["PrimerNombre"]; ?></span></h2>
        </div>

        <div class="profile-options">
            <div class="option-card" onclick="location.href='anadir_inventario.php'">
                <i class="fas fa-box"></i>
                <h3>Inventario</h3>
                <p>Editar, añadir productos.</p>
            </div>
            <div class="option-card" onclick="location.href='editor_pedidos.php'">
                <i class="fas fa-shopping-cart"></i>
                <h3>Revisar Pedidos</h3>
                <p>Administrar pedidos e historial.</p>
            </div>
            <div class="option-card" onclick="location.href='editor_usuario.php'">
                <i class="fas fa-users"></i>
                <h3>Usuarios</h3>
                <p>Gestionar usuarios registrados.</p>
            </div>
            <div class="option-card" onclick="location.href='admin_seguimiento.php'">
                <i class="fas fa-headset"></i>
                <h3>Soporte Técnico</h3>
                <p>Atender problemas técnicos.</p>
            </div>
        </div>
    </div>


    <script>
        function cerrarSesion() {
            window.location.href = 'procesos/cerrar_sesion.php';
        }

        function toggleDarkMode() {
            document.body.classList.toggle("dark-mode");
            localStorage.setItem("darkMode", document.body.classList.contains("dark-mode") ? "enabled" : "disabled");
        }

        window.onload = function() {
            if (localStorage.getItem("darkMode") === "enabled") {
                document.body.classList.add("dark-mode");
            }
        };
    </script>
    
    <br><br><br><br><br><br><br><br><br><br>

    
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
