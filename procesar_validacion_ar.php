<?php
// Archivo: procesar_validacion_ar.php
// Procesador AJAX para validar productos con AR

header('Content-Type: application/json');

// Verificar que se recibió el ID del producto
if (!isset($_POST['producto_id']) || empty($_POST['producto_id'])) {
    echo json_encode(['error' => 'ID de producto no proporcionado']);
    exit;
}

// Incluir funciones de validación
include_once "procesos/validar_ar_producto.php";

$producto_id = intval($_POST['producto_id']);

// Validar el producto
$validacion = verificarARDisponible($producto_id);

// Agregar información adicional si está disponible
if ($validacion['disponible'] && !empty($validacion['modelo_url'])) {
    $validacion['archivo_existe'] = validarArchivoModelo($validacion['modelo_url']);
}

// Retornar resultado en JSON
echo json_encode($validacion);
?>
