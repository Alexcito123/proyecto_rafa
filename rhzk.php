<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <title>AR Modelo 3D Interactivo</title>
    <script src="https://aframe.io/releases/1.3.0/aframe.min.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/AR-js-org/AR.js/aframe/build/aframe-ar.js"></script>
    <script src="https://unpkg.com/aframe-extras@6.1.1/dist/aframe-extras.min.js"></script>
    <script src="https://unpkg.com/aframe-super-hands-component@4.0.5/dist/aframe-super-hands-component.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

    <style>
      body {
        margin: 0;
        font-family: 'Segoe UI', sans-serif;
        background: #111;
        overflow: hidden;
      }

      #loading-screen {
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background: linear-gradient(135deg, #0f2027 0%, #2c5364 100%);
        color: white;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        z-index: 10000;
        font-family: 'Segoe UI', sans-serif;
        font-size: 1.2rem;
        transition: opacity 0.5s ease;
        overflow: hidden;
        animation: bgMove 8s linear infinite alternate;
      }

      @keyframes bgMove {
        0% { background-position: 0% 50%; }
        100% { background-position: 100% 50%; }
      }

      .logo-container {
        text-align: center;
        animation: fadeIn 2s ease-out forwards;
        margin-bottom: 30px;
      }

      .title {
        font-size: 2.5rem;
        margin-bottom: 10px;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: #00eaff;
        background: linear-gradient(90deg, #00eaff, #00ffc6, #fff 80%);
        background-clip: text;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: shine 2.5s linear infinite;
        font-weight: bold;
        filter: drop-shadow(0 0 12px #00eaff88);
      }

      @keyframes shine {
        0% { background-position: -200px 0; }
        100% { background-position: 200px 0; }
      }

      .subtitle {
        font-size: 1.1rem;
        color: #eee;
        opacity: 0.9;
        letter-spacing: 1px;
        margin-bottom: 10px;
      }

      .powered {
        font-size: 0.95rem;
        color: #00ffc6;
        font-weight: bold;
        letter-spacing: 1px;
        margin-top: 8px;
        opacity: 0.8;
      }

      .spinner {
        margin: 30px auto 0 auto;
        width: 60px;
        height: 60px;
        border: 6px solid #00eaff33;
        border-top: 6px solid #00eaff;
        border-radius: 50%;
        animation: spin 1.1s linear infinite;
        box-shadow: 0 0 20px #00eaff55;
      }

      @keyframes spin {
        0% { transform: rotate(0deg);}
        100% { transform: rotate(360deg);}
      }

      @keyframes fadeIn {
        from { opacity: 0; transform: translateY(30px);}
        to { opacity: 1; transform: translateY(0);}
      }

      .ui-panel {
        position: absolute;
        bottom: 30px;
        left: 50%;
        transform: translateX(-50%);
        background: rgba(10, 30, 50, 0.75);
        border-radius: 22px;
        padding: 18px 28px;
        display: flex;
        gap: 18px;
        z-index: 999;
        box-shadow: 0 8px 32px 0 rgba(0, 255, 255, 0.15), 0 1.5px 8px #00eaff55;
        backdrop-filter: blur(12px);
        border: 2.5px solid #00eaff88;
        animation: panelAppear 1.2s cubic-bezier(.68,-0.55,.27,1.55);
      }

      @keyframes panelAppear {
        from { opacity: 0; transform: translateX(-50%) scale(0.85);}
        to { opacity: 1; transform: translateX(-50%) scale(1);}
      }

      .ui-panel button {
        background: linear-gradient(145deg, #00eaff 60%, #00ffc6 100%);
        border: none;
        border-radius: 50%;
        color: #0f2027;
        font-size: 2rem;
        width: 60px;
        height: 60px;
        cursor: pointer;
        transition: transform 0.18s, box-shadow 0.25s, background 0.3s;
        box-shadow: 0 2px 12px #00eaff55, 0 0px 0px #fff0;
        display: flex;
        align-items: center;
        justify-content: center;
        outline: none;
        position: relative;
      }

      .ui-panel button:before {
        content: '';
        position: absolute;
        inset: 0;
        border-radius: 50%;
        box-shadow: 0 0 18px 6px #00eaff44;
        opacity: 0;
        transition: opacity 0.3s;
        pointer-events: none;
      }

      .ui-panel button:hover:before,
      .ui-panel button:focus:before {
        opacity: 1;
      }

      .ui-panel button:hover {
        background: linear-gradient(145deg, #00ffc6 60%, #00eaff 100%);
        transform: scale(1.13) rotate(-6deg);
        box-shadow: 0 4px 24px #00ffc655, 0 0px 0px #fff0;
      }

      .ui-panel button:active {
        transform: scale(0.97);
        background: linear-gradient(145deg, #00eaff 60%, #00ffc6 100%);
      }

      .ui-panel button i {
        pointer-events: none;
        filter: drop-shadow(0 0 6px #00eaff99);
      }

      .ui-panel-label {
        position: absolute;
        top: -38px;
        left: 50%;
        transform: translateX(-50%);
        background: rgba(0, 234, 255, 0.92);
        color: #0f2027;
        font-size: 1rem;
        padding: 4px 14px;
        border-radius: 12px;
        white-space: nowrap;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.2s;
        font-weight: bold;
        letter-spacing: 1px;
        box-shadow: 0 2px 8px #00eaff44;
      }

      .ui-panel button:focus .ui-panel-label,
      .ui-panel button:hover .ui-panel-label {
        opacity: 1;
      }

      .about-fab {
        position: fixed;
        top: 24px;
        right: 24px;
        z-index: 12000;
        background: linear-gradient(135deg, #00eaff 40%, #5955DD 100%);
        color: #fff;
        border: none;
        border-radius: 50%;
        width: 56px;
        height: 56px;
        box-shadow: 0 4px 18px #5955DD88;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        cursor: pointer;
        transition: background 0.2s, transform 0.18s;
      }
      .about-fab:hover, .about-fab:focus {
        background: linear-gradient(135deg, #00ffc6 40%, #5955DD 100%);
        transform: scale(1.08) rotate(-8deg);
      }

      #about-modal {
        display: none;
        position: fixed;
        z-index: 20000;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background: rgba(89,85,221,0.92);
        backdrop-filter: blur(6px);
        color: #fff;
        align-items: center;
        justify-content: center;
      }
      #about-modal-content {
        background: linear-gradient(120deg, #00eaff 0%, #5955DD 100%);
        color: #fff;
        border-radius: 18px;
        max-width: 90vw;
        width: 400px;
        margin: auto;
        padding: 32px 24px 24px 24px;
        box-shadow: 0 8px 32px #5955DD88;
        position: relative;
        text-align: center;
        animation: fadeIn 0.7s;
        border: 2.5px solid #00eaff;
      }
      #about-modal-content h2 {
        margin-top: 0;
        font-size: 2rem;
        color: #fff;
        letter-spacing: 1px;
        text-shadow: 0 2px 12px #5955DD88;
      }
      #about-modal-content p {
        font-size: 1.08rem;
        margin: 18px 0 22px 0;
      }
      #about-modal-content a {
        display: inline-block;
        margin-bottom: 18px;
        color: #fff;
        background: #5955DD;
        border-radius: 8px;
        padding: 10px 22px;
        font-weight: bold;
        text-decoration: none;
        box-shadow: 0 2px 8px #5955DD55;
        transition: background 0.2s, color 0.2s;
        border: 2px solid #00eaff;
      }
      #about-modal-content a:hover {
        background: #00eaff;
        color: #5955DD;
      }
      #about-modal-content button {
        margin-top: 10px;
        background: #00eaff;
        color: #5955DD;
        border: none;
        border-radius: 8px;
        font-size: 1rem;
        font-weight: bold;
        padding: 8px 20px;
        cursor: pointer;
        box-shadow: 0 2px 8px #5955DD44;
        border: 2px solid #5955DD;
        transition: background 0.2s, color 0.2s;
      }
      #about-modal-content button:hover {
        background: #5955DD;
        color: #fff;
      }
      @media (max-width: 600px) {
        .ui-panel {
          flex-wrap: wrap;
          justify-content: center;
          padding: 10px 8px;
          gap: 10px;
        }

        .ui-panel button {
          font-size: 1.3rem;
          width: 38px;
          height: 38px;
        }
        .ui-panel-label {
          font-size: 0.85rem;
          padding: 2px 8px;
          top: -28px;
        }
        .about-fab {
          top: 12px;
          right: 12px;
          width: 44px;
          height: 44px;
          font-size: 1.3rem;
        }
        #about-modal-content {
          width: 95vw;
          padding: 18px 8px 16px 8px;
        }
      }
    </style>
  </head>

  <body>
    <!-- Pantalla de presentación -->
    <div id="loading-screen">
      <div class="logo-container">
        <h1 class="title">Game For Gamers</h1>
        <div class="subtitle">¡Bienvenido a la experiencia AR!</div>
        <div class="powered">Powered by <strong>Game for Reality</strong></div>
        <div class="spinner"></div>
      </div>
      <audio id="intro-audio" preload="auto">
        <source src="pacma.mp3" type="audio/mpeg">
      </audio>
    </div>

    <!-- Botón flotante "Sobre la empresa" -->
    <button class="about-fab" id="about-fab" title="Sobre la empresa">
      <i class="fas fa-info"></i>
    </button>

    <!-- Modal Sobre la Empresa -->
    <div id="about-modal">
      <div id="about-modal-content">
        <h2>Sobre Game for Reality</h2>
        <p>
          Somos <b>Game for Reality</b>, una empresa dedicada a crear experiencias interactivas de <b>realidad aumentada</b> y virtual.<br>
          Nuestra misión es acercar la tecnología inmersiva a la vida diaria, haciendo que aprender, jugar y explorar sea más divertido y accesible.<br>
          <span style="color:#00ffc6;">¡Descubre el futuro con nosotros!</span>
        </p>
        <a href="https://g4g.fun/ver_detalles.php" target="_blank">Ir al sitio principal</a>
        <br>
        <button onclick="closeAbout()">Cerrar</button>
      </div>
    </div>

    <!-- Controles -->
    <div class="ui-panel">
      <button onclick="zoomIn()" title="Acercar" tabindex="1">
        <i class="fas fa-search-plus"></i>
        <span class="ui-panel-label">Acercar</span>
      </button>
      <button onclick="zoomOut()" title="Alejar" tabindex="2">
        <i class="fas fa-search-minus"></i>
        <span class="ui-panel-label">Alejar</span>
      </button>
      <button onclick="rotateLeft()" title="Girar izquierda" tabindex="3">
        <i class="fas fa-undo-alt"></i>
        <span class="ui-panel-label">Girar izquierda</span>
      </button>
      <button onclick="rotateRight()" title="Girar derecha" tabindex="4">
        <i class="fas fa-redo-alt"></i>
        <span class="ui-panel-label">Girar derecha</span>
      </button>
      <button onclick="rotateUp()" title="Inclinar arriba" tabindex="5">
        <i class="fas fa-arrow-up"></i>
        <span class="ui-panel-label">Inclinar arriba</span>
      </button>
      <button onclick="rotateDown()" title="Inclinar abajo" tabindex="6">
        <i class="fas fa-arrow-down"></i>
        <span class="ui-panel-label">Inclinar abajo</span>
      </button>
    </div>

