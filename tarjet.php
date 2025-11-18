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
    <title>Tarjetas - Game Shop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="Css/navtarjeta.css">
    <link rel="stylesheet" href="Css/inicio_pri.css">
    <style>
        /* Estilos generales */
        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f7fb;
        }

        /* Contenedor principal */
        .card-container {
            display: flex;
            padding: 40px;
            gap: 20px;
        }

        /* Formulario */
        .card-form {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 480px;
        }

        .card-form h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        .card-group {
            margin-bottom: 20px;
        }

        .card-group label {
            display: block;
            font-weight: 500;
            margin-bottom: 8px;
        }

        .card-group input, .card-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
            color: #333;
        }

        /* Botones */
        .primary-btn, .secondary-btn {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            font-weight: 600;
        }

        .primary-btn {
            background-color: #5955DD;
            color: white;
        }

        .primary-btn:hover {
            background-color:rgb(78, 75, 143);
        }

        .secondary-btn {
            background-color: #ccc;
            margin-top: 15px;
        }

        .secondary-btn:hover {
            background-color: #b3b3b3;
        }

        /* Vista previa de tarjeta */
        .card-preview-container {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            max-width: 380px;
        }

        .preview-card {
            background: linear-gradient(135deg, #2c3e50, #4ca1af);
            color: white;
            padding: 25px;
            border-radius: 10px;
            width: 100%;
            text-align: center;
            box-shadow: 0px 6px 20px rgba(0, 0, 0, 0.2);
        }

        .card-logo {
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .card-number-display {
            font-size: 18px;
            letter-spacing: 2px;
            margin-bottom: 15px;
        }

        .card-details {
            display: flex;
            justify-content: space-between;
            font-size: 14px;
            padding: 0 15px;
        }

/* Estilos para el contenedor del mensaje (modal) */
.message-container {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0px 10px 20px rgba(0, 0, 0, 0.2);
    font-size: 16px;
    width: 90%;
    max-width: 500px;
    text-align: center;
    z-index: 1050;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.3s ease, visibility 0s 0.3s;
    background-color: #fff;
}

/* Fondo oscuro detrás del modal */
.message-container-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.4);
    z-index: 1000;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.3s ease, visibility 0s 0.3s;
}

/* Mostrar el modal y el fondo cuando sea necesario */
.message-container.show,
.message-container-overlay.show {
    opacity: 1;
    visibility: visible;
    transition: opacity 0.3s ease, visibility 0s;
}



        /* Responsividad */
        @media (max-width: 768px) {
            .card-container {
                flex-direction: column;
                padding: 20px;
            }

            .card-form {
                max-width: 100%;
            }

            .preview-card {
                width: 100%;
                margin-top: 20px;
            }
        }
    </style>
</head>

