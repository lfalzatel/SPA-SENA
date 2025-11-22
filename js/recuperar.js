// ============================================
// RECUPERAR CONTRASEÑA - MADANGEL SPA
// JavaScript mejorado con interactividad
// ============================================

(function () {
  "use strict";

  // ============================================
  // CONFIGURACIÓN
  // ============================================

  const CONFIG = {
    autoCloseDelay: 3000,
    redirectDelay: 5000,
    animationDuration: 500,
  };

  // ============================================
  // MANEJO DE MENSAJE DE ÉXITO
  // ============================================

  const statusMessage = document.getElementById("status-ok");

  if (statusMessage) {
    console.log("✅ Mensaje de éxito detectado");

    // Intentar cerrar la ventana si fue abierta por script
    try {
      setTimeout(() => {
        window.close();
      }, CONFIG.autoCloseDelay);
    } catch (e) {
      console.log("⚠️ No se pudo cerrar automáticamente la ventana");
    }

    // Crear botón de cierre manual como fallback
    setTimeout(() => {
      createCloseButton();
    }, 1000);

    // Redirección final como último recurso
    setTimeout(() => {
      console.log("🔄 Redirigiendo al login...");
      window.location.href = "../login.php";
    }, CONFIG.redirectDelay);
  }

  // ============================================
  // CREAR BOTÓN DE CIERRE
  // ============================================

  function createCloseButton() {
    const footer = document.querySelector(".form-footer");
    if (!footer) return;

    const closeButton = document.createElement("button");
    closeButton.textContent = "✕ Cerrar ventana";
    closeButton.className = "btn-close-window";
    closeButton.style.cssText = `
      background: linear-gradient(135deg, #4caf50, #66bb6a);
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 10px;
      font-weight: 600;
      cursor: pointer;
      margin-left: 12px;
      transition: all 0.3s ease;
      box-shadow: 0 2px 8px rgba(76, 175, 80, 0.3);
    `;

    // Efectos hover
    closeButton.onmouseenter = function () {
      this.style.transform = "translateY(-2px)";
      this.style.boxShadow = "0 4px 12px rgba(76, 175, 80, 0.4)";
    };

    closeButton.onmouseleave = function () {
      this.style.transform = "translateY(0)";
      this.style.boxShadow = "0 2px 8px rgba(76, 175, 80, 0.3)";
    };

    closeButton.onclick = function () {
      window.close();
      // Si no se puede cerrar, redirigir
      setTimeout(() => {
        window.location.href = "../login.php";
      }, 100);
    };

    footer.appendChild(closeButton);
  }

  // ============================================
  // VALIDACIÓN DE FORMULARIO
  // ============================================

  const form = document.querySelector("form");
  const emailInput = document.getElementById("email");

  if (form && emailInput) {
    // Validación en tiempo real
    emailInput.addEventListener("input", function () {
      validateEmail(this);
    });

    // Validación al enviar
    form.addEventListener("submit", function (e) {
      const submitButton = this.querySelector('button[type="submit"]');

      if (!validateEmail(emailInput)) {
        e.preventDefault();
        shakeElement(emailInput);
        return false;
      }

      // Agregar estado de carga al botón
      if (submitButton) {
        submitButton.classList.add("loading");
        submitButton.disabled = true;
        submitButton.textContent = "Enviando...";
      }
    });
  }

  // ============================================
  // FUNCIÓN DE VALIDACIÓN DE EMAIL
  // ============================================

  function validateEmail(input) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const isValid = emailRegex.test(input.value.trim());

    if (input.value.length === 0) {
      resetInputState(input);
      return true;
    }

    if (isValid) {
      setInputValid(input);
      return true;
    } else {
      setInputInvalid(input);
      return false;
    }
  }

  // ============================================
  // ESTADOS VISUALES DEL INPUT
  // ============================================

  function setInputValid(input) {
    input.style.borderColor = "#4caf50";
    input.style.background = "rgba(76, 175, 80, 0.05)";

    // Agregar checkmark
    removeValidationIcon(input);
    const checkmark = createValidationIcon("✓", "#4caf50");
    input.parentElement.appendChild(checkmark);
  }

  function setInputInvalid(input) {
    input.style.borderColor = "#f44336";
    input.style.background = "rgba(244, 67, 54, 0.05)";

    // Agregar X
    removeValidationIcon(input);
    const cross = createValidationIcon("✗", "#f44336");
    input.parentElement.appendChild(cross);
  }

  function resetInputState(input) {
    input.style.borderColor = "";
    input.style.background = "";
    removeValidationIcon(input);
  }

  function createValidationIcon(symbol, color) {
    const icon = document.createElement("span");
    icon.className = "validation-icon";
    icon.textContent = symbol;
    icon.style.cssText = `
      position: absolute;
      right: 12px;
      top: 50%;
      transform: translateY(-50%);
      color: ${color};
      font-weight: bold;
      font-size: 1.2rem;
      animation: fadeInScale 0.3s ease-out;
    `;
    return icon;
  }

  function removeValidationIcon(input) {
    const existingIcon = input.parentElement.querySelector(".validation-icon");
    if (existingIcon) {
      existingIcon.remove();
    }
  }

  // ============================================
  // ANIMACIONES
  // ============================================

  function shakeElement(element) {
    element.classList.add("shake");
    setTimeout(() => {
      element.classList.remove("shake");
    }, 500);
  }

  // ============================================
  // EFECTO DE TYPING PARA EL TÍTULO
  // ============================================

  const title = document.querySelector("h1, h2");
  if (title && title.textContent.length > 0) {
    const originalText = title.textContent;
    title.textContent = "";
    let index = 0;

    function typeWriter() {
      if (index < originalText.length) {
        title.textContent += originalText.charAt(index);
        index++;
        setTimeout(typeWriter, 50);
      }
    }

    setTimeout(typeWriter, 300);
  }

  // ============================================
  // AGREGAR ANIMACIÓN CSS PARA SHAKE
  // ============================================

  if (!document.getElementById("shake-animation")) {
    const style = document.createElement("style");
    style.id = "shake-animation";
    style.textContent = `
      @keyframes shake {
        0%, 100% { transform: translateX(0); }
        10%, 30%, 50%, 70%, 90% { transform: translateX(-8px); }
        20%, 40%, 60%, 80% { transform: translateX(8px); }
      }
      
      @keyframes fadeInScale {
        from {
          opacity: 0;
          transform: translateY(-50%) scale(0.5);
        }
        to {
          opacity: 1;
          transform: translateY(-50%) scale(1);
        }
      }
      
      .shake {
        animation: shake 0.5s ease-in-out;
      }
    `;
    document.head.appendChild(style);
  }

  // ============================================
  // EFECTO DE PARTÍCULAS EN EL FONDO
  // ============================================

  function createParticles() {
    const particleCount = 15;
    const container = document.body;

    for (let i = 0; i < particleCount; i++) {
      const particle = document.createElement("div");
      particle.className = "particle";

      const size = Math.random() * 6 + 2;
      const startX = Math.random() * window.innerWidth;
      const duration = Math.random() * 15 + 10;
      const delay = Math.random() * 5;

      particle.style.cssText = `
        position: fixed;
        width: ${size}px;
        height: ${size}px;
        background: rgba(76, 175, 80, 0.3);
        border-radius: 50%;
        left: ${startX}px;
        top: -20px;
        pointer-events: none;
        z-index: 0;
        animation: fall ${duration}s linear ${delay}s infinite;
      `;

      container.appendChild(particle);
    }
  }

  // Agregar animación de caída
  if (!document.getElementById("particle-animation")) {
    const style = document.createElement("style");
    style.id = "particle-animation";
    style.textContent = `
      @keyframes fall {
        to {
          transform: translateY(calc(100vh + 20px)) translateX(${
            Math.random() * 100 - 50
          }px);
          opacity: 0;
        }
      }
    `;
    document.head.appendChild(style);
  }

  // Crear partículas después de que cargue la página
  setTimeout(createParticles, 500);

  // ============================================
  // AUTO-FOCUS EN EL INPUT DE EMAIL
  // ============================================

  if (emailInput && !statusMessage) {
    setTimeout(() => {
      emailInput.focus();
    }, 500);
  }

  // ============================================
  // DETECCIÓN DE TECLADO
  // ============================================

  document.addEventListener("keydown", function (e) {
    // Enter en el input envía el formulario
    if (
      e.key === "Enter" &&
      emailInput &&
      document.activeElement === emailInput
    ) {
      form.dispatchEvent(new Event("submit"));
    }

    // Escape cierra la ventana si hay mensaje de éxito
    if (e.key === "Escape" && statusMessage) {
      window.close();
      setTimeout(() => {
        window.location.href = "../login.php";
      }, 100);
    }
  });

  // ============================================
  // CONTADOR REGRESIVO VISUAL
  // ============================================

  if (statusMessage) {
    let countdown = Math.floor(CONFIG.redirectDelay / 1000);
    const countdownElement = document.createElement("div");
    countdownElement.style.cssText = `
      margin-top: 12px;
      font-size: 0.9rem;
      color: #666;
      font-weight: 500;
    `;
    countdownElement.textContent = `Redirigiendo en ${countdown} segundos...`;
    statusMessage.parentElement.insertBefore(
      countdownElement,
      statusMessage.nextSibling
    );

    const interval = setInterval(() => {
      countdown--;
      if (countdown > 0) {
        countdownElement.textContent = `Redirigiendo en ${countdown} segundo${
          countdown !== 1 ? "s" : ""
        }...`;
      } else {
        clearInterval(interval);
        countdownElement.textContent = "Redirigiendo...";
      }
    }, 1000);
  }

  // ============================================
  // LOG DE INICIALIZACIÓN
  // ============================================

  console.log("✅ recuperar.js cargado correctamente");
  console.log("📧 Formulario de recuperación inicializado");
})();
