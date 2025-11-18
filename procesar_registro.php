<?php
session_start();
include_once "conexion.php";

// Procesar el registro
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recibir los datos del formulario
    $Nombre = trim($_POST["Nombre"]);
    $Correo = filter_input(INPUT_POST, 'Correo');
    $Correo = trim($Correo);
    $Contrasena = trim($_POST["Contrasena"]);
    $Telefono = trim($_POST["Telefono"]);
    $Edad = trim($_POST["Edad"]);
    $Confirmar_Contrasena = trim($_POST["Confirmar_Contrasena"]);

    // Validar que todos los campos estén completos
    if (empty($Nombre) || empty($Correo) || empty($Contrasena) || empty($Confirmar_Contrasena) || empty($Telefono) || empty($Edad)) {
        echo json_encode(["message" => "Por favor llenar todos los campos"]);
        exit;
    }

    // Validar edad
    if (!is_numeric($Edad) || $Edad < 18 || $Edad > 120) {
        echo json_encode(["message" => "Debes tener entre 18 y 120 años."]);
        exit;
    }

    // Validar teléfono (10 dígitos)
    if (!is_numeric($Telefono) || strlen($Telefono) != 10) {
        echo json_encode(["message" => "Número de teléfono inválido. Debe tener 10 dígitos."]);
        exit;
    }

    // Validar correo
    if (!filter_var($Correo, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(["message" => "Correo electrónico inválido."]);
        exit;
    }

    // Verificar si el correo ya existe en la base de datos
    $sql = "SELECT * FROM usuarios WHERE Correo = '$Correo'";
    $resultado = mysqli_query($conexion, $sql);
    if (mysqli_num_rows($resultado) > 0) {
        echo json_encode(["message" => "Correo ya registrado."]);
        exit;
    }

    // Validar que las contraseñas coincidan
    if ($Contrasena != $Confirmar_Contrasena) {
        echo json_encode(["message" => "Las contraseñas no coinciden."]);
        exit;
    }

    // Validación de la contraseña
    if (strlen($Contrasena) < 8) {
        echo json_encode(["message" => "La contraseña debe tener al menos 8 caracteres."]);
        exit;
    }

    if (!preg_match("/[A-Z]/", $Contrasena)) {
        echo json_encode(["message" => "La contraseña debe contener al menos una letra mayúscula."]);
        exit;
    }

    if (!preg_match("/[0-9]/", $Contrasena)) {
        echo json_encode(["message" => "La contraseña debe contener al menos un número."]);
        exit;
    }

    if (!preg_match("/[\W_]/", $Contrasena)) {
        echo json_encode(["message" => "La contraseña debe contener al menos un carácter especial (por ejemplo, @, #, $, etc.)."]);
        exit;
    }

    // Encriptar la contraseña
    $Contrasena = password_hash($Contrasena, PASSWORD_DEFAULT);

    // Insertar los datos en la base de datos
    $sql = "INSERT INTO usuarios (Nombre, Edad, Correo, Contrasena, Telefono) VALUES ('$Nombre', '$Edad', '$Correo', '$Contrasena', '$Telefono')";

    if (mysqli_query($conexion, $sql)) {
        // Enviar datos al Webhook de Make
        $webhook_url = "https://hook.us2.make.com/d5p8afceiisk69io5zsxq3x6y9t040ss"; // URL del Webhook
        $data = [
            "nombre" => $Nombre,
            "email" => $Correo
        ];

        // Realizar la solicitud al webhook
        $options = [
            "http" => [
                "header" => "Content-Type: application/json",
                "method" => "POST",
                "content" => json_encode($data),
            ],
        ];

        $context = stream_context_create($options);
        file_get_contents($webhook_url, false, $context);

        echo json_encode(["message" => "Usuario registrado con éxito."]);
    } else {
        echo json_encode(["message" => "Error al guardar los datos: " . mysqli_error($conexion)]);
    }
}
?>