<body>
    <!-- Contenedor de mensajes -->
    <div id="message-container" class="message-container">
        <div id="message-content"></div>
    </div>

    <!-- Barra de navegación de escritorio -->
    <header>
        <div class="header-container">
            <h1 class="logo"><a href="index.php"> G4G<span>Shop</span> </a></h1>
            <!-- Formulario de búsqueda -->
            <form method="GET" action="index.php" class="search-form">
                <input type="text" name="search" placeholder="Buscar productos" class="search-bar" value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
                <!-- Botón para realizar la búsqueda -->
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
                <a href="carrito_compras.php"><i class="fas fa-shopping-cart"></i> Carrito</a>
                <a href="mis_pedidos.php"><i class="fas fa-history"></i> Historial</a>
            </nav>
        </div>
    </header>
    <!-- Barra de navegación móvil -->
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
   

    <div class="card-container">
        <div class="card-form">
            <h2>Editar Información de Tarjeta</h2>
            <form id="actualizar_tarjeta" method="POST" action="actualizar_tarjeta.php">
                <input type="hidden" value="<?php echo $UsuarioID; ?>" name="UsuarioID" />
                <div class="card-group">
                    <label for="numero">Número de Tarjeta:</label>
                    <input type="text" id="numero" name="NumeroTarjeta" value="<?php echo $NumeroTarjeta; ?>" required />
                </div>
                <div class="card-group">
                    <label for="titular">Nombre del Titular:</label>
                    <input type="text" id="titular" name="NombreTitular" value="<?php echo $NombreTitular; ?>" required />
                </div>
                <div class="card-group">
                    <label for="expiracion">Fecha de Vencimiento:</label>
                    <input type="date" id="expiracion" name="FechaExpiracion" value="<?php echo $FechaExpiracion; ?>" required />
                </div>
                <div class="card-group">
                    <label for="cvv">CVV:</label>
                    <input type="password" id="cvv" name="CVV" required />
                </div>
                <div class="card-group">
                    <label for="tipo">Tipo de Tarjeta:</label>
                    <select name="TipoTarjeta" id="tipo" required>
                        <option value="Credito" <?php echo ($TipoTarjeta == "Credito") ? 'selected' : ''; ?>>Crédito</option>
                        <option value="Debito" <?php echo ($TipoTarjeta == "Debito") ? 'selected' : ''; ?>>Débito</option>
                    </select>
                </div>
                <button type="submit" class="primary-btn">Guardar Cambios</button>
            </form>
            <button onclick="location.href='simu_pago_tarjeta.php'" class="secondary-btn">Volver al Pago</button>
        </div>
        
        <div class="card-preview-container">
            <div class="preview-card">
                <div class="card-logo">Game For Gamers</div>
                <div class="card-number-display" id="card-number-preview">**** **** **** ****</div>
                <div class="card-details">
                    <div class="card-holder">
                        <span>Nombre</span>
                        <span id="card-holder-preview">Nombre del Titular</span>
                    </div>
                    <div class="card-expiry">
                        <span>Vencimiento</span>
                        <span id="card-expiry-preview">MM/AA</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Actualizar la tarjeta en tiempo real
        document.getElementById('numero').addEventListener('input', function(e) {
            let cardNumber = e.target.value.replace(/\s/g, '').replace(/(.{4})/g, '$1 ').trim();
            document.getElementById('card-number-preview').textContent = cardNumber || '**** **** **** ****';
        });

        document.getElementById('titular').addEventListener('input', function(e) {
            document.getElementById('card-holder-preview').textContent = e.target.value || 'Nombre del Titular';
        });

        document.getElementById('expiracion').addEventListener('input', function(e) {
            let date = e.target.value.split('-');
            let formattedDate = date[1] && date[0] ? `${date[1]}/${date[0].slice(2)}` : 'MM/AA';
            document.getElementById('card-expiry-preview').textContent = formattedDate;
        });
    </script>



<script>document.getElementById('actualizar_tarjeta').addEventListener('submit', function(e) {
    e.preventDefault(); // Prevenir la redirección del formulario

    var formData = new FormData(this);

    var xhr = new XMLHttpRequest();
    xhr.open("POST", "actualizar_tarjeta.php", true);
    xhr.onload = function() {
        if (xhr.status === 200) {
            var response = JSON.parse(xhr.responseText);
            var messageContainer = document.getElementById('message-container');
            var messageContent = document.getElementById('message-content');

            messageContent.textContent = response.message;
            
            if (response.status === "success") {
                messageContainer.classList.add("success");
                messageContainer.classList.remove("error");
            } else {
                messageContainer.classList.add("error");
                messageContainer.classList.remove("success");
            }

            showModal('message-container', 'message-container-overlay'); // Llamar a la función showModal
        } else {
            alert("Error en la conexión.");
        }
    };
    xhr.send(formData);
});

// Mostrar el modal con el fondo oscuro
function showModal(modalId, overlayId) {
    const modal = document.getElementById(modalId);
    const overlay = document.getElementById(overlayId);
    
    modal.classList.add('show');
    overlay.classList.add('show');

    // Ocultar el modal después de 5 segundos
    setTimeout(function() {
        modal.classList.remove('show');
        overlay.classList.remove('show');
    }, 1000); // Duración del mensaje (5 segundos)
}
</script>
<!-- Fondo oscuro detrás del modal -->
<div id="message-container-overlay" class="message-container-overlay"></div>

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
