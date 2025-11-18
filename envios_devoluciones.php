<?php
session_start();
require_once 'conexion.php'; // Conexión a la base de datos
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Centro de Ayuda - G4G</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="Css/inicio_pri.css">
    <link rel="stylesheet" href="Css/categorias.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Roboto', sans-serif;
            color: #333;
        }

        .help-container {
            max-width: 1100px;
            margin: 60px auto;
            padding: 40px;
            border-radius: 15px;
            background: #ffffff;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .help-container h2 {
            font-weight: bold;
            color: #0062cc;
            margin-bottom: 20px;
            font-size: 28px;
        }

        .help-category {
            background-color: #ffffff;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            text-align: center;
            margin-bottom: 30px;
        }

        .help-category:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .help-category img {
            height: 180px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        .help-category h5 {
            font-size: 20px;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }

        .help-category p {
            font-size: 14px;
            color: #555;
            margin-bottom: 15px;
        }

        .btn-primary {
            background-color: #0062cc;
            border: none;
            color: white;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: bold;
            text-transform: uppercase;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #0056b3;
            transform: scale(1.05);
        }

        .form-container {
            margin-top: 30px;
            text-align: left;
        }

        .form-container .form-label {
            font-weight: bold;
        }

        .form-container .form-control {
            border-radius: 8px;
            border: 1px solid #ddd;
            padding: 10px;
            font-size: 16px;
            margin-bottom: 20px;
        }

        .form-container button {
            background-color: #0062cc;
            color: white;
            padding: 12px 25px;
            border-radius: 8px;
            font-size: 18px;
            font-weight: bold;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .form-container button:hover {
            background-color: #0056b3;
        }

        .accordion-button {
            background-color: #0062cc;
            color: white;
            font-weight: bold;
            border: none;
        }

        .accordion-button:focus {
            box-shadow: none;
        }

        .accordion-button:not(.collapsed) {
            background-color: #004085;
        }

        .accordion-body {
            background-color: #f1f1f1;
            color: #333;
        }

        .response-box {
            margin-top: 20px;
            padding: 15px;
            border-radius: 8px;
            font-size: 16px;
            display: none;
            text-align: left;
        }

        .response-box.success {
            background-color: rgba(0, 255, 0, 0.1);
            color: #28a745;
        }

        .response-box.error {
            background-color: rgba(255, 0, 0, 0.1);
            color: #dc3545;
        }
    </style>
</head>



<body>
    <!-- Barra de navegación de escritorio -->
      <?php include "navbar.php"; ?>
  


<body>

<div class="container">
    <div class="help-container">
        <h2><i class="fas fa-life-ring"></i> Centro de Ayuda</h2>
        <p>Selecciona una categoría para obtener asistencia rápida o leer nuestras respuestas más comunes.</p>

    <!-- Sección de botones con categorías -->
<div class="row">
    <div class="col-md-4 mb-3">
        <div class="help-category" data-value="pedido">
            <img src="img_products/propedido.jpg" alt="Pedido">
            <h5>Problemas con mi Pedido</h5>
            <p>¿Tu pedido no ha llegado o hay algún error? Haz clic aquí.</p>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalPedido">Ver más</button>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="help-category" data-value="pago">
            <img src="img_products/dinero.png" alt="Pago">
            <h5>Dudas sobre Pagos</h5>
            <p>¿Tienes problemas con un pago? Aquí te ayudamos.</p>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalPago">Ver más</button>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="help-category" data-value="envio">
            <img src="img_products/envio.png" alt="Envío">
            <h5>Estado del Envío</h5>
            <p>Consulta el estado de tu envío en tiempo real.</p>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalEnvio">Ver más</button>
        </div>
    </div>
</div>

<!-- Segunda fila de opciones -->
<div class="row">
    <div class="col-md-4 mb-3">
        <div class="help-category" data-value="devolucion">
            <img src="img_products/reembolso.png" alt="Devoluciones">
            <h5>Devoluciones y Reembolsos</h5>
            <p>Si deseas devolver un artículo o pedir un reembolso, haz clic aquí.</p>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalDevolucion">Ver más</button>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="help-category" data-value="otro">
            <img src="img_products/otross.png" alt="Otro">
            <h5>Otro</h5>
            <p>Si tu problema no está en las opciones anteriores, contáctanos directamente.</p>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalOtro">Ver más</button>
        </div>
    </div>
  
</div>

<!-- Modal para 'Problemas con mi Pedido' -->
<div class="modal fade" id="modalPedido" tabindex="-1" aria-labelledby="modalPedidoLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalPedidoLabel">Problemas con mi Pedido</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <p>Si tu pedido no ha llegado o hay algún error con la entrega, por favor sigue estos pasos:</p>
                <ul>
                    <li>Verifica el estado de tu pedido en "Mis Pedidos".</li>
                    <li>Contacta con el soporte si la fecha de entrega ha pasado.</li>
                    <li>Verifica que la dirección de envío esté correcta.</li>
                </ul>
                <p>Si tu problema persiste, por favor contáctanos directamente.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal para 'Dudas sobre Pagos' -->
<div class="modal fade" id="modalPago" tabindex="-1" aria-labelledby="modalPagoLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalPagoLabel">Dudas sobre Pagos</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <p>Si tienes problemas con un pago, considera lo siguiente:</p>
                <ul>
                    <li>Asegúrate de que tu tarjeta o método de pago esté correctamente configurado.</li>
                    <li>Verifica si el pago fue procesado correctamente en tu banco.</li>
                    <li>Revisa las fechas de vencimiento de tu tarjeta.</li>
                </ul>
                <p>Si el problema persiste, por favor contáctanos para más detalles.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal para 'Estado del Envío' -->
<div class="modal fade" id="modalEnvio" tabindex="-1" aria-labelledby="modalEnvioLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalEnvioLabel">Estado del Envío</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <p>Para consultar el estado de tu envío:</p>
                <ul>
                    <li>Ingresa a la sección "Mis Pedidos" en tu cuenta.</li>
                    <li>Busca el pedido y haz clic en "Ver estado".</li>
                    <li>Obtendrás el número de seguimiento para saber en qué estado está tu paquete.</li>
                </ul>
                <p>Si el seguimiento no está disponible, contáctanos para más detalles.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal para 'Devoluciones y Reembolsos' -->
<div class="modal fade" id="modalDevolucion" tabindex="-1" aria-labelledby="modalDevolucionLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalDevolucionLabel">Devoluciones y Reembolsos</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <p class="mb-3">Si no estás satisfecho con tu compra, puedes solicitar una devolución o reembolso siguiendo estos pasos:</p>

                <div class="mb-3">
                    <h6 class="fw-bold">Condiciones para la devolución</h6>
                    <ul class="list-unstyled ps-3">
                        <li>✔ El producto debe estar sin usar y en su empaque original.</li>
                        <li>✔ Dispones de 30 días desde la fecha de compra.</li>
                        <li>✔ No aplican devoluciones en productos personalizados o en oferta, salvo defectos de fábrica.</li>
                    </ul>
                </div>

                <div class="mb-3">
                    <h6 class="fw-bold">Cómo solicitar un reembolso</h6>
                    <ol class="ps-3">
                        <ol>Accede a <a href="perfil.php" class="text-decoration-none">Mi Cuenta</a> y ve a "Mis Pedidos".</li>
                        <ol>Selecciona el pedido y haz clic en "Solicitar Devolución".</li>
                        <ol>Empaca el producto y envíalo según las instrucciones.</li>
                        <ol>Una vez recibido, procesaremos el reembolso en 7-10 días hábiles.</li>
                    </ol>
                </div>

                <div class="mb-3">
                    <h6 class="fw-bold">Más información</h6>
                    <p class="mb-1">Si recibiste un producto defectuoso o incorrecto, <a href="contacto.php" class="text-decoration-none">contáctanos</a> de inmediato.</p>
                    <p>Consulta nuestra <a href="politicas.php" class="text-decoration-none">política de devoluciones</a> para más detalles.</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>


<!-- Modal para 'Otro' -->
<div class="modal fade" id="modalOtro" tabindex="-1" aria-labelledby="modalOtroLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <!-- Encabezado del Modal -->
            <div class="modal-header">
                <h5 class="modal-title" id="modalOtroLabel">Otro</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <!-- Cuerpo del Modal -->
            <div class="modal-body">
    <p>Si tu problema no está en las categorías anteriores, por favor, 
        <a href="contacto.php">contáctanos</a> directamente.</p>
</div>


            <!-- Pie del Modal -->
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal para 'Preguntas Frecuentes' -->



        <!-- Formulario de contacto -->
        
        <!-- Sección de FAQ -->


        <div class="faq-section">
    <h3><i class="fas fa-question-circle"></i> Preguntas Frecuentes</h3>
    <div class="accordion" id="faqAccordion">

        <!-- Pregunta 1 -->
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingOne">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                    ¿Cómo puedo realizar un pedido?
                </button>
            </h2>
            <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    Puedes realizar un pedido fácilmente navegando por nuestra tienda online. Simplemente selecciona los productos que deseas, agrégales al carrito y sigue el proceso de pago. Una vez confirmado, recibirás un correo con los detalles de tu compra.
                </div>
            </div>
        </div>

        <!-- Pregunta 2 -->
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingTwo">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                    ¿Cuáles son los métodos de pago disponibles?
                </button>
            </h2>
            <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    Aceptamos diversas formas de pago, incluyendo tarjetas de crédito y débito (Visa, MasterCard), transferencias bancarias. También ofrecemos pagos a meses sin intereses en pedidos seleccionados.
                </div>
            </div>
        </div>

        <!-- Pregunta 3 -->
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingThree">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                    ¿Cómo puedo rastrear mi envío?
                </button>
            </h2>
            <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    Puedes rastrear tu pedido ingresando a <strong>"Mis Pedidos"</strong> en tu cuenta. Allí encontrarás el número de seguimiento y un enlace para monitorear el estado de tu envío en tiempo real.
                </div>
            </div>
        </div>

        <!-- Pregunta 4 -->
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingFour">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                    ¿Cuánto tiempo tarda en llegar mi pedido?
                </button>
            </h2>
            <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    El tiempo de entrega depende de la ubicación y el método de envío seleccionado. En general:
                    <ul>
                        <li><strong>Envío estándar:</strong> 3-7 días hábiles.</li>
                        <li><strong>Envío express:</strong> 1-3 días hábiles.</li>
                        <li><strong>Envíos internacionales:</strong> 7-15 días hábiles.</li>
                    </ul>
                    Recibirás un correo con los detalles de seguimiento una vez que tu pedido haya sido enviado.
                </div>
            </div>
        </div>

        <!-- Pregunta 5 -->
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingFive">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                    ¿Cómo puedo solicitar una devolución?
                </button>
            </h2>
            <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    Si necesitas devolver un producto, sigue estos pasos:
                    <ol>
                        <li>Inicia sesión en tu cuenta y ve a la sección <strong>"Mis Pedidos"</strong>.</li>
                        <li>Selecciona el pedido y haz clic en <strong>"Solicitar devolución"</strong>.</li>
                        <li>Sigue las instrucciones para generar tu etiqueta de devolución.</li>
                        <li>Empaca el producto y envíalo de acuerdo con las indicaciones.</li>
                        <li>Una vez recibido, procesaremos el reembolso en un plazo de 7 a 10 días hábiles.</li>
                    </ol>
                    Consulta nuestra <a href="politica-devoluciones.php">política de devoluciones</a> para más información.
                </div>
            </div>
        </div>

        <!-- Pregunta 6 -->
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingSix">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                    ¿Qué hago si mi pedido llegó defectuoso o incompleto?
                </button>
            </h2>
            <div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    Si recibiste un producto defectuoso o faltante, contáctanos inmediatamente a través de nuestro <a href="contacto.php">centro de atención al cliente</a>. Te pediremos fotos del artículo y el empaque para resolver el problema lo antes posible.
                </div>
            </div>
        </div>

        <!-- Pregunta 7 -->
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingSeven">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSeven" aria-expanded="false" aria-controls="collapseSeven">
                    ¿Puedo modificar o cancelar mi pedido después de realizarlo?
                </button>
            </h2>
            <div id="collapseSeven" class="accordion-collapse collapse" aria-labelledby="headingSeven" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    Solo es posible modificar o cancelar tu pedido dentro de la primera hora después de realizarlo. Contáctanos lo antes posible si necesitas hacer cambios. Una vez enviado, no se podrán realizar modificaciones.
                </div>
            </div>
        </div>

        <!-- Pregunta 8 -->
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingEight">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEight" aria-expanded="false" aria-controls="collapseEight">
                    ¿Cómo puedo contactar con atención al cliente?
                </button>
            </h2>
            <div id="collapseEight" class="accordion-collapse collapse" aria-labelledby="headingEight" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    Puedes comunicarte con nuestro equipo de atención al cliente a través de:
                    <ul>
                        <li><strong>Correo electrónico:</strong> gameforgamersoficial@g4g.fun</li>
                        <li><strong>Chat en vivo:</strong> Disponible en nuestra página de inicio.</li>
                        <li><strong>Teléfono:</strong> +52 982 125 0643 (Lunes a Viernes de 9:00 a 18:00).</li>
                    </ul>
                    O visita nuestra página de <a href="contacto.php">contacto</a> para más opciones.
                </div>
            </div>
        </div>

    </div>
</div>


    </div>
    
    <br><br><br>
    
</div>

<script>
    document.getElementById("submitButton").addEventListener("click", function() {
        let correo = document.querySelector("input[name='correo']").value;
        let mensaje = document.querySelector("textarea[name='mensaje']").value;

        if (mensaje.trim() === "") {
            alert("El mensaje no puede estar vacío.");
            return;
        }

        $.ajax({
            url: 'guardar_consulta.php',
            method: 'POST',
            data: { correo: correo, mensaje: mensaje },
            success: function(response) {
                document.getElementById("responseBox").style.display = "block";
                document.getElementById("responseBox").innerHTML = "<div class='alert alert-success'>Consulta enviada correctamente.</div>";
            },
            error: function() {
                document.getElementById("responseBox").style.display = "block";
                document.getElementById("responseBox").innerHTML = "<div class='alert alert-danger'>Ocurrió un error al enviar tu consulta.</div>";
            }
        });
    });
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
