<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include_once "procesos/ver_detalle_producto.php"; // Variables: $Nombre, $ImagenURL, $Descripcion, $Precio, $Stock, $Categoria, $ProductoID, $QR_URL
include_once "procesos/validar_ar_producto.php"; // Funciones de validación AR

// Validar AR para este producto
$validacion_ar = verificarARDisponible($ProductoID);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Detalles del Producto - Game Shop</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
  <link rel="stylesheet" href="Css/produc.css" />
  <link rel="stylesheet" href="Css/detalles.css" />
  <link rel="icon" href="/favicon.ico" type="image/x-icon">

  <style>
    .fondoOscuroXD {
      display: none;
      position: fixed;
      top: 0; left: 0;
      width: 100vw; height: 100vh;
      background-color: rgba(0, 0, 0, 0.7);
      justify-content: center;
      align-items: center;
      z-index: 1000;
    }

    .cuadroMagicoWOW {
      background: white;
      padding: 30px;
      border-radius: 12px;
      text-align: center;
      max-width: 400px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.25);
    }

    .botonCierreX {
      background: #007BFF;
      border: none;
      color: white;
      padding: 10px 18px;
      border-radius: 8px;
      cursor: pointer;
      font-weight: bold;
    }

    .botonCierreX:hover {
      background: #0056b3;
    }
    
    /* Estilos básicos para el detalle del producto */
.contenido-producto {
  max-width: 900px;
  margin: 0 auto;
  padding: 20px;
  font-family: Arial, sans-serif;
}

.detalle-producto {
  display: flex;
  flex-wrap: wrap;
  gap: 20px;
}

.imagen-producto {
  max-width: 100%;
  width: 300px;
  border: 1px solid #ccc;
  border-radius: 8px;
}

.info-producto {
  flex: 1;
  min-width: 250px;
}

.info-producto h2 {
  font-size: 24px;
  margin: 0 0 10px;
}

.info-producto .plataforma {
  font-style: italic;
  color: #666;
  margin-bottom: 10px;
}

.info-producto .precio {
  font-size: 20px;
  color: #28a745;
  margin-bottom: 15px;
}

.contenedorCantidadLoca {
  display: flex;
  align-items: center;
  gap: 10px;
}

.contenedorCantidadLoca button {
  padding: 4px 10px;
  font-size: 16px;
  cursor: pointer;
}

.contenedorCantidadLoca input[type="number"] {
  width: 60px;
  padding: 5px;
}

.boton-carrito {
  margin-top: 10px;
  padding: 8px 16px;
  background-color: #007bff;
  color: white;
  border: none;
  border-radius: 6px;
  cursor: pointer;
}

.boton-carrito:hover {
  background-color: #0056b3;
}

.descripcion-producto {
  margin-top: 20px;
}

.descripcion-producto h3 {
  margin-bottom: 8px;
  font-size: 18px;
}
#btnVerAR {
  background-color: #6c63ff;
  color: white;
  padding: 10px 16px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-size: 14px;
  font-weight: bold;
  display: inline-flex;
  align-items: center;
  gap: 6px;
  transition: background-color 0.2s ease;
}

#btnVerAR:hover {
  background-color: #5548e0;
}

#btnVerAR i {
  font-size: 16px;
}

    
  </style>
</head>
<body>

<?php include "navbar.php"; ?>

