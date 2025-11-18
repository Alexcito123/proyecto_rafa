  <!-- Barra de navegación de escritorio -->
<header>
    <div class="header-container">

<h1 class="logo">
  <a href="index.php" style="
    display: inline-flex;
    align-items: center;
    background: linear-gradient(145deg, #000000, #1A1A1A);
    color: #ffffff;
    border-radius: 12px;
    text-decoration: none;
    font-family: 'Bebas Neue', sans-serif;
    font-size: 24px; /* ↓ Reduje el tamaño de 32px a 24px */
    font-weight: bold;
    letter-spacing: 1.5px; /* ↓ Ajusté el espaciado para mejor proporción */
    padding: 4px 8px; /* ↓ Hice el botón más compacto */
    transition: all 0.3s ease-in-out;
  ">
    <span style="color: #ffffff; text-shadow: 0 0 5px #ffffff;">G4G</span>
    <span style="
      background: #ffffff;
      color: #000000;
      padding: 4px 8px; /* ↓ Ajusté el padding para que no se vea tan grande */
      margin-left: 8px; /* ↓ Un poco menos de separación */
      border-radius: 6px; /* ↓ Bordes más suaves */
      text-shadow: none;
      box-shadow: inset 2px 2px 5px rgba(0,0,0,0.2), inset -2px -2px 5px rgba(255,255,255,0.2);
    ">
      Shop
    </span>
  </a>
</h1>


        <!-- Formulario de búsqueda -->
        <form method="GET" action="index.php" class="search-form">
            <input type="text" name="search" placeholder="Buscar productos" class="search-bar" value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
            <button type="submit" class="search-button">
                <i class="fas fa-search"></i> Buscar
            </button>
        </form>
        <nav class="nav-links-desktop">
            <?php
            if (isset($_SESSION["UsuarioID"])) {
                if ($_SESSION['Correo'] == 'max1@outlook.com') {
                    echo "<a href='panel_admin.php' class='nav-link'><i class='fas fa-cogs'></i> Panel de administrador</a>";
                }
                echo "<a href='perfil.php'><i class='fas fa-user'></i> " . $_SESSION["PrimerNombre"] . "</a>";
                echo "<a href='procesos/cerrar_sesion.php'><i class='fas fa-sign-out-alt'></i> Cerrar Sesión</a>";
            } else {
                echo "<a href='registro.php'><i class='fas fa-user-plus'></i> Crear cuenta</a>";
                echo "<a href='login.php'><i class='fas fa-sign-in-alt'></i> Ingresar</a>";
            }
            ?>
            <a href="carrito_compras.php"><i class="fas fa-shopping-cart"></i> Carrito (<span id="contador-carrito">0</span>)</a>
            <a href="mis_pedidos.php"><i class="fas fa-history"></i> Historial</a>
        </nav>
    </div>
</header>

<!-- Barra de navegación móvil -->
<nav class="nav-links-mobile">
    <?php
    if (isset($_SESSION["UsuarioID"])) {
        if ($_SESSION['Correo'] == 'max1@outlook.com') {
            echo "<a href='panel_admin.php' class='nav-item'><i class='fas fa-cogs'></i><span> ADMIN </span></a>";
        }
        echo "<a href='perfil.php' class='nav-item'><i class='fas fa-user'></i><span>" . $_SESSION["PrimerNombre"] . "</span></a>";
    } else {
        echo "<a href='registro.php' class='nav-item'><i class='fas fa-user-plus'></i><span>Crear</span></a>";
        echo "<a href='login.php' class='nav-item'><i class='fas fa-sign-in-alt'></i><span>Ingresar</span></a>";
    }
    ?>
    <a href="index.php" class="nav-item"><i class="fas fa-home"></i><span>Inicio</span></a>
    <a href="carrito_compras.php" class="nav-item"><i class="fas fa-shopping-cart"></i><span>Carrito (<span id="contador-carrito">0</span>)</span></a>
    <a href="categorias.php" class="nav-item"><i class="fas fa-bars"></i><span>Categorías</span></a>
</nav>

<script>
function cambiarCantidad(cambio) {
    let inputCantidad = document.getElementById('cantidad');
    let nuevaCantidad = parseInt(inputCantidad.value) + cambio;
    if (nuevaCantidad > 0) {
        inputCantidad.value = nuevaCantidad;
    }
}

function agregarAlCarrito() {
    let formData = new FormData(document.getElementById("form-carrito"));

    fetch('agregar_al_carrito.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            actualizarContadorCarrito();
            alert('Producto agregado al carrito');
        } else {
            alert(data.message);
        }
    })
    .catch(error => {
        alert("Error al agregar el producto al carrito.");
    });
}

function actualizarContadorCarrito() {
    fetch('obtener_total_carrito.php')
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.querySelectorAll("#contador-carrito").forEach(element => {
                element.textContent = data.totalProductos;
            });
        }
    });
}

document.addEventListener("DOMContentLoaded", function() {
    actualizarContadorCarrito();
    document.getElementById("form-carrito").addEventListener("submit", function(event) {
        event.preventDefault();
        agregarAlCarrito();
    });
});
</script>
   