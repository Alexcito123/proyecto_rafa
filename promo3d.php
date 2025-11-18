<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>GameForReality - La Realidad Virtual de GameForGamers</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" href="cssBoot/bootstrap.min.css">
  <script src="js/bootstrap.min.js"></script>
  <link rel="stylesheet" href="Css/inicio_pri.css">
  <link rel="stylesheet" href="Css/categorias.css">

<style>
:root {
  --color-primario: #5955DD;           /* morado institucional */
  --color-secundario: #7F65E6;         /* tono complementario suave */
  --color-acento: #A094F2;             /* lavanda armónica */
  --color-fondo: #ffffff;
  --color-texto: #2a2a2a;
  --color-gris: #888888;
  --color-lavanda-suave: #F3EEFF;
}

body {
  background-color: var(--color-fondo);
  color: var(--color-texto);
  font-family: 'Segoe UI', sans-serif;
  line-height: 1.7;
  margin: 0;
  padding: 0;
}

.re-header {
  background: linear-gradient(135deg, var(--color-primario), var(--color-secundario));
  color: white;
  padding: 4rem 1rem;
  text-align: center;
  border-bottom: 5px solid var(--color-acento);
}

.re-header h1 {
  font-size: 3rem;
  font-weight: bold;
  margin-bottom: 1rem;
}

.re-header p {
  font-size: 1.25rem;
  opacity: 0.9;
}

.re-section {
  max-width: 1140px;
  margin: 0 auto;
  padding: 3rem 1.5rem;
}

.re-section h2 {
  color: var(--color-secundario);
  font-size: 2rem;
  margin-bottom: 1.25rem;
  font-weight: 600;
}

.re-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
  gap: 2rem;
}

.re-card {
  background-color: var(--color-lavanda-suave);
  border-radius: 12px;
  padding: 1.5rem;
  box-shadow: 0 4px 10px rgba(89, 85, 221, 0.08);
  transition: box-shadow 0.3s ease;
}

.re-card:hover {
  box-shadow: 0 6px 16px rgba(89, 85, 221, 0.15);
}

.re-card h3 {
  font-size: 1.25rem;
  font-weight: 600;
  margin-bottom: 0.75rem;
}

ul {
  padding-left: 1.5rem;
  list-style-type: disc;
}

ul li {
  margin-bottom: 0.7rem;
}

.re-tabla {
  width: 100%;
  border-collapse: collapse;
  margin-top: 1.5rem;
}

.re-tabla th,
.re-tabla td {
  border: 1px solid #e5e5e5;
  padding: 0.9rem;
  text-align: center;
}

.re-tabla th {
  background-color: var(--color-lavanda-suave);
  color: var(--color-primario);
  font-weight: bold;
}

.re-tabla td {
  background-color: #fff;
}

