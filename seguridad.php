<?php
session_start();
include "conexion.php";
include "procesos/select_datos_usuario.php";

if (!isset($_SESSION["UsuarioID"])) {
    header("Location: login.php");
    exit;
}

$UsuarioID = $_SESSION["UsuarioID"]; // Asegura que se obtiene el ID del usuario correctamente
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seguridad - Game Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body {
            background-color: #f2f2f2;
            font-family: 'Roboto', sans-serif;
        }
        .container {
            max-width: 600px;
            margin: 50px auto;
            background: #fff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
            font-size: 28px;
            font-weight: 700;
            color: #5955DD;
            margin-bottom: 40px;
        }
        .form-label {
            font-weight: 600;
            color: #333;
        }
        .form-control {
            border-radius: 8px;
            font-size: 16px;
            background-color: #f9f9f9;
            border: 1px solid #ddd;
        }
        .form-control:focus {
            border-color: #5955DD;
            box-shadow: 0 0 5px rgba(89, 85, 221, 0.3);
        }
        .input-group-text {
            background-color: #f1f1f1;
            border-right: none;
        }
        .btn-primary {
            background-color: #5955DD;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 8px;
            color: white;
            font-weight: bold;
            transition: 0.3s;
        }
        .btn-primary:hover {
            background-color: #4c4ac7;
        }
        .btn-secondary {
            background-color: #6c757d;
            color: white;
            font-weight: bold;
            padding: 12px;
            width: 100%;
            border-radius: 8px;
            transition: 0.3s;
        }
        .btn-secondary:hover {
            background-color: #5a636b;
        }
        .card {
            background-color: #fff;
            padding: 20px;
            margin-top: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        .card a {
            color: #5955DD;
            text-decoration: none;
            font-weight: bold;
        }
        .card a:hover {
            text-decoration: underline;
        }
    </style>
</head>


<link rel="stylesheet" href="Css/inicio_pri.css">


<body>
    <!-- Barra de navegación de escritorio -->
    <?php include "navbar.php"; ?>


<body>
    <div class="container">
        <h2><i class="fa-solid fa-lock"></i> Cambiar Contraseña</h2>
        <form id="actualizar_contrasena" method="POST" action="actualizar_contrasena.php">
            <div id="messageBox" class="alert" style="display: none;"></div>

        <input type="hidden" value="<?php echo htmlspecialchars($UsuarioID); ?>" name="UsuarioID" />
            
            <div class="mb-4">
                <label for="actual" class="form-label">Contraseña Actual:</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-key"></i></span>
                    <input type="password" class="form-control" id="actual" name="ContrasenaActual" required />
                </div>
            </div>
            
            <div class="mb-4">
                <label for="nueva" class="form-label">Nueva Contraseña:</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                    <input type="password" class="form-control" id="nueva" name="ContrasenaNueva" required />
                </div>
            </div>
            
            <div class="mb-4">
                <label for="confirmar" class="form-label">Confirmar Nueva Contraseña:</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                    <input type="password" class="form-control" id="confirmar" name="ConfContrasenaNueva" required />
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-sync"></i> Actualizar Contraseña</button>
        </form>
        <button class="btn btn-secondary mt-3" onclick="location.href='perfil.php'"><i class="fa-solid fa-arrow-left"></i> Volver al Perfil</button>
        <div class="card">
            <i class="fa-solid fa-question-circle"></i>
            <p>¿Necesitas más información o asistencia?</p>
            <a href="contacto.php"><i class="fa-solid fa-envelope"></i> Contactar</a>
        </div>
    </div>
</body>


<br><br><br><br><br><br><br>


<script>
$(document).ready(function () {
    $("#actualizar_contrasena").submit(function (event) {
        event.preventDefault(); // Evita el envío normal del formulario
        
        $.ajax({
            url: "actualizar_contrasena.php",
            type: "POST",
            data: $(this).serialize(),
            dataType: "json",
            success: function (response) {
                let messageBox = $("#messageBox");
                messageBox.removeClass("alert-success alert-danger").hide();
                
                if (response.status === "success") {
                    messageBox.addClass("alert-success").text(response.message).fadeIn();
                    $("#actualizar_contrasena")[0].reset(); // Limpia el formulario
                } else {
                    messageBox.addClass("alert-danger").text(response.message).fadeIn();
                }
            },
            error: function () {
                $("#messageBox").addClass("alert-danger").text("Error de conexión con el servidor.").fadeIn();
            }
        });
    });
});
</script>


<button id="backToTop" class="btn-back-to-top"> Ir Arriba  &#9650; </button>

<footer class="footer-bg text-white pt-5 pb-4">
    <div class="footer-wrapper">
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
    .footer-bg .footer-wrapper {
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
        background: rgb(133, 130, 211);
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