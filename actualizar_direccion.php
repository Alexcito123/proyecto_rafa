<?php
session_start();
include_once "conexion.php";
header('Content-Type: application/json');

if (!isset($_SESSION["UsuarioID"])) {
    header("Location: login.php");
    exit;
}

// Procesar registro
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $UsuarioID = trim($_POST["UsuarioID"]);
    $Direccion = trim($_POST["Direccion"]);
    $Ciudad = trim($_POST["Ciudad"]);
    $CodigoPostal = trim($_POST["CodigoPostal"]);

    // Validamos que ninguna variable esté vacía
    $validaciones = [$Direccion, $Ciudad, $CodigoPostal];
    foreach ($validaciones as $validar) {
        if (empty($validar)) {
            echo json_encode(["status"=> "error", "message"=> "No deje campos vacíos"]);
            exit;
        }
    }

    if (!is_numeric($CodigoPostal) || strlen($CodigoPostal) < 5) {
        echo json_encode(["status" => "error", "message" => "Ingrese un código postal válido"]);
        exit;
    }        

    // Actualizar dirección en la tabla 'usuarios'
    $sqlDireccion = "UPDATE usuarios 
                     SET Direccion = '$Direccion', Ciudad = '$Ciudad', CodigoPostal = '$CodigoPostal' 
                     WHERE UsuarioID = '$UsuarioID'";
        
    if (mysqli_query($conexion, $sqlDireccion)) {
        // Si la actualización en 'usuarios' fue exitosa, actualizamos la dirección en la tabla 'pedidos'
        $sqlActualizarPedidos = "UPDATE pedidos 
                                 SET DireccionEnvio = '$Direccion' 
                                 WHERE UsuarioID = '$UsuarioID'";

        if (mysqli_query($conexion, $sqlActualizarPedidos)) {
            echo json_encode(["status"=> "success", "message"=> "Dirección actualizada y reflejada en pedidos"]);
        } else {
            echo json_encode(["status"=> "error", "message"=> "Error al actualizar la dirección en pedidos"]);
        }
    } else {
        echo json_encode(["status"=> "error", "message"=> "Error al actualizar dirección en usuarios"]);
    }
}

// Cerrar conexión
mysqli_close($conexion);
?>
