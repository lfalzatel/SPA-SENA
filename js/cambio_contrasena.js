// ============================================
// CAMBIO DE CONTRASEÑA - MADANGEL SPA
// JavaScript con validación en tiempo real (sin emojis)
// ============================================

(function () {
  "use strict";

  // ============================================
  // SELECTORES
  // ============================================

  const form = document.querySelector("form");
  const pass1Input = document.getElementById("pass1");
  const pass2Input = document.getElementById("pass2");

  if (!form || !pass1Input || !pass2Input) {
    console.warn("⚠️ Formulario de cambio de contraseña no encontrado");
    return;
  }

  // ============================================
  // CONFIGURACIÓN
  // ============================================

  const PASSWORD_REQUIREMENTS = {
    minLength: 8,
    requireUppercase: true,
    requireLowercase: true,
    requireNumber: true,
    requireSpecial: false,
  };

  // ============================================
  // AGREGAR BOTONES DE MOSTRAR/OCULTAR (sin emojis)
  // ============================================

  function addToggleButton(inputWrapper, passwordInput) {
    const toggleBtn = document.createElement("button");
    toggleBtn.type = "button";
    toggleBtn.className = "password-toggle";
    toggleBtn.textContent = "Mostrar";
    toggleBtn.title = "Mostrar contraseña";

    toggleBtn.addEventListener("click", function () {
      const type = passwordInput.getAttribute("type");
      if (type === "password") {
        passwordInput.setAttribute("type", "text");
        this.textContent = "Ocultar";
        this.title = "Ocultar contraseña";
      } else {
        passwordInput.setAttribute("type", "password");
        this.textContent = "Mostrar";
        this.title = "Mostrar contraseña";
      }
    });

    inputWrapper.style.position = "relative";
    inputWrapper.appendChild(toggleBtn);
  }

  // Agregar botones a ambos campos
  const wrapper1 = pass1Input.closest(".input-wrapper");
  const wrapper2 = pass2Input.closest(".input-wrapper");

  if (wrapper1) addToggleButton(wrapper1, pass1Input);
  if (wrapper2) addToggleButton(wrapper2, pass2Input);

  // ============================================
  // INDICADOR DE FORTALEZA
  // ============================================

  function createStrengthIndicator(inputWrapper) {
    const strengthBar = document.createElement("div");
    strengthBar.className = "password-strength";

    const strengthText = document.createElement("div");
    strengthText.className = "strength-text";

    inputWrapper.appendChild(strengthBar);
    inputWrapper.appendChild(strengthText);
  }

  if (wrapper1) createStrengthIndicator(wrapper1);

  // ============================================
  // REQUISITOS DE CONTRASEÑA
  // ============================================

  function createRequirementsList(inputWrapper) {
    const requirements = document.createElement("div");
    requirements.className = "password-requirements";
    requirements.innerHTML = `
      <ul>
        <li data-requirement="length">Mínimo 8 caracteres</li>
        <li data-requirement="uppercase">Al menos una mayúscula</li>
        <li data-requirement="lowercase">Al menos una minúscula</li>
        <li data-requirement="number">Al menos un número</li>
      </ul>
    `;
    inputWrapper.appendChild(requirements);
  }

  if (wrapper1) createRequirementsList(wrapper1);

  // ============================================
  // VALIDACIÓN EN TIEMPO REAL
  // ============================================

  pass1Input.addEventListener("input", function () {
    validatePasswordStrength(this.value);
    checkPasswordMatch();
  });

  pass2Input.addEventListener("input", function () {
    checkPasswordMatch();
  });

  // ============================================
  // FUNCIÓN DE VALIDACIÓN DE FORTALEZA
  // ============================================

  function validatePasswordStrength(password) {
    const requirements = {
      length: password.length >= PASSWORD_REQUIREMENTS.minLength,
      uppercase: /[A-Z]/.test(password),
      lowercase: /[a-z]/.test(password),
      number: /[0-9]/.test(password),
      special: /[!@#$%^&*(),.?":{}|<>]/.test(password),
    };

    // Actualizar requisitos visuales
    Object.keys(requirements).forEach((req) => {
      const reqElement = document.querySelector(`[data-requirement="${req}"]`);
      if (reqElement) {
        if (requirements[req]) {
          reqElement.classList.add("valid");
        } else {
          reqElement.classList.remove("valid");
        }
      }
    });

    // Calcular fortaleza
    const validCount = Object.values(requirements).filter((v) => v).length;
    let strength = "weak";
    let strengthText = "Débil";

    if (validCount >= 4) {
      strength = "strong";
      strengthText = "¡Contraseña fuerte!";
    } else if (validCount >= 3) {
      strength = "medium";
      strengthText = "Contraseña media";
    }

    // Actualizar UI
    const wrapper = pass1Input.closest(".input-wrapper");
    if (wrapper) {
      wrapper.classList.remove("weak", "medium", "strong");
      if (password.length > 0) {
        wrapper.classList.add(strength);
        const strengthTextElement = wrapper.querySelector(".strength-text");
        if (strengthTextElement) {
          strengthTextElement.textContent = strengthText;
        }
      }
    }

    return requirements;
  }

  // ============================================
  // VERIFICACIÓN DE COINCIDENCIA
  // ============================================

  function checkPasswordMatch() {
    const pass1 = pass1Input.value;
    const pass2 = pass2Input.value;
    const wrapper = pass2Input.closest(".input-wrapper");

    if (!wrapper) return;

    wrapper.classList.remove("match", "mismatch");

    if (pass2.length === 0) {
      return;
    }

    if (pass1 === pass2 && pass1.length >= PASSWORD_REQUIREMENTS.minLength) {
      wrapper.classList.add("match");
      return true;
    } else if (pass2.length >= pass1.length) {
      wrapper.classList.add("mismatch");
      shakeElement(pass2Input);
      return false;
    }

    return false;
  }

  // ============================================
  // VALIDACIÓN AL ENVIAR
  // ============================================

  form.addEventListener("submit", function (e) {
    e.preventDefault();

    const pass1 = pass1Input.value;
    const pass2 = pass2Input.value;
    const submitButton = this.querySelector('button[type="submit"]');

    // Validar longitud mínima
    if (pass1.length < PASSWORD_REQUIREMENTS.minLength) {
      showError("La contraseña debe tener al menos 8 caracteres");
      shakeElement(pass1Input);
      return false;
    }

    // Validar que coincidan
    if (pass1 !== pass2) {
      showError("Las contraseñas no coinciden");
      shakeElement(pass2Input);
      return false;
    }

    // Validar fortaleza
    const requirements = validatePasswordStrength(pass1);
    const requiredValid =
      requirements.length &&
      requirements.uppercase &&
      requirements.lowercase &&
      requirements.number;

    if (!requiredValid) {
      showError("La contraseña no cumple con los requisitos mínimos");
      shakeElement(pass1Input);
      return false;
    }

    // Todo válido - enviar formulario
    if (submitButton) {
      submitButton.classList.add("loading");
      submitButton.disabled = true;
    }

    // Simular envío (remover esto en producción)
    setTimeout(() => {
      this.submit();
    }, 500);
  });

  // ============================================
  // MOSTRAR MENSAJES DE ERROR
  // ============================================

  function showError(message) {
    // Remover error anterior si existe
    const existingError = document.querySelector(".error-message-temp");
    if (existingError) {
      existingError.remove();
    }

    // Crear nuevo mensaje de error
    const errorDiv = document.createElement("div");
    errorDiv.className = "status-msg error error-message-temp";
    errorDiv.textContent = message;
    errorDiv.style.animation = "slideDown 0.3s ease-out";

    // Insertar antes del formulario
    form.parentElement.insertBefore(errorDiv, form);

    // Remover después de 3 segundos
    setTimeout(() => {
      errorDiv.style.animation = "slideUp 0.3s ease-out";
      setTimeout(() => errorDiv.remove(), 300);
    }, 3000);
  }

  // ============================================
  // ANIMACIÓN DE SHAKE
  // ============================================

  function shakeElement(element) {
    element.classList.add("shake");
    setTimeout(() => {
      element.classList.remove("shake");
    }, 500);
  }

  // ============================================
  // COPIAR/PEGAR DESHABILITADO EN CONFIRMACIÓN
  // ============================================

  pass2Input.addEventListener("paste", function (e) {
    e.preventDefault();
    showError("Por favor escribe la contraseña nuevamente para confirmar");
  });

  // ============================================
  // INDICADOR DE CAPS LOCK
  // ============================================

  function checkCapsLock(e) {
    if (e.getModifierState && e.getModifierState("CapsLock")) {
      showCapsLockWarning(e.target);
    } else {
      hideCapsLockWarning(e.target);
    }
  }

  function showCapsLockWarning(input) {
    let warning = input.parentElement.querySelector(".caps-lock-warning");
    if (!warning) {
      warning = document.createElement("div");
      warning.className = "caps-lock-warning";
      warning.textContent = "Bloq Mayús activado";
      warning.style.cssText = `
        font-size: 0.85rem;
        color: #ff9800;
        margin-top: 6px;
        font-weight: 500;
        animation: fadeIn 0.3s ease-out;
      `;
      input.parentElement.appendChild(warning);
    }
  }

  function hideCapsLockWarning(input) {
    const warning = input.parentElement.querySelector(".caps-lock-warning");
    if (warning) {
      warning.remove();
    }
  }

  pass1Input.addEventListener("keydown", checkCapsLock);
  pass2Input.addEventListener("keydown", checkCapsLock);

  // ============================================
  // ANIMACIONES CSS ADICIONALES
  // ============================================

  if (!document.getElementById("password-animations")) {
    const style = document.createElement("style");
    style.id = "password-animations";
    style.textContent = `
      @keyframes slideDown {
        from {
          opacity: 0;
          transform: translateY(-20px);
        }
        to {
          opacity: 1;
          transform: translateY(0);
        }
      }
      
      @keyframes slideUp {
        from {
          opacity: 1;
          transform: translateY(0);
        }
        to {
          opacity: 0;
          transform: translateY(-20px);
        }
      }
      
      @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
      }
      
      .password-toggle {
        font-size: 0.75rem;
        padding: 6px 10px;
        background: rgba(76, 175, 80, 0.1);
        border-radius: 6px;
        color: var(--color-primary);
        font-weight: 600;
      }
      
      .password-toggle:hover {
        background: rgba(76, 175, 80, 0.2);
      }
    `;
    document.head.appendChild(style);
  }

  // ============================================
  // PROGRESO VISUAL EN EL TÍTULO
  // ============================================

  function updateProgress() {
    const pass1Requirements = validatePasswordStrength(pass1Input.value);
    const pass2Match = checkPasswordMatch();

    const validRequirements = Object.values(pass1Requirements).filter(
      (v) => v
    ).length;
    const totalSteps = Object.keys(pass1Requirements).length + 1;
    const completedSteps = validRequirements + (pass2Match ? 1 : 0);

    const progress = Math.round((completedSteps / totalSteps) * 100);

    if (progress > 0 && progress < 100) {
      document.title = `Cambiar contraseña (${progress}%)`;
    } else if (progress === 100) {
      document.title = "Listo para cambiar";
    } else {
      document.title = "Cambiar contraseña";
    }
  }

  pass1Input.addEventListener("input", updateProgress);
  pass2Input.addEventListener("input", updateProgress);

  // ============================================
  // AUTO-FOCUS
  // ============================================

  setTimeout(() => {
    if (pass1Input) {
      pass1Input.focus();
    }
  }, 500);

  // ============================================
  // PREVENIR ENVÍO CON ENTER HASTA QUE SEA VÁLIDO
  // ============================================

  document.addEventListener("keydown", function (e) {
    if (e.key === "Enter") {
      const activeElement = document.activeElement;
      if (activeElement === pass1Input || activeElement === pass2Input) {
        e.preventDefault();

        const pass1Requirements = validatePasswordStrength(pass1Input.value);
        const pass2Match = pass1Input.value === pass2Input.value;
        const allValid =
          Object.values(pass1Requirements).every((v) => v) && pass2Match;

        if (allValid) {
          form.dispatchEvent(new Event("submit"));
        } else {
          if (activeElement === pass1Input && pass1Requirements.length) {
            pass2Input.focus();
          }
        }
      }
    }
  });

  // ============================================
  // LOG DE INICIALIZACIÓN
  // ============================================

  console.log("✅ cambio_contraseña.js cargado correctamente");
  console.log("🔐 Validación de contraseña inicializada");
})();