<a-scene 
  vr-mode-ui="enabled: false"
  embedded
  arjs="sourceType: webcam; debugUIEnabled: false;">
  
  <a-assets>
    <a-asset-item id="modelo3d" src="Gamepad.glb"></a-asset-item>
  </a-assets>

  <!-- Entidad flotante (puedes ajustar la posición) -->
  <a-entity 
    id="modeloZoom"
    gltf-model="#modelo3d"
    position="0 0 -1.5"  <!-- 1.5 metros frente a la cámara -->
    scale="0.5 0.5 0.5"
    grabbable
    stretchable
    rotatable>
  </a-entity>

  <a-entity camera></a-entity>
</a-scene>


    <!-- Funcionalidad -->
    <script>
      const modelo = document.querySelector('#modeloZoom');
      const audio = document.getElementById('intro-audio');

      function zoomIn() {
        modelo.object3D.scale.multiplyScalar(1.1);
      }

      function zoomOut() {
        modelo.object3D.scale.multiplyScalar(0.9);
      }

      function rotateLeft() {
        modelo.object3D.rotation.y += THREE.Math.degToRad(15);
      }

      function rotateRight() {
        modelo.object3D.rotation.y -= THREE.Math.degToRad(15);
      }

      function rotateUp() {
        modelo.object3D.rotation.x += THREE.Math.degToRad(15);
      }

      function rotateDown() {
        modelo.object3D.rotation.x -= THREE.Math.degToRad(15);
      }

      let sceneReady = false;
      let minTimePassed = false;

      setTimeout(() => {
        minTimePassed = true;
        if (sceneReady) hideLoading();
      }, 5000);

      document.querySelector('a-scene').addEventListener('loaded', () => {
        sceneReady = true;
        if (minTimePassed) hideLoading();
      });

      // Reproduce audio al tocar pantalla (requerido por móviles)
      window.addEventListener('click', () => {
        if (audio && audio.paused) {
          audio.play().catch(e => console.warn("Autoplay error:", e));
        }
      });

      window.addEventListener('load', () => {
        audio.play().catch(() => {
          // En móviles, solo se podrá tras interacción del usuario
        });
      });

      function hideLoading() {
        const loadingScreen = document.getElementById('loading-screen');
        loadingScreen.style.opacity = 0;
        setTimeout(() => loadingScreen.style.display = 'none', 500);
      }

      // Modal "Sobre la empresa"
      document.getElementById('about-fab').onclick = function() {
        document.getElementById('about-modal').style.display = 'flex';
      };
      function closeAbout() {
        document.getElementById('about-modal').style.display = 'none';
      }
    </script>
  </body>
</html>