.re-cta {
  background: linear-gradient(135deg, #B49EFF, #D6C8FF);
  color: var(--color-texto);
  padding: 3rem 2rem;
  text-align: center;
  border-radius: 14px;
  margin: 3rem auto;
  max-width: 1000px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
  font-size: 1.25rem;
  font-weight: 500;
}

.re-cta a {
  display: inline-block;
  margin-top: 1.5rem;
  padding: 0.75rem 2rem;
  background-color: #ffffff;
  color: var(--color-secundario);
  border: 2px solid var(--color-secundario);
  text-decoration: none;
  border-radius: 8px;
  font-weight: 600;
  transition: background-color 0.3s ease, color 0.3s ease;
}

.re-cta a:hover {
  background-color: var(--color-secundario);
  color: #ffffff;
}

.re-footer {
  text-align: center;
  padding: 1rem;
  background-color: #f4f4f4;
  color: var(--color-gris);
  font-size: 0.9rem;
  margin-top: 3rem;
}

  </style>
</head>
<body>

<?php include "navbar.php"; ?>

<header class="re-header">
  <h1>GameForReality</h1>
  <p>La nueva experiencia en Realidad Virtual creada por GameForGamers</p>
</header>

<section class="re-section">
  <h2>¿Qué es GameForReality?</h2>
  <p><strong>GameForReality</strong> es la nueva extensión de <strong>GameForGamers</strong>, enfocada exclusivamente en ofrecer una experiencia de <strong>realidad virtual inmersiva</strong>. Aquí encontrarás desde videojuegos VR hasta consolas, gafas, accesorios hápticos y simulaciones 360° que te llevarán a otro nivel del gaming.</p>
</section>

<section class="re-section">
  <h2>¿Por qué elegir GameForReality?</h2>
  <p>La industria de los videojuegos evoluciona constantemente, pero pocos avances han sido tan transformadores como la realidad virtual. Con <strong>GameForReality</strong>, no solo jugás: vivís la experiencia.</p>
  <p>Nuestros dispositivos están equipados con las últimas tecnologías en sensores de movimiento, pantallas OLED de alta frecuencia, sonido espacial y respuesta háptica. Además, trabajamos junto a desarrolladores líderes en la industria para asegurar contenido innovador y exclusivo.</p>
</section>

<section class="re-section">
  <h2>Comparativa: G4G vs GameForReality</h2>
  <table class="re-tabla">
    <thead>
      <tr>
        <th>Característica</th>
        <th>GameForGamers</th>
        <th>GameForReality</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>Enfoque</td>
        <td>Gaming general</td>
        <td>Realidad Virtual</td>
      </tr>
      <tr>
        <td>Plataformas</td>
        <td>PS, Xbox, Nintendo, PC</td>
        <td>Meta Quest, PSVR2, SteamVR, HTC Vive</td>
      </tr>
      <tr>
        <td>Contenido</td>
        <td>2D tradicional</td>
        <td>Inmersivo 3D/360°</td>
      </tr>
      <tr>
        <td>Productos</td>
        <td>Consolas, juegos, accesorios</td>
        <td>Gafas VR, mandos hápticos, sensores</td>
      </tr>
    </tbody>
  </table>
</section>

<section class="re-section">
  <h2>Explora el nuevo catálogo VR</h2>
  <div class="re-grid">
    <div class="re-card">
      <h3>🎮 Juegos en Realidad Virtual</h3>
      <p>Explora un catálogo exclusivo con los mejores títulos en VR para diferentes plataformas.</p>
    </div>
    <div class="re-card">
      <h3>🕶️ Gafas y visores VR</h3>
      <p>Encuentra Meta Quest 3, Valve Index, HTC Vive Pro y más dispositivos de última generación.</p>
    </div>
    <div class="re-card">
      <h3>🎧 Accesorios inmersivos</h3>
      <p>Mandos hápticos, guantes sensoriales, mochilas VR y tecnología que intensifica tu experiencia.</p>
    </div>
    <div class="re-card">
      <h3>📦 Kits Especiales VR</h3>
      <p>Elige entre nuestros paquetes: Starter, Gamer o Pro, diseñados para cada nivel de jugador VR.</p>
    </div>
  </div>
</section>

<section class="re-section">
  <h2>Ventajas de usar GameForReality</h2>
  <ul>
    <li><strong>Catálogo exclusivo:</strong> juegos y experiencias que no encontrarás en otras plataformas.</li>
    <li><strong>Compatibilidad:</strong> nuestros dispositivos funcionan con las principales plataformas de VR.</li>
    <li><strong>Soporte técnico especializado:</strong> te ayudamos a sacar el máximo provecho de tu equipo.</li>
    <li><strong>Experiencias educativas y profesionales:</strong> además del gaming, explorá simuladores, visitas virtuales, y más.</li>
    <li><strong>Precios competitivos:</strong> accede a kits VR sin pagar de más.</li>
  </ul>
</section>

<section class="re-section">
  <h2>Lo que dicen nuestros usuarios</h2>
  <div class="re-grid">
    <div class="re-card">
      <p><em>"Me compré el Kit Gamer de GameForReality y es una locura. Jugar en VR es otra cosa, no hay vuelta atrás."</em></p>
      <p><strong>— Mateo R.</strong></p>
    </div>
    <div class="re-card">
      <p><em>"Soy profe de historia y uso su app VR para mostrar civilizaciones antiguas a mis alumnos. ¡Es impresionante!"</em></p>
      <p><strong>— Carla D.</strong></p>
    </div>
    <div class="re-card">
      <p><em>"Buen soporte técnico, los sensores no me funcionaban y me guiaron paso a paso. ¡Gracias!"</em></p>
      <p><strong>— Luciano G.</strong></p>
    </div>
  </div>
</section>

<section class="re-section">
  <h2>Preguntas Frecuentes (FAQ)</h2>
  <div class="re-card">
    <h4>¿Qué necesito para empezar con GameForReality?</h4>
    <p>Solo necesitás un espacio libre de al menos 2x2 metros y uno de nuestros kits.</p>

    <h4>¿Puedo usar estos equipos sin estar conectado a internet?</h4>
    <p>Algunos títulos requieren conexión, pero la mayoría se disfrutan offline una vez descargados.</p>

    <h4>¿Ofrecen soporte o tutoriales?</h4>
    <p>Sí, tenés acceso a una base de conocimientos, videos paso a paso y atención personalizada.</p>

    <h4>¿Hay planes de suscripción?</h4>
    <p>Estamos trabajando en un modelo de suscripción con juegos mensuales y acceso anticipado.</p>
  </div>
</section>

<section class="re-cta">
  ¿Listo para entrar al futuro del gaming?
  <br>
  <a href="/tienda-vr">Explora GameForReality ahora</a>
</section>

<?php include "footer.php"; ?>

</body>
</html>
