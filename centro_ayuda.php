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
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> <!-- Agregar jQuery -->
    <link rel="stylesheet" href="Css/inicio_pri.css">
    <link rel="stylesheet" href="Css/categorias.css">
</head>


    <style>
        body {
            background: linear-gradient(135deg, #f0f2f5, #d9e4ec);
            color: #333;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .help-container {
            max-width: 900px;
            margin: 50px auto;
            padding: 40px;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .help-container h2 {
            font-weight: bold;
            color: #2a3d52;
            margin-bottom: 20px;
        }

        .help-card {
            background: #fff;
            border-radius: 10px;
            padding: 20px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
            border: 2px solid #f5f5f5;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .help-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.15);
            border-color: #007bff;
        }

        .help-icon {
            font-size: 48px;
            color: #007bff;
            margin-bottom: 15px;
        }

        .btn-send {
            background: #007bff;
            color: white;
            font-size: 18px;
            font-weight: bold;
            padding: 12px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            width: 100%;
            transition: background 0.3s ease, transform 0.3s ease;
        }

        .btn-send:hover {
            background: #0056b3;
            transform: scale(1.05);
        }

        .response-box {
            display: none;
            margin-top: 20px;
            padding: 20px;
            border-radius: 8px;
            font-size: 16px;
            text-align: left;
            transition: opacity 0.3s ease-in-out;
            background-color: #f8f9fa;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            color: #333;
        }

        .response-box.show {
            display: block;
            opacity: 1;
        }

        .response-pedido {
            background-color: #e7f7ff;
            border-left: 4px solid #007bff;
        }

        .response-pago {
            background-color: #e9f7e9;
            border-left: 4px solid #28a745;
        }

        .response-envio {
            background-color: #fff3cd;
            border-left: 4px solid #ffc107;
        }

        .response-devolucion {
            background-color: #f8d7da;
            border-left: 4px solid #dc3545;
        }

        .response-otro {
            background-color: #f5f5f5;
            border-left: 4px solid #6c757d;
        }

        .form-container {
            display: none;
            margin-top: 20px;
            text-align: left;
        }

        .alert {
            margin-top: 20px;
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
            <p>Selecciona una opción para obtener asistencia rápida.</p>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="help-card" data-value="pedido">
                        <i class="fas fa-box-open help-icon"></i>
                        <h5>Problema con mi pedido</h5>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="help-card" data-value="pago">
                        <i class="fas fa-credit-card help-icon"></i>
                        <h5>Dudas sobre pagos</h5>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="help-card" data-value="envio">
                        <i class="fas fa-truck help-icon"></i>
                        <h5>Estado del envío</h5>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="help-card" data-value="devolucion">
                        <i class="fas fa-undo help-icon"></i>
                        <h5>Devoluciones y reembolsos</h5>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="help-card" data-value="otro">
                        <i class="fas fa-question-circle help-icon"></i>
                        <h5>Otro</h5>
                    </div>
                </div>
            </div>

            <div id="responseBox" class="response-box"></div>
            
            <form action="javascript:void(0);" method="POST" id="formContainer" class="form-container">
          
        
            </form>

            <!-- Mensaje de respuesta -->
            <div id="responseAlert" class="alert alert-success" style="display:none;"></div>
            <div id="responseError" class="alert alert-danger" style="display:none;"></div>
        </div>
    </div>

    <script>
let messages = {
    "pedido": "Si tienes un problema con tu pedido, revisa tu historial de compras en tu cuenta o contáctanos. Asegúrate de que el pedido se haya realizado correctamente y que hayas recibido el correo de confirmación. Si no ves tu pedido en la lista, revisa si el pago fue procesado con éxito en tu banco o plataforma de pago. También puedes verificar el estado de tu pedido en 'Mis Pedidos' para ver si ya ha sido enviado. En caso de que el pedido haya sido cancelado inesperadamente, revisa que la dirección de entrega sea correcta y que no haya habido un problema con el stock del producto. Para más asistencia, nuestro equipo de soporte está disponible para ayudarte.",

    "pago": "Para dudas sobre pagos, revisa tu método de pago en tu cuenta o consulta nuestras preguntas frecuentes. Si tu pago fue rechazado, verifica que los datos de tu tarjeta o cuenta sean correctos, que tengas saldo suficiente y que tu banco no haya bloqueado la transacción por seguridad. Si usaste PayPal u otro servicio de pago, revisa en su plataforma si la transacción se completó correctamente. En algunos casos, los pagos pueden tardar hasta 24 horas en procesarse, por lo que te recomendamos esperar y revisar de nuevo más tarde. Si ves un cargo duplicado o incorrecto, contáctanos de inmediato para resolverlo. También puedes cambiar tu método de pago en 'Configuración de Cuenta' si necesitas intentar con otra tarjeta o plataforma.",

    "envio": "Para saber el estado de tu envío, ingresa a 'Mis Pedidos' y revisa el número de rastreo. Puedes copiar este número y pegarlo en la página de la empresa de envíos correspondiente para conocer su estado en tiempo real. Si el paquete lleva más tiempo del estimado en llegar, revisa si hubo retrasos por parte de la empresa de transporte, especialmente en fechas de alta demanda como festivos. Si la información del rastreo no se actualiza en más de 48 horas, es posible que el paquete aún esté en procesamiento en los almacenes. También verifica que la dirección de entrega proporcionada sea la correcta para evitar problemas con la entrega. En caso de que el paquete aparezca como 'entregado' pero no lo hayas recibido, contacta con la empresa de envíos o con nuestro soporte para investigar la situación.",

    "devolucion": "Si necesitas hacer una devolución, revisa nuestra política de devoluciones o contacta con soporte. Para iniciar el proceso, asegúrate de que el producto esté en las mismas condiciones en las que lo recibiste y dentro del período de garantía o devolución establecido. Algunos productos, como claves digitales o productos en oferta especial, pueden tener restricciones de devolución, por lo que es importante revisar los términos antes de solicitarla. Si recibiste un producto defectuoso o incorrecto, toma fotos del artículo y del empaque para agilizar el proceso. También puedes verificar en tu cuenta si tu pedido califica para una devolución automática sin necesidad de contacto. Para más información sobre reembolsos y cambios, consulta la sección de ayuda en nuestra página web.",

    "otro": "Si tu problema no está en la lista, revisa nuestras preguntas frecuentes o revisa nuestra sección de ayuda donde encontrarás información detallada sobre distintos temas, incluyendo garantías, soporte técnico y más. Si aún necesitas ayuda, nuestro equipo de atención al cliente está disponible para resolver cualquier duda adicional que tengas. <br> <a href='contacto.php' style='color: #007bff; text-decoration: underline;'>Haz clic aquí para contactarnos</a>."
};


        document.querySelectorAll(".help-card").forEach(card => {
            card.addEventListener("click", function () {
                let selectedOption = this.getAttribute("data-value");

                // Mostrar el mensaje en la caja
                document.getElementById("responseBox").innerHTML = messages[selectedOption];
                
                // Limpiar clases anteriores y agregar la clase correspondiente
                let responseBox = document.getElementById("responseBox");
                responseBox.classList.remove('response-pedido', 'response-pago', 'response-envio', 'response-devolucion', 'response-otro');
                responseBox.classList.add(`response-${selectedOption}`);
                
                // Mostrar la caja de respuesta
                responseBox.classList.add('show');

                // Mostrar el formulario solo si la opción es 'otro'
                document.getElementById("formContainer").style.display = selectedOption === "otro" ? "block" : "none";
            });
        });

        // Enviar la consulta usando AJAX
        document.getElementById("submitButton").addEventListener("click", function() {
            let correo = document.querySelector("input[name='correo']").value;
            let mensaje = document.querySelector("textarea[name='mensaje']").value;

            if (mensaje.trim() === "") {
                alert("El mensaje no puede estar vacío.");
                return;
            }

            // Usar AJAX para enviar el formulario sin recargar la página
            $.ajax({
                url: 'guardar_consulta.php',
                method: 'POST',
                data: { correo: correo, mensaje: mensaje },
                success: function(response) {
                    document.getElementById("responseAlert").style.display = "block";
                    document.getElementById("responseAlert").innerHTML = response;
                    document.getElementById("responseError").style.display = "none";
                },
                error: function() {
                    document.getElementById("responseError").style.display = "block";
                    document.getElementById("responseError").innerHTML = "Ocurrió un error al enviar tu consulta.";
                    document.getElementById("responseAlert").style.display = "none";
                }
            });
        });
    </script>

</body>


<br><br><br><br>




</body>


    <?php include "footer.php"; ?>



</html>
