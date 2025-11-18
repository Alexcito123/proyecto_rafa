<?php
session_start();
// Incluir conexión
include_once "conexion.php";

if (isset($_SESSION["UsuarioID"])) {
    header("Location: index.php");
    exit;
}
?>


<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GameShop Login</title>
    <link rel="stylesheet" href="Css/registro.css">
</head>
<style>
   /* Estilos generales del modal */
.modal {
    display: none;
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    z-index: 1000;
    background-color: white;
    padding: 20px;
    border-radius: 12px; /* Bordes más redondeados */
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2); /* Sombra más sutil y difusa */
    width: 90%;
    max-width: 500px;
    transition: all 0.3s ease-in-out; /* Animación suave al mostrar */
}

/* Cabecera del modal */
.modal-header {
    font-size: 20px;
    font-weight: bold;
    margin-bottom: 15px;
    color: #333; /* Color de texto más oscuro para contraste */
    border-bottom: 2px solid #e0e0e0; /* Línea sutil debajo */
    padding-bottom: 10px;
}

/* Estilo del contenido del modal */
.modal-content input {
    width: 100%;
    padding: 12px;
    margin-bottom: 20px;
    border: 1px solid #ddd;
    border-radius: 8px; /* Bordes más suaves */
    background-color: #f9f9f9; /* Fondo gris claro para los inputs */
    transition: background-color 0.3s ease-in-out; /* Transición para el fondo al hacer focus */
}

.modal-content input:focus {
    background-color: #f0f0f0; /* Cambia el fondo cuando el input tiene foco */
    border-color: #4CAF50; /* Resalta el borde con el color primario */
}

/* Pie del modal */
.modal-footer {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    margin-top: 20px;
}

/* Botones del modal */
.modal-footer button {
    padding: 12px 24px;
    border-radius: 8px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

/* Botón de guardar (verde) */
.modal-footer .save-btn {
    background-color: #4CAF50;
    color: white;
    border: none;
    margin-left: 10px;
}

.modal-footer .save-btn:hover {
    background-color: #45a049; /* Oscurecer el verde cuando se pase el cursor */
}

/* Botón de cerrar (rojo) */
.modal-footer .close-btn {
    background-color: #f44336;
    color: white;
    border: none;
}

.modal-footer .close-btn:hover {
    background-color: #e53935; /* Oscurecer el rojo al pasar el cursor */
}

/* Fondo oscuro al abrir el modal */
.modal-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5); /* Fondo semitransparente oscuro */
    z-index: 999;
    opacity: 0;
    transition: opacity 0.3s ease; /* Transición suave en el fondo */
}

/* Cuando el modal está activo */
.modal-active {
    display: block;
    opacity: 1; /* Fondo visible cuando el modal esté activo */
}

/* Efecto de apertura suave para el modal */
.modal-active .modal {
    transform: translate(-50%, -50%) scale(1.05); /* Escala ligeramente al abrir */
}

</style>

<body>
    <div class="container">
        <!-- Sección de Inicio de Sesión (Izquierda) -->
        <div class="login-section">
            <h2>Bienvenido</h2>
            <form id="login-form">
                <label for="Correo">Email</label>
                <input type="email" id="email" name="Correo" placeholder="Correo electrónico">
                <!-- <p id="correo_login" style="color: red;"> <?php echo $correoError; ?> </p> -->

                <label for="Contrasena">Contraseña</label>
                <input type="password" id="password" name="Contrasena" placeholder="Introducir contraseña">
                <!-- <p id="contrasena_login" style="color: red;"> <?php echo $contrasenaError; ?> </p> -->

                <button type="button" onclick="iniciarSesion()">Iniciar</button>

            </form>
        </div>

        <!-- Sección de Bienvenida (Derecha) -->
        <div class="welcome-section">
            <h1>Bienvenido</h1>
            <h2>Game For Gamers</h2>
            <a href="registro.php"><button class="register-button">Regístrate</button></a>

            <!-- Imagen del tubo verde -->
            <div class="pipe-icon">
                <img src="img_products/Logoprincipal.png" alt="Tubo verde">
            </div>
        </div>
    </div>

    <!-- modal De Respuesta -->
    <div class="modal fade" id="responseModal" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalLabel">Mensaje</h5>

                </div>
                <div class="modal-body" id="modal-message">
                    <!-- El mensaje se mostrará aquí -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" onclick="document.location.reload();">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Agregar enlaces a jQuery y Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script>
        function mostrarModal(mensaje) {
            // Insertar el mensaje en el cuerpo del modal
            const modalMessage = document.getElementById("modal-message");
            modalMessage.textContent = mensaje;

            // Mostrar el modal usando Bootstrap
            $('#responseModal').modal('show');
        }


        function iniciarSesion() {
            const formulario = document.getElementById("login-form");
            const formData = new FormData(formulario);

            fetch('procesar_login.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        mostrarModal(data.message);
                        window.location.href = 'index.php';
                    } else {
                        mostrarModal(data.message);
                    }
                    formulario.reset();
                })
                .catch(error => {
                    mostrarModal("Ocurrió un error al intentar registrar al usuario. Intente de nuevo.");
                });
        }
    </script>
</body>

</html>