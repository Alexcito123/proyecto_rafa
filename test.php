<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
  <title>AR Realidad Aumentada - Detección de Planos</title>
  <script src="https://aframe.io/releases/1.4.0/aframe.min.js"></script>
  <script src="https://cdn.jsdelivr.net/gh/AR-js-org/AR.js/aframe/build/aframe-ar.min.js"></script>
  <style>
    * {
      box-sizing: border-box;
    }
    
    body { 
      margin: 0; 
      padding: 0;
      overflow: hidden; 
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Arial, sans-serif; 
      background: #000; 
      color: #fff;
      touch-action: manipulation;
      -webkit-touch-callout: none;
      -webkit-user-select: none;
      user-select: none;
    }
    
    #arjs-video {
      position: fixed !important;
      top: 0 !important;
      left: 0 !important;
      width: 100% !important;
      height: 100% !important;
      z-index: -1 !important;
      object-fit: cover !important;
      display: block !important;
      visibility: visible !important;
      opacity: 1 !important;
    }
    
    #permission-request {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.9);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      z-index: 2000;
      text-align: center;
    }
    
    #permission-request h2 {
      color: #00D4FF;
      margin-bottom: 20px;
      font-size: 24px;
    }
    
    #permission-request p {
      color: #fff;
      margin-bottom: 30px;
      font-size: 16px;
      max-width: 300px;
    }
    
    #enable-camera {
      background: linear-gradient(135deg, #00D4FF, #0099CC);
      border: none;
      padding: 15px 30px;
      border-radius: 25px;
      color: white;
      font-weight: 600;
      font-size: 16px;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(0,212,255,0.3);
    }
    
    #enable-camera:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(0,212,255,0.4);
    }
    
    #status {
      position: fixed;
      top: 20px;
      left: 20px;
      background: rgba(0,0,0,0.8);
      backdrop-filter: blur(10px);
      padding: 12px 16px;
      border-radius: 20px;
      font-size: 14px;
      z-index: 1000;
      color: #fff;
      border: 1px solid rgba(255,255,255,0.1);
      box-shadow: 0 4px 20px rgba(0,0,0,0.3);
      max-width: 280px;
      word-wrap: break-word;
    }
    
    #instructions {
      position: fixed;
      top: 20px;
      right: 20px;
      background: rgba(0,0,0,0.8);
      backdrop-filter: blur(10px);
      padding: 16px;
      border-radius: 20px;
      max-width: 200px;
      font-size: 12px;
      z-index: 1000;
      color: #fff;
      border: 1px solid rgba(255,255,255,0.1);
      box-shadow: 0 4px 20px rgba(0,0,0,0.3);
    }
    
    #instructions h4 {
      margin: 0 0 8px 0;
      color: #00D4FF;
      font-size: 13px;
    }
    
    #instructions p {
      margin: 3px 0;
      opacity: 0.9;
      font-size: 11px;
    }
    
    #controls {
      position: fixed;
      bottom: 30px;
      left: 50%;
      transform: translateX(-50%);
      background: rgba(0,0,0,0.8);
      backdrop-filter: blur(10px);
      padding: 16px;
      border-radius: 25px;
      display: flex;
      gap: 12px;
      z-index: 1000;
      border: 1px solid rgba(255,255,255,0.1);
      box-shadow: 0 4px 20px rgba(0,0,0,0.3);
    }
    
    .control-btn {
      background: linear-gradient(135deg, #00D4FF, #0099CC);
      border: none;
      padding: 12px 16px;
      border-radius: 15px;
      color: white;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      font-size: 13px;
      box-shadow: 0 2px 8px rgba(0,212,255,0.3);
      touch-action: manipulation;
    }
    
    .control-btn:active {
      transform: scale(0.95);
    }
    
    .control-btn:disabled {
      background: #555;
      cursor: not-allowed;
      transform: none;
      box-shadow: none;
    }
    
    .secondary-btn {
      background: linear-gradient(135deg, #FF6B6B, #FF5252);
      box-shadow: 0 2px 8px rgba(255,107,107,0.3);
    }
    
    .scale-controls {
      position: fixed;
      bottom: 30px;
      right: 30px;
      background: rgba(0,0,0,0.8);
      backdrop-filter: blur(10px);
      padding: 12px;
      border-radius: 20px;
      display: flex;
      flex-direction: column;
      gap: 8px;
      z-index: 1000;
      border: 1px solid rgba(255,255,255,0.1);
      box-shadow: 0 4px 20px rgba(0,0,0,0.3);
    }
    
    .scale-btn {
      background: linear-gradient(135deg, #4CAF50, #45A049);
      border: none;
      padding: 8px 12px;
      border-radius: 12px;
      color: white;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      font-size: 12px;
      box-shadow: 0 2px 6px rgba(76,175,80,0.3);
      touch-action: manipulation;
    }
    
    .scale-btn:active {
      transform: scale(0.95);
    }
    
    .detection-indicator {
      position: fixed;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      background: rgba(0,212,255,0.1);
      border: 2px solid #00D4FF;
      border-radius: 50%;
      width: 60px;
      height: 60px;
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 500;
      animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
      0%, 100% { transform: translate(-50%, -50%) scale(1); opacity: 0.7; }
      50% { transform: translate(-50%, -50%) scale(1.1); opacity: 1; }
    }
    
    .hidden { display: none !important; }
    
    @media (max-width: 480px) {
      #instructions {
        max-width: 160px;
        font-size: 11px;
        padding: 12px;
      }
      
      #status {
        max-width: 200px;
        font-size: 12px;
      }
      
      .control-btn {
        padding: 10px 12px;
        font-size: 12px;
      }
    }
  </style>
</head>
<body>

  <!-- Pantalla de solicitud de permisos -->
  <div id="permission-request">
    <h2>📱 AR Camera Access</h2>
    <p>Para usar la realidad aumentada, necesitamos acceso a tu cámara.</p>
    <p id="status-message">Haz clic en el botón para continuar.</p>
    <button id="enable-camera">🚀 Iniciar AR</button>
    <div id="debug-info" style="margin-top: 20px; font-size: 12px; color: #ccc;">
      <p>Protocolo: <span id="protocol-info"></span></p>
      <p>Navegador: <span id="browser-info"></span></p>
    </div>
  </div>

  <div id="status" class="hidden">
    <span id="detect-status">🔍 Iniciando cámara...</span>
  </div>

  <div id="instructions" class="hidden">
    <h4>📱 Instrucciones AR</h4>
    <p>1. Apunta a una superficie plana</p>
    <p>2. Mantén el teléfono estable</p>
    <p>3. El producto aparecerá automáticamente</p>
    <p>4. Toca para interactuar</p>
  </div>

  <div id="detection-indicator" class="detection-indicator hidden">
    <span style="color: #00D4FF; font-size: 24px;">📍</span>
  </div>

  <div id="controls" class="hidden">
    <button id="reset-model" class="control-btn secondary-btn">🔄 Reiniciar</button>
    <button id="toggle-fix" class="control-btn">📌 Fijar</button>
  </div>

  <div id="scale-controls" class="scale-controls hidden">
    <button id="scale-up" class="scale-btn">🔍 +</button>
    <button id="scale-down" class="scale-btn">🔍 -</button>
  </div>

  <a-scene 
    id="scene"
    class="hidden"
    embedded 
    arjs="sourceType: webcam; debugUIEnabled: false; detectionMode: mono_and_matrix; matrixCodeType: 3x3; trackingMethod: best; sourceWidth: 640; sourceHeight: 480; displayWidth: 640; displayHeight: 480;" 
    vr-mode-ui="enabled: false" 
    renderer="logarithmicDepthBuffer: true; antialias: true; alpha: true; colorManagement: true; precision: medium;"
    gesture-detector
    raycaster="objects: .clickable"
    background="color: transparent"
    loading-screen="enabled: false">
    
    <a-assets>
      <a-asset-item id="gamepad-model" src="Gamepad.glb"></a-asset-item>
    </a-assets>

    <!-- Iluminación optimizada para AR -->
    <a-light type="ambient" color="#ffffff" intensity="0.6"></a-light>
    <a-light type="directional" color="#ffffff" intensity="0.8" position="2 4 2" shadow="cast: true"></a-light>

    <!-- Plano invisible para detección de toque -->
    <a-plane 
      id="ground-plane" 
      position="0 0 -2" 
      rotation="-90 0 0" 
      width="10" 
      height="10" 
      color="#000" 
      opacity="0.001" 
      class="clickable"
      raycaster-listener>
    </a-plane>

    <!-- Indicador de detección de plano -->
    <a-ring 
      id="plane-indicator" 
      color="#00D4FF" 
      position="0 0.01 -2" 
      rotation="-90 0 0" 
      radius-inner="0.05" 
      radius-outer="0.1" 
      visible="false" 
      opacity="0.8"
      animation="property: rotation; to: -90 360 0; loop: true; dur: 3000; easing: linear">
    </a-ring>

    <!-- Modelo 3D del producto que sigue la cámara -->
    <a-entity 
      id="product-model" 
      gltf-model="#gamepad-model" 
      scale="0.3 0.3 0.3" 
      position="0 -0.5 -1.5" 
      rotation="0 0 0" 
      visible="false"
      shadow="cast: true; receive: true"
      gesture-handler
      class="clickable"
      animation-mixer
      follow-camera>
    </a-entity>

    <!-- Cámara con controles mejorados -->
    <a-camera 
      id="camera" 
      look-controls="enabled: true; pointerLockEnabled: false; touchEnabled: true; magicWindowTrackingEnabled: true"
      wasd-controls="enabled: false"
      position="0 1.6 0"
      cursor="rayOrigin: mouse; fuse: false"
      camera-controls>
    </a-camera>
  </a-scene>

<script>
  // Componente para que el modelo siga la cámara
  AFRAME.registerComponent('follow-camera', {
    init: function() {
      this.camera = document.querySelector('#camera');
      this.basePosition = new THREE.Vector3(0, -0.5, -1.5);
      this.currentPosition = new THREE.Vector3();
    },
    
    tick: function() {
      if (!this.camera || !modelVisible) return;
      
      // Obtener posición y rotación de la cámara
      const cameraPosition = this.camera.getAttribute('position');
      const cameraRotation = this.camera.getAttribute('rotation');
      
      // Calcular nueva posición del modelo relativa a la cámara
      const forward = new THREE.Vector3(0, 0, -1.5);
      const cameraQuaternion = new THREE.Quaternion();
      cameraQuaternion.setFromEuler(new THREE.Euler(
        THREE.MathUtils.degToRad(cameraRotation.x),
        THREE.MathUtils.degToRad(cameraRotation.y),
        THREE.MathUtils.degToRad(cameraRotation.z)
      ));
      
      forward.applyQuaternion(cameraQuaternion);
      
      this.currentPosition.copy(cameraPosition);
      this.currentPosition.add(forward);
      this.currentPosition.y = cameraPosition.y - 0.5;
      
      // Actualizar posición del modelo
      this.el.setAttribute('position', this.currentPosition);
      
      // Hacer que el modelo mire hacia la cámara
      this.el.object3D.lookAt(
        cameraPosition.x,
        cameraPosition.y,
        cameraPosition.z
      );
    }
  });

  // Componente para controles de cámara mejorados
  AFRAME.registerComponent('camera-controls', {
    init: function() {
      this.el.addEventListener('componentchanged', (evt) => {
        if (evt.detail.name === 'position' || evt.detail.name === 'rotation') {
          // Actualizar status cuando la cámara se mueve
          if (modelVisible) {
            detectStatus.textContent = '🎮 Producto siguiendo cámara';
            detectStatus.style.color = '#4CAF50';
          }
        }
      });
    }
  });

  // Componente para detectar toques en el plano
  AFRAME.registerComponent('raycaster-listener', {
    init: function() {
      this.el.addEventListener('click', (evt) => {
        if (!modelVisible) {
          const intersection = evt.detail.intersection;
          if (intersection) {
            placeModelAt(intersection.point);
          }
        }
      });
    }
  });
  // Componente para detectar gestos táctiles
  AFRAME.registerComponent('gesture-detector', {
    init: function() {
      this.handleTouchStart = this.handleTouchStart.bind(this);
      this.handleTouchMove = this.handleTouchMove.bind(this);
      this.handleTouchEnd = this.handleTouchEnd.bind(this);
      
      this.el.addEventListener('touchstart', this.handleTouchStart);
      this.el.addEventListener('touchmove', this.handleTouchMove);
      this.el.addEventListener('touchend', this.handleTouchEnd);
      
      this.startY = null;
      this.startX = null;
      this.isDragging = false;
    },
    
    handleTouchStart: function(event) {
      if (event.touches.length === 1 && modelVisible) {
        this.isDragging = true;
        this.startX = event.touches[0].clientX;
        this.startY = event.touches[0].clientY;
      }
    },
    
    handleTouchMove: function(event) {
      if (!this.isDragging || !modelVisible || isFixed) return;
      
      const deltaX = event.touches[0].clientX - this.startX;
      const deltaY = event.touches[0].clientY - this.startY;
      
      // Rotar el modelo basado en el movimiento táctil
      modelRotation.y += deltaX * 0.5;
      modelRotation.x += -deltaY * 0.3;
      
      // Limitar rotación vertical
      modelRotation.x = Math.max(-45, Math.min(45, modelRotation.x));
      
      updateProductModel();
      
      this.startX = event.touches[0].clientX;
      this.startY = event.touches[0].clientY;
    },
    
    handleTouchEnd: function(event) {
      this.isDragging = false;
    }
  });

  // Variables del sistema
  const permissionRequest = document.getElementById('permission-request');
  const enableCameraBtn = document.getElementById('enable-camera');
  const productModel = document.getElementById('product-model');
  const planeIndicator = document.getElementById('plane-indicator');
  const detectStatus = document.getElementById('detect-status');
  const scene = document.getElementById('scene');
  const detectionIndicator = document.getElementById('detection-indicator');
  const scaleControls = document.getElementById('scale-controls');
  const statusDiv = document.getElementById('status');
  const instructionsDiv = document.getElementById('instructions');
  const controlsDiv = document.getElementById('controls');

  // Estado del modelo
  let modelPosition = { x: 0, y: -0.5, z: -1.5 };
  let modelRotation = { x: 0, y: 0, z: 0 };
  let modelScale = { x: 0.3, y: 0.3, z: 0.3 };
  let isFixed = false;
  let modelVisible = false;
  let planeDetected = false;
  let cameraEnabled = false;
  let arInitialized = false;

  // Función para verificar si es dispositivo móvil
  function isMobile() {
    return /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
  }

  // Función para verificar soporte de cámara
  function checkCameraSupport() {
    return !!(navigator.mediaDevices && navigator.mediaDevices.getUserMedia);
  }

  // Función para habilitar la cámara - Versión simplificada
  function enableCamera() {
    console.log('Iniciando proceso de cámara...');
    
    enableCameraBtn.textContent = '⏳ Iniciando AR...';
    enableCameraBtn.disabled = true;
    
    const statusMessage = document.getElementById('status-message');
    statusMessage.textContent = 'Inicializando AR.js...';
    
    // Mostrar información de debug
    document.getElementById('protocol-info').textContent = location.protocol;
    document.getElementById('browser-info').textContent = navigator.userAgent.substring(0, 50) + '...';
    
    // Simplemente activar AR.js directamente
    setTimeout(() => {
      initializeAR();
    }, 1000);
  }

  // Función para inicializar AR directamente
  function initializeAR() {
    console.log('Inicializando AR...');
    
    // Ocultar pantalla de permisos
    permissionRequest.style.display = 'none';
    
    // Mostrar scene
    scene.classList.remove('hidden');
    statusDiv.classList.remove('hidden');
    instructionsDiv.classList.remove('hidden');
    controlsDiv.classList.remove('hidden');
    
    detectStatus.textContent = '🎥 Iniciando cámara AR...';
    detectStatus.style.color = '#FFB74D';
    
    // Marcar como inicializado
    arInitialized = true;
    cameraEnabled = true;
    
    // Esperar a que AR.js cargue
    setTimeout(() => {
      checkARStatus();
    }, 3000);
  }

  // Función para verificar estado de AR
  function checkARStatus() {
    const video = document.querySelector('video');
    
    if (video && video.srcObject) {
      console.log('Video encontrado y activo');
      detectStatus.textContent = '📹 AR activo - Buscando superficie...';
      detectStatus.style.color = '#4CAF50';
      
      // Iniciar simulación de detección
      setTimeout(() => {
        simulatePlaneDetection();
      }, 2000);
    } else {
      console.log('Video no encontrado, reintentando...');
      detectStatus.textContent = '⚠️ Activando cámara...';
      detectStatus.style.color = '#FF9800';
      
      // Reintentar
      setTimeout(() => {
        checkARStatus();
      }, 2000);
    }
  }

  // Función para manejar éxito de cámara - Simplificada
  function handleCameraSuccess(stream) {
    console.log('Cámara activada exitosamente');
    cameraEnabled = true;
    window.currentStream = stream;
  }

  // Función para manejar errores de cámara - Simplificada
  function handleCameraError(error) {
    console.error('Error accessing camera:', error);
    enableCameraBtn.textContent = '❌ Error - Intentar de nuevo';
    enableCameraBtn.disabled = false;
    
    const statusMessage = document.getElementById('status-message');
    statusMessage.textContent = 'Error al acceder a la cámara. Intenta de nuevo.';
    statusMessage.style.color = '#FF5252';
  }

  // Función para inicializar AR - Removida (ya no necesaria)
  // La función initializeAR ahora está arriba y es más simple

  // Verificar protocolo HTTPS - Simplificado
  function checkHTTPS() {
    const isSecure = location.protocol === 'https:' || 
                    location.hostname === 'localhost' || 
                    location.hostname === '127.0.0.1';
    
    if (!isSecure && !location.hostname.includes('192.168.')) {
      const statusMessage = document.getElementById('status-message');
      statusMessage.innerHTML = '⚠️ Necesitas HTTPS para la cámara. Usa <strong>https://</strong> o <strong>localhost</strong>';
      statusMessage.style.color = '#FF9800';
      enableCameraBtn.textContent = '⚠️ HTTPS Requerido';
      enableCameraBtn.disabled = true;
      return false;
    }
    return true;
  }

  // Simulación de detección de plano más realista
  function simulatePlaneDetection() {
    setTimeout(() => {
      if (!modelVisible) {
        planeDetected = true;
        planeIndicator.setAttribute('visible', true);
        detectStatus.textContent = "✅ Superficie detectada - Toca para colocar";
        detectStatus.style.color = '#00D4FF';
        detectionIndicator.classList.remove('hidden');
        
        // Auto-colocar el modelo después de 2 segundos
        setTimeout(() => {
          if (!modelVisible) {
            placeModelAt(modelPosition);
          }
        }, 2000);
      }
    }, 3000);
  }

  // Función para colocar el modelo en una posición específica
  function placeModelAt(position) {
    if (!modelVisible) {
      // Posicionar el modelo relativamente a la cámara
      const camera = document.querySelector('#camera');
      const cameraPos = camera.getAttribute('position');
      
      // Colocar el modelo frente a la cámara
      modelPosition = {
        x: cameraPos.x,
        y: cameraPos.y - 0.5,
        z: cameraPos.z - 1.5
      };
      
      productModel.setAttribute('visible', true);
      productModel.setAttribute('position', modelPosition);
      planeIndicator.setAttribute('visible', false);
      detectionIndicator.classList.add('hidden');
      scaleControls.classList.remove('hidden');
      
      modelVisible = true;
      detectStatus.textContent = "🎮 Producto siguiendo cámara - Mueve el teléfono";
      detectStatus.style.color = '#4CAF50';
      
      // Animación de aparición
      productModel.setAttribute('animation', 'property: scale; from: 0.1 0.1 0.1; to: 0.3 0.3 0.3; dur: 500');
      
      // Asegurar que el componente follow-camera esté activo
      productModel.setAttribute('follow-camera', '');
    }
  }

  // Función para actualizar el modelo
  function updateProductModel() {
    productModel.setAttribute('position', modelPosition);
    productModel.setAttribute('rotation', `${modelRotation.x} ${modelRotation.y} ${modelRotation.z}`);
    productModel.setAttribute('scale', modelScale);
  }

  // Función para resetear
  function resetModel() {
    productModel.setAttribute('visible', false);
    planeIndicator.setAttribute('visible', false);
    detectionIndicator.classList.add('hidden');
    scaleControls.classList.add('hidden');
    
    modelVisible = false;
    isFixed = false;
    planeDetected = false;
    
    modelPosition = { x: 0, y: -0.5, z: -1.5 };
    modelRotation = { x: 0, y: 0, z: 0 };
    modelScale = { x: 0.3, y: 0.3, z: 0.3 };
    
    detectStatus.textContent = "🔍 Buscando superficie...";
    detectStatus.style.color = '#FFB74D';
    
    // Reiniciar detección
    setTimeout(() => simulatePlaneDetection(), 1000);
  }

  // Función para alternar fijación
  function toggleFix() {
    if (modelVisible) {
      isFixed = !isFixed;
      const btn = document.getElementById('toggle-fix');
      btn.textContent = isFixed ? '🔒 Fijado' : '📌 Fijar';
      btn.style.background = isFixed ? 'linear-gradient(135deg, #FF6B6B, #FF5252)' : 'linear-gradient(135deg, #00D4FF, #0099CC)';
      
      detectStatus.textContent = isFixed ? "🔒 Modelo fijado" : "🎮 Modelo libre";
    }
  }

  // Funciones de escala
  function scaleUp() {
    if (modelVisible && !isFixed) {
      modelScale.x = Math.min(modelScale.x + 0.1, 0.8);
      modelScale.y = Math.min(modelScale.y + 0.1, 0.8);
      modelScale.z = Math.min(modelScale.z + 0.1, 0.8);
      productModel.setAttribute('scale', modelScale);
    }
  }

  function scaleDown() {
    if (modelVisible && !isFixed) {
      modelScale.x = Math.max(modelScale.x - 0.1, 0.1);
      modelScale.y = Math.max(modelScale.y - 0.1, 0.1);
      modelScale.z = Math.max(modelScale.z - 0.1, 0.1);
      productModel.setAttribute('scale', modelScale);
    }
  }

  // Event listeners para botones
  enableCameraBtn.addEventListener('click', enableCamera);
  document.getElementById('reset-model').addEventListener('click', resetModel);
  document.getElementById('toggle-fix').addEventListener('click', toggleFix);
  document.getElementById('scale-up').addEventListener('click', scaleUp);
  document.getElementById('scale-down').addEventListener('click', scaleDown);

  // Inicialización cuando AR.js está listo
  scene.addEventListener('loaded', function() {
    if (cameraEnabled && !arInitialized) {
      initializeAR();
    }
  });

  // Manejar eventos de AR.js
  scene.addEventListener('arjs-video-loaded', function() {
    if (cameraEnabled) {
      detectStatus.textContent = '� Video AR cargado ✔';
      detectStatus.style.color = '#4CAF50';
    }
  });

  // Verificar protocolo HTTPS con más opciones
  function checkHTTPS() {
    const isSecure = location.protocol === 'https:' || 
                    location.hostname === 'localhost' || 
                    location.hostname === '127.0.0.1' ||
                    location.hostname.includes('192.168.') ||
                    location.hostname.includes('10.0.') ||
                    location.hostname.includes('172.') ||
                    location.hostname.endsWith('.local');
    
    if (!isSecure) {
      permissionRequest.innerHTML = `
        <h2>⚠️ HTTPS Requerido</h2>
        <p>Esta aplicación necesita HTTPS para acceder a la cámara en la mayoría de navegadores.</p>
        <p><strong>Opciones:</strong></p>
        <ul style="text-align: left; max-width: 300px;">
          <li>Usa <strong>https://</strong> en lugar de http://</li>
          <li>Usa <strong>localhost</strong> para desarrollo</li>
          <li>Configura un servidor local con HTTPS</li>
          <li>Despliega en un servidor con certificado SSL</li>
        </ul>
        <button onclick="location.reload()" style="background: linear-gradient(135deg, #00D4FF, #0099CC); border: none; padding: 12px 24px; border-radius: 20px; color: white; font-weight: 600; cursor: pointer; margin-top: 10px;">
          🔄 Reintentar
        </button>
      `;
      return false;
    }
    return true;
  }

  // Función removida - ya no es necesaria
  // La inicialización ahora se hace directamente en el evento 'load'

  // Inicialización cuando AR.js está listo
  scene.addEventListener('loaded', function() {
    console.log('Scene loaded event fired');
    if (cameraEnabled && !arInitialized) {
      initializeAR();
    }
  });

  // Manejar eventos de AR.js
  scene.addEventListener('arjs-video-loaded', function() {
    console.log('AR.js video loaded');
    if (cameraEnabled) {
      detectStatus.textContent = '📱 Video AR cargado ✔';
      detectStatus.style.color = '#4CAF50';
    }
  });

  // Agregar más eventos de AR.js para debugging
  scene.addEventListener('arjs-video-loaded', function() {
    console.log('AR.js video loaded successfully');
  });

  scene.addEventListener('arjs-nft-loaded', function() {
    console.log('AR.js NFT loaded');
  });

  // Limpiar recursos al salir
  window.addEventListener('beforeunload', function() {
    if (window.currentStream) {
      window.currentStream.getTracks().forEach(track => track.stop());
    }
  });

  // Manejo de errores globales mejorado
  window.addEventListener('error', function(event) {
    console.error('Error en la aplicación:', event.error);
    if (detectStatus) {
      detectStatus.textContent = '❌ Error: ' + (event.error.message || 'Error desconocido');
      detectStatus.style.color = '#FF5252';
    }
  });

  // Debugging para navegadores
  console.log('Navegador:', navigator.userAgent);
  console.log('Soporte de cámara:', checkCameraSupport());
  console.log('Es móvil:', isMobile());

  // Inicialización cuando se carga la página
  window.addEventListener('load', function() {
    console.log('Página cargada, inicializando app...');
    
    // Mostrar información de debug
    document.getElementById('protocol-info').textContent = location.protocol + '//' + location.hostname;
    document.getElementById('browser-info').textContent = navigator.userAgent.includes('Chrome') ? 'Chrome' : 
                                                        navigator.userAgent.includes('Firefox') ? 'Firefox' : 
                                                        navigator.userAgent.includes('Safari') ? 'Safari' : 'Otro';
    
    // Verificar HTTPS
    if (!checkHTTPS()) {
      return;
    }
    
    // Mostrar pantalla de permisos
    permissionRequest.style.display = 'flex';
    console.log('Aplicación inicializada correctamente');
  });

  // Prevenir zoom en dispositivos móviles
  document.addEventListener('touchstart', function(event) {
    if (event.touches.length > 1) {
      event.preventDefault();
    }
  });

  let lastTouchEnd = 0;
  document.addEventListener('touchend', function(event) {
    const now = (new Date()).getTime();
    if (now - lastTouchEnd <= 300) {
      event.preventDefault();
    }
    lastTouchEnd = now;
  }, false);

  // Controles de teclado (para testing en escritorio)
  document.addEventListener('keydown', function(event) {
    if (!cameraEnabled || !modelVisible || isFixed) return;
    
    switch(event.key) {
      case 'r':
      case 'R':
        resetModel();
        break;
      case ' ':
        event.preventDefault();
        toggleFix();
        break;
      case '+':
        scaleUp();
        break;
      case '-':
        scaleDown();
        break;
    }
  });

</script>

</body>
</html>
