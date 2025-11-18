<?php
session_start();
require 'conexion.php';

// Guardar una nueva solicitud de soporte
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = $_POST["correo"];
    $tipoConsulta = $_POST["tipoConsulta"];
    $mensaje = $_POST["mensaje"];

    $stmt = mysqli_prepare($conexion, "INSERT INTO soporte_tecnico (Correo, TipoConsulta, Mensaje) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sss", $correo, $tipoConsulta, $mensaje);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    $_SESSION["Correo"] = $correo;
}

// Mostrar solicitudes del usuario
$correoUsuario = $_SESSION["Correo"] ?? "";
$query = "SELECT * FROM soporte_tecnico WHERE Correo = '$correoUsuario' ORDER BY FechaSolicitud DESC";
$result = mysqli_query($conexion, $query);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game Shop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="cssBoot/bootstrap.min.css">
    <script src="js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="Css/inicio_pri.css">
    <link rel="stylesheet" href="Css/categorias.css">
    <style>
        /* Estilos para la lista de solicitudes */
        .solicitudes-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        /* Estilos para cada tarjeta de solicitud */
        .solicitud-card {
            background-color: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            padding: 1rem;
            transition: box-shadow 0.3s ease;
        }

        .solicitud-card:hover {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        /* Estilos para el encabezado de la solicitud */
        .solicitud-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
        }

        .solicitud-header strong {
            font-size: 1.1rem;
            color: #333;
        }

        .solicitud-header .badge {
            font-size: 0.9rem;
            padding: 0.25rem 0.5rem;
            border-radius: 12px;
        }

        /* Estilos para el cuerpo de la solicitud */
        .solicitud-body p {
            margin: 0;
            color: #555;
            font-size: 0.95rem;
        }

        /* Estilos para el pie de la solicitud */
        .solicitud-footer {
            margin-top: 0.5rem;
            text-align: right;
        }

        .solicitud-footer .btn {
            font-size: 0.9rem;
            padding: 0.25rem 0.75rem;
        }
    </style>
</head>
<body>
    <!-- Barra de navegación de escritorio -->
    <?php include "navbar.php"; ?>


    <div class="container mt-4">
    <hr>
    <h3 class="mb-4">📌 Mis Solicitudes</h3>
    
    <!-- Mensaje adicional -->
    <div class="alert alert-info mb-4">
        <p>Aquí puedes ver el estado de las solicitudes que has enviado. Si tienes alguna duda o no encuentras una solicitud, no dudes en <a href="contacto.php" class="alert-link">contactarnos</a>.</p>
        <p class="mb-0">Recuerda que las solicitudes en estado <strong>pendiente</strong> están siendo revisadas, mientras que las <strong>resueltas</strong> ya han sido atendidas.</p>
    </div>

    <div class="solicitudes-list">
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <div class="solicitud-card">
                <div class="solicitud-header">
                    <strong><?php echo ucfirst($row['TipoConsulta']); ?></strong>
                    <span class="badge bg-<?php echo $row['Estado'] == 'pendiente' ? 'warning' : ($row['Estado'] == 'resuelto' ? 'success' : 'secondary'); ?>">
                        <?php echo ucfirst($row['Estado']); ?>
                    </span>
                </div>
                <div class="solicitud-body">
                    <p><?php echo $row['Mensaje']; ?></p>
                </div>
                <div class="solicitud-footer">
                    <a href="seguimiento_usuario.php?id=<?php echo $row['ID']; ?>" class="btn btn-sm btn-primary">Ver detalles</a>
                    


                </div>
            </div>
        <?php } ?>
    </div>
    
</div>
</body>
<br> <br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>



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

<?php mysqli_close($conexion); ?>