<main class="contenido-producto">
  <section class="detalle-producto">
    <img src="<?php echo htmlspecialchars($ImagenURL); ?>" alt="Producto" class="imagen-producto" />

    <div style="display: flex; justify-content: flex-end; align-items: center; margin: 18px 0; gap: 10px;">
      <?php if ($validacion_ar['disponible']): ?>
        <button id="btnVerAR" class="boton-ver-qr qr-destacado" data-modelo="<?php echo htmlspecialchars($validacion_ar['modelo_url']); ?>">
          <i class="fas fa-vr-cardboard"></i> Ver en Realidad Aumentada
        </button>
        <div class="ar-status-indicator" title="<?php echo htmlspecialchars($validacion_ar['mensaje']); ?>">
          <i class="fas fa-check-circle" style="color: #28a745;"></i>
          <small style="color: #28a745;">AR Disponible</small>
        </div>
      <?php else: ?>
        <button id="btnVerAR" class="boton-ver-qr" disabled style="opacity: 0.6; cursor: not-allowed;">
          <i class="fas fa-vr-cardboard"></i> AR No Disponible
        </button>
        <div class="ar-status-indicator" title="<?php echo htmlspecialchars($validacion_ar['mensaje']); ?>">
          <i class="fas fa-times-circle" style="color: #dc3545;"></i>
          <small style="color: #dc3545;">Sin AR</small>
        </div>
      <?php endif; ?>
    </div>

    <div class="info-producto">
      <h2><?php echo htmlspecialchars($Nombre); ?></h2>
      <p class="plataforma"><?php echo htmlspecialchars($Categoria); ?></p>
      <p class="precio">$<?php echo number_format($Precio, 2); ?></p>

      <form id="form-carrito">
        <input type="hidden" name="ProductoID" value="<?php echo intval($ProductoID); ?>">
        <div class="contenedorCantidadLoca">
          <label for="cantidad">Cantidad:</label>
          <button type="button" onclick="cambiarCantidad(-1)">-</button>
          <input type="number" id="cantidad" name="Cantidad" value="1" min="1" />
          <button type="button" onclick="cambiarCantidad(1)">+</button>
        </div>
        <br>
        <button type="button" class="boton-carrito" onclick="agregarAlCarrito()">Agregar al carrito</button>
      </form>

      <div class="descripcion-producto">
        <h3>Acerca de este artículo</h3>
        <p><?php echo nl2br(htmlspecialchars($Descripcion)); ?></p>
      </div>
    </div>
  </section>

  <section class="productos-relacionados">
    <h3>Productos relacionados</h3>
    <div class="productos-grid">
      <?php include_once "procesos/productos_relacionados.php"; ?>
    </div>
  </section>
</main>

<!-- Modal: Modelo no disponible -->
<div id="modalNoAR" class="fondoOscuroXD">
  <div class="cuadroMagicoWOW">
    <i class="fas fa-info-circle" style="font-size:40px;color:#FF5733;"></i>
    <h3>Modelo no disponible</h3>
    <p style="margin-bottom:10px;">
      Aún no hemos agregado un modelo 3D o experiencia AR para este producto.<br>
      ¡Vuelve pronto para descubrirlo en tu espacio!
    </p>
    <button class="botonCierreX" onclick="cerrarModalNoAR()">Cerrar</button>
  </div>
</div>

<script>
  function cambiarCantidad(delta) {
    let input = document.getElementById('cantidad');
    let nueva = parseInt(input.value) + delta;
    input.value = (isNaN(nueva) || nueva < 1) ? 1 : nueva;
  }

  function agregarAlCarrito() {
    let form = document.getElementById('form-carrito');
    let qty = parseInt(form.Cantidad.value);
    if (isNaN(qty) || qty < 1) {
      alert("La cantidad debe ser al menos 1.");
      form.Cantidad.value = 1;
      return;
    }

    fetch('agregar_al_carrito.php', {
      method: 'POST',
      body: new FormData(form)
    })
    .then(res => res.json())
    .then(data => {
      alert(data.success ? "Producto agregado al carrito" : data.message || "Error inesperado");
    })
    .catch(() => {
      alert("Error al agregar el producto al carrito.");
    });
  }

  function cerrarModalNoAR() {
    document.getElementById("modalNoAR").style.display = "none";
  }

  document.addEventListener('DOMContentLoaded', () => {
    const btnAR = document.getElementById('btnVerAR');
    const tieneAR = <?php echo $validacion_ar['disponible'] ? 'true' : 'false'; ?>;
    const modeloAR = "<?php echo htmlspecialchars($validacion_ar['modelo_url']); ?>";

    btnAR.addEventListener('click', () => {
      if (!tieneAR) {
        // Mostrar modal informativo para productos sin AR
        document.getElementById("modalNoAR").style.display = "flex";
        return;
      }

      if (!modeloAR || modeloAR.length < 5) {
        document.getElementById("modalNoAR").style.display = "flex";
        return;
      }

      // Abrir la página AR con la URL codificada
      const urlAR = `ar_modelo_plano.html?modelo=${encodeURIComponent(modeloAR)}`;
      window.open(urlAR, '_blank');
    });

    // Mostrar información adicional en consola para debugging
    console.log('Producto ID:', <?php echo $ProductoID; ?>);
    console.log('AR Disponible:', tieneAR);
    console.log('Modelo URL:', modeloAR);
    console.log('Validación completa:', <?php echo json_encode($validacion_ar); ?>);
  });
</script>

<?php include "footer.php"; ?>
</body>
</html>
