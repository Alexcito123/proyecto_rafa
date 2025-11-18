<?php
session_start();
include_once "conexion.php";
header('Content-Type: application/json');

if (!isset($_SESSION["UsuarioID"])) {
    echo json_encode(["status" => "error", "message" => "No estás autenticado."]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $UsuarioID = $_SESSION["UsuarioID"]; // Usa el ID de la sesión
    $ContrasenaActual = trim($_POST['ContrasenaActual']);
    $ContrasenaNueva = trim($_POST['ContrasenaNueva']);
    $ConfContrasenaNueva = trim($_POST['ConfContrasenaNueva']);

    if (empty($ContrasenaActual) || empty($ContrasenaNueva) || empty($ConfContrasenaNueva)) {
        echo json_encode(["status" => "error", "message" => "Todos los campos son obligatorios."]);
        exit;
    }

    // Buscar la contraseña actual en la base de datos
    $sqlBuscar = "SELECT Contrasena FROM usuarios WHERE UsuarioID = ?";
    $stmt = mysqli_prepare($conexion, $sqlBuscar);
    mysqli_stmt_bind_param($stmt, "i", $UsuarioID);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);

    if ($resultado && mysqli_num_rows($resultado) > 0) {
        $fila = mysqli_fetch_assoc($resultado);
        $hashAlmacenado = $fila["Contrasena"];

        if (password_verify($ContrasenaActual, $hashAlmacenado)) {
            if ($ContrasenaNueva === $ConfContrasenaNueva) {
                $ContrasenaNuevaHash = password_hash($ContrasenaNueva, PASSWORD_DEFAULT);

                $sqlActualizar = "UPDATE usuarios SET Contrasena = ? WHERE UsuarioID = ?";
                $stmtActualizar = mysqli_prepare($conexion, $sqlActualizar);
                mysqli_stmt_bind_param($stmtActualizar, "si", $ContrasenaNuevaHash, $UsuarioID);

                if (mysqli_stmt_execute($stmtActualizar)) {
                    echo json_encode(["status" => "success", "message" => "Contraseña actualizada correctamente."]);
                } else {
                    echo json_encode(["status" => "error", "message" => "Error al actualizar la contraseña: " . mysqli_error($conexion)]);
                }
            } else {
                echo json_encode(["status" => "error", "message" => "Las contraseñas nuevas no coinciden."]);
            }
        } else {
            echo json_encode(["status" => "error", "message" => "La contraseña actual es incorrecta."]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Usuario no encontrado."]);
    }

    mysqli_close($conexion);
}
?>
