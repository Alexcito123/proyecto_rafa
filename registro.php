<?php
session_start();
include_once "conexion.php";

// Si el usuario ya está logueado, redirigir a la página principal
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
    <title>Registro de Usuario</title>
    <link rel="stylesheet" href="Css/registro_u.css">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
</head>

<body>

    <div class="container">
        <div class="form-section">
            
            <br><br><br><br><br>
            <h2>Registro</h2>
            <form id="form-registro">
                <label for="Nombre">Nombre</label>
                <input type="text" name="Nombre" placeholder="Nombre completo" required>

                <label for="Correo">Email</label>
                <input type="email" name="Correo" placeholder="Correo electrónico" required>

                <label for="Contrasena">Contraseña</label>
                <input type="password" name="Contrasena" placeholder="Introducir contraseña" required>

                <label for="Confirmar_Contrasena">Confirmar Contraseña</label>
                <input type="password" name="Confirmar_Contrasena" placeholder="Confirmar contraseña" required>

                <label for="Edad">Edad</label>
                <input type="number" name="Edad" placeholder="Edad" required>

                <label for="Telefono">Número celular</label>
                <input type="text" name="Telefono" placeholder="Número" required>

                <button type="button" class="btn" onclick="crearUsuario()">Registrar</button>
                <a href="login.php"><button type="button" class="btn secondary">Iniciar sesión</button></a>
                
                <br><br><br><br><br>
            </form>
        </div>

        <div class="welcome-section">
            <img style="scale: 50%;" src="img_products/nintendoRegistro.png" alt="Nintendo">
        </div>
    </div>

    <!-- Modal Mejorado -->
    <div class="modal" id="responseModal">
        <div class="modal-dialog">
            <div class="modal-header">
                <h5 class="modal-title">Mensaje</h5>
            </div>
            <div class="modal-body" id="modal-message"></div>
            <div class="modal-footer">
                <button class="close-btn" onclick="cerrarModal()">Cerrar</button>
            </div>
        </div>
    </div>

    <script>
        function mostrarModal(mensaje) {
            document.getElementById("modal-message").textContent = mensaje;
            document.getElementById("responseModal").classList.add("show");
        }

        function cerrarModal() {
            document.getElementById("responseModal").classList.remove("show");
        }

        function validarFormulario() {
            const nombre = document.querySelector('input[name="Nombre"]').value.trim();
            const correo = document.querySelector('input[name="Correo"]').value.trim();
            const contrasena = document.querySelector('input[name="Contrasena"]').value;
            const confirmarContrasena = document.querySelector('input[name="Confirmar_Contrasena"]').value;
            const edad = document.querySelector('input[name="Edad"]').value;
            const telefono = document.querySelector('input[name="Telefono"]').value;

            if (contrasena !== confirmarContrasena) {
                mostrarModal("Las contraseñas no coinciden.");
                return false;
            }

            if (isNaN(edad) || edad < 18 || edad > 120) {
                mostrarModal("La edad debe ser mayor de 18.");
                return false;
            }

            if (!/^\d{10}$/.test(telefono)) {
                mostrarModal("El teléfono debe tener 10 dígitos.");
                return false;
            }

            return true;
        }

        function crearUsuario() {
            if (!validarFormulario()) {
                return;
            }

            const formulario = document.getElementById("form-registro");
            const formData = new FormData(formulario);

            fetch('procesar_registro.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                mostrarModal(data.message);

                if (data.message === "Usuario registrado con éxito.") {
                    setTimeout(() => {
                        window.location.href = "login.php";
                    }, 2000);
                } 
            })
            .catch(error => {
                mostrarModal("Ocurrió un error. Intente de nuevo.");
            });
        }
    </script>

</body>

</html>
