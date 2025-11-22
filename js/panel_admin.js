// panel_admin.js - Funcionalidad del panel de administración

// ========================================
// 1. MODAL DE AGREGAR CITA
// ========================================

/**
 * Abre el modal para agregar cita
 */
function abrirModalAgregarCita() {
  const modal = document.getElementById("modalAgregarCita");
  const form = document.getElementById("formAgregarCitaPanel");

  if (modal && form) {
    // Limpiar formulario
    form.reset();

    // Mostrar modal con animación
    modal.style.display = "flex";
    setTimeout(() => {
      modal.classList.add("show");
    }, 10);

    // Bloquear scroll del body
    document.body.style.overflow = "hidden";

    // Enfocar primer campo
    setTimeout(() => {
      const primerInput = form.querySelector("select, input");
      if (primerInput) primerInput.focus();
    }, 400);

    console.log("📝 Modal Agregar Cita abierto");
  }
}

/**
 * Cierra el modal de agregar cita
 */
function cerrarModalAgregarCita() {
  const modal = document.getElementById("modalAgregarCita");
  const form = document.getElementById("formAgregarCitaPanel");

  if (modal) {
    // Quitar clase show para animación de salida
    modal.classList.remove("show");

    // Esperar a que termine la animación antes de ocultar
    setTimeout(() => {
      modal.style.display = "none";
      if (form) form.reset();

      // Restaurar scroll del body
      document.body.style.overflow = "";
    }, 300);

    console.log("✖️ Modal Agregar Cita cerrado");
  }
}

/**
 * Cierra el modal al hacer clic fuera
 */
function configurarCierreExterior() {
  const modal = document.getElementById("modalAgregarCita");

  if (modal) {
    modal.addEventListener("click", function (e) {
      if (e.target === modal) {
        cerrarModalAgregarCita();
      }
    });
  }
}

/**
 * Cierra el modal con tecla ESC
 */
function configurarTeclaESC() {
  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") {
      const modal = document.getElementById("modalAgregarCita");
      if (modal && modal.classList.contains("show")) {
        cerrarModalAgregarCita();
      }
    }
  });
}

// ========================================
// 2. VALIDACIONES DEL FORMULARIO
// ========================================

/**
 * Valida la fecha de la cita
 */
function validarFechaCita() {
  const inputFecha = document.getElementById("fechaAgregarPanel");

  if (inputFecha) {
    inputFecha.addEventListener("change", function () {
      const fechaSeleccionada = new Date(this.value + 'T00:00:00');
      const hoy = new Date();
      hoy.setHours(0, 0, 0, 0);

      if (fechaSeleccionada < hoy) {
        alert("No se puede seleccionar una fecha pasada");
        this.value = "";
      }
    });
  }
}

/**
 * Valida el horario de trabajo (8 AM - 8 PM)
 */
function validarHoraTrabajo() {
  const inputHora = document.getElementById("horaAgregarPanel");

  if (inputHora) {
    inputHora.addEventListener("change", function () {
      const hora = this.value;
      const [horas, minutos] = hora.split(":").map(Number);
      const horaEnMinutos = horas * 60 + minutos;

      const horaInicio = 8 * 60; // 8:00 AM
      const horaFin = 20 * 60; // 8:00 PM

      if (horaEnMinutos < horaInicio || horaEnMinutos >= horaFin) {
        alert("El horario de atención es de 8:00 AM a 8:00 PM");
        this.value = "";
      }
    });
  }
}

/**
 * Previene el envío múltiple del formulario
 */
function prevenirEnvioMultiple() {
  const form = document.getElementById("formAgregarCitaPanel");

  if (form) {
    let enviando = false;

    form.addEventListener("submit", function (e) {
      if (enviando) {
        e.preventDefault();
        return false;
      }

      // Validar campos requeridos
      const cliente = form.querySelector('[name="id_cliente"]').value;
      const asesor = form.querySelector('[name="id_colaborador"]').value;
      const servicio = form.querySelector('[name="id_servicio"]').value;
      const fecha = form.querySelector('[name="fecha_cita"]').value;
      const hora = form.querySelector('[name="hora_cita"]').value;

      if (!cliente || !asesor || !servicio || !fecha || !hora) {
        e.preventDefault();
        alert("Por favor complete todos los campos obligatorios");
        return false;
      }

      enviando = true;

      // Deshabilitar botón de envío
      const btnSubmit = form.querySelector('button[type="submit"]');
      if (btnSubmit) {
        btnSubmit.disabled = true;
        btnSubmit.style.opacity = "0.6";
        btnSubmit.style.cursor = "not-allowed";

        const textoOriginal = btnSubmit.innerHTML;
        btnSubmit.innerHTML =
          '<i class="fas fa-spinner fa-spin"></i> Guardando...';
      }
    });
  }
}

// ========================================
// 3. NAVEGACIÓN DEL PANEL
// ========================================

/**
 * Inicializa la navegación del panel
 */
function inicializarNavegacion() {
  const iframe = document.getElementById("iframeContenido");
  const cards = document.getElementById("cardsDashboard");
  const panelPrincipal = document.getElementById("panelPrincipal");
  const menuLinks = document.querySelectorAll(
    ".menu-link:not(.btn-agregar-cita)"
  );
  const logo = document.querySelector(".logo");

  // Función para remover la clase active de todos los enlaces
  function removeAllActive() {
    menuLinks.forEach((link) => {
      link.classList.remove("active");
    });
  }

  // Función para mostrar el panel principal
  function mostrarPanelPrincipal() {
    panelPrincipal.style.display = "block";
    cards.style.display = "grid";
    iframe.style.display = "none";
    removeAllActive();
    localStorage.removeItem("activeMenuPage");
  }

  // Función para mostrar contenido del iframe
  function mostrarContenidoIframe() {
    panelPrincipal.style.display = "none";
    cards.style.display = "none";
    iframe.style.display = "block";
    iframe.style.opacity = "0.5";
    iframe.style.transform = "scale(0.98)";

    setTimeout(() => {
      iframe.style.opacity = "1";
      iframe.style.transform = "scale(1)";
    }, 300);
  }

  // Click en el logo para volver al panel principal
  if (logo) {
    logo.addEventListener("click", function (e) {
      e.preventDefault();
      mostrarPanelPrincipal();
    });
    logo.style.cursor = "pointer";
  }

  // Event listener para cada enlace del menú
  menuLinks.forEach((link) => {
    link.addEventListener("click", function (e) {
      // Remover active de todos
      removeAllActive();

      // Agregar active al link clickeado
      this.classList.add("active");

      // Guardar la página activa en localStorage
      const pageName = this.getAttribute("data-page");
      if (pageName) {
        localStorage.setItem("activeMenuPage", pageName);
      }

      // Mostrar el iframe con el contenido
      mostrarContenidoIframe();
    });
  });

  // Al cargar la página, verificar si hay una página activa guardada
  const savedPage = localStorage.getItem("activeMenuPage");

  if (savedPage) {
    // Buscar el enlace que coincida con la página guardada
    const activeLink = Array.from(menuLinks).find((link) => {
      return link.getAttribute("data-page") === savedPage;
    });

    if (activeLink) {
      activeLink.classList.add("active");
      mostrarContenidoIframe();

      // Cargar el contenido en el iframe
      iframe.src = activeLink.getAttribute("href");
    } else {
      // Si no se encuentra el enlace, mostrar panel principal
      mostrarPanelPrincipal();
    }
  } else {
    // Si no hay página guardada, mostrar panel principal
    mostrarPanelPrincipal();
  }

  // Efecto de carga inicial
  setTimeout(() => {
    document.body.classList.add("loaded");
  }, 100);

  // Agregar transición suave al iframe
  if (iframe) {
    iframe.style.transition = "opacity 0.3s ease, transform 0.3s ease";
  }
}

// ========================================
// 4. MENSAJES DE FEEDBACK
// ========================================

/**
 * Auto-cierra los mensajes de éxito/error
 */
function autoCerrarMensajes() {
  const mensajes = document.querySelectorAll(
    ".mensaje-exito-panel, .mensaje-error-panel"
  );

  mensajes.forEach((mensaje) => {
    // Agregar botón de cerrar
    const btnCerrar = document.createElement("button");
    btnCerrar.innerHTML = '<i class="fas fa-times"></i>';
    btnCerrar.style.cssText = `
      background: none;
      border: none;
      color: inherit;
      cursor: pointer;
      font-size: 1.2rem;
      padding: 0;
      margin-left: auto;
      opacity: 0.7;
      transition: opacity 0.3s ease;
    `;
    btnCerrar.onmouseover = () => (btnCerrar.style.opacity = "1");
    btnCerrar.onmouseout = () => (btnCerrar.style.opacity = "0.7");
    btnCerrar.onclick = () => cerrarMensaje(mensaje);

    mensaje.appendChild(btnCerrar);

    // Auto-cerrar después de 5 segundos
    setTimeout(() => {
      cerrarMensaje(mensaje);
    }, 5000);
  });
}

/**
 * Cierra un mensaje con animación
 */
function cerrarMensaje(mensaje) {
  mensaje.style.animation = "slideOutUp 0.4s ease-out";
  setTimeout(() => {
    mensaje.remove();
  }, 400);
}

// ========================================
// 5. INICIALIZACIÓN
// ========================================

/**
 * Inicializa todas las funcionalidades del panel
 */
function inicializarPanel() {
  console.log("✅ Panel de Administración Cargado");

  // Configurar modal
  configurarCierreExterior();
  configurarTeclaESC();

  // Configurar validaciones
  validarFechaCita();
  validarHoraTrabajo();
  prevenirEnvioMultiple();

  // Configurar navegación
  inicializarNavegacion();

  // Auto-cerrar mensajes
  autoCerrarMensajes();

  console.log("🎯 Funcionalidades cargadas:");
  console.log("  - Modal de agregar cita");
  console.log("  - Validaciones de formulario");
  console.log("  - Navegación del panel");
  console.log("  - Mensajes automáticos");
}

// Inicializar cuando el DOM esté listo
document.addEventListener("DOMContentLoaded", inicializarPanel);

// Exportar funciones globales
window.abrirModalAgregarCita = abrirModalAgregarCita;
window.cerrarModalAgregarCita = cerrarModalAgregarCita;
