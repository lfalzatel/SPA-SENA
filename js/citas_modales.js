// citas_modales.js - Gestión de modales de agregar y editar citas

// ========================================
// 1. CONTROL DE MODALES
// ========================================

/**
 * Abre el modal de agregar cita
 */
function abrirModalAgregar() {
  const modal = document.getElementById("modalAgregarCita");
  const form = document.getElementById("formAgregarCita");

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
function cerrarModalAgregar() {
  const modal = document.getElementById("modalAgregarCita");
  const form = document.getElementById("formAgregarCita");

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
 * Abre el modal de editar cita con los datos cargados
 * @param {Object} cita - Objeto con los datos de la cita
 */
function abrirModalEditar(cita) {
  const modal = document.getElementById("modalEditarCita");
  const form = document.getElementById("formEditarCita");

  if (modal && form && cita) {
    // Cargar datos en el formulario
    document.getElementById("idCitaEditar").value = cita.id_cita || "";
    document.getElementById("clienteEditar").value = cita.id_cliente || "";
    document.getElementById("asesorEditar").value = cita.id_colaborador || "";
    document.getElementById("servicioEditar").value = cita.id_servicio || "";
    document.getElementById("fechaEditar").value = cita.fecha_cita || "";
    document.getElementById("horaEditar").value = cita.hora_cita || "";
    document.getElementById("estadoEditar").value = cita.estado || "pendiente";
    document.getElementById("pagoEditar").value = cita.id_pago || "";

    // Mostrar modal con animación
    modal.style.display = "flex";
    setTimeout(() => {
      modal.classList.add("show");
    }, 10);

    // Bloquear scroll del body
    document.body.style.overflow = "hidden";

    // Enfocar primer campo
    setTimeout(() => {
      const primerInput = form.querySelector(
        'select, input:not([type="hidden"])'
      );
      if (primerInput) primerInput.focus();
    }, 400);

    console.log("✏️ Modal Editar Cita abierto:", cita);
  }
}

/**
 * Cierra el modal de editar cita
 */
function cerrarModalEditar() {
  const modal = document.getElementById("modalEditarCita");
  const form = document.getElementById("formEditarCita");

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

    console.log("✖️ Modal Editar Cita cerrado");
  }
}

// ========================================
// 2. CERRAR MODAL AL HACER CLIC FUERA
// ========================================

/**
 * Configura el cierre de modales al hacer clic fuera del contenedor
 */
function configurarCierreExterior() {
  const modales = [
    document.getElementById("modalAgregarCita"),
    document.getElementById("modalEditarCita"),
  ];

  modales.forEach((modal) => {
    if (modal) {
      modal.addEventListener("click", function (e) {
        // Si se hace clic en el overlay (no en el contenedor)
        if (e.target === modal) {
          const modalId = modal.id;
          if (modalId === "modalAgregarCita") {
            cerrarModalAgregar();
          } else if (modalId === "modalEditarCita") {
            cerrarModalEditar();
          }
        }
      });
    }
  });
}

// ========================================
// 3. ATAJOS DE TECLADO PARA MODALES
// ========================================

/**
 * Configura atajos de teclado para los modales
 */
function configurarAtajosModales() {
  document.addEventListener("keydown", function (e) {
    // ESC para cerrar modales
    if (e.key === "Escape") {
      const modalAgregar = document.getElementById("modalAgregarCita");
      const modalEditar = document.getElementById("modalEditarCita");

      if (modalAgregar && modalAgregar.classList.contains("show")) {
        cerrarModalAgregar();
      } else if (modalEditar && modalEditar.classList.contains("show")) {
        cerrarModalEditar();
      }
    }
  });
}

// ========================================
// 4. VALIDACIONES DE FORMULARIOS
// ========================================

/**
 * Valida el formulario antes de enviar
 * @param {Event} e - Evento de submit
 * @param {string} formId - ID del formulario
 */
function validarFormularioCita(e, formId) {
  const form = document.getElementById(formId);

  if (!form) return true;

  const cliente = form.querySelector('[name="id_cliente"]').value;
  const asesor = form.querySelector('[name="id_colaborador"]').value;
  const servicio = form.querySelector('[name="id_servicio"]').value;
  const fecha = form.querySelector('[name="fecha_cita"]').value;
  const hora = form.querySelector('[name="hora_cita"]').value;

  // Validar campos requeridos
  if (!cliente || !asesor || !servicio || !fecha || !hora) {
    e.preventDefault();
    mostrarMensajeError("Por favor complete todos los campos obligatorios");
    return false;
  }

  // Validar fecha no sea pasada
  const fechaSeleccionada = new Date(fecha + 'T00:00:00');
  const hoy = new Date();
  hoy.setHours(0, 0, 0, 0);

  if (fechaSeleccionada < hoy) {
    e.preventDefault();
    mostrarMensajeError("No puede seleccionar una fecha pasada");
    return false;
  }

  // Validar horario de trabajo (8 AM - 8 PM)
  const [horas, minutos] = hora.split(":").map(Number);
  const horaEnMinutos = horas * 60 + minutos;
  const horaInicio = 8 * 60; // 8:00 AM
  const horaFin = 20 * 60; // 8:00 PM

  if (horaEnMinutos < horaInicio || horaEnMinutos >= horaFin) {
    e.preventDefault();
    mostrarMensajeError("El horario de atención es de 8:00 AM a 8:00 PM");
    return false;
  }

  // Si todo está bien, mostrar indicador de carga
  mostrarIndicadorCargaModal();
  return true;
}

/**
 * Muestra un mensaje de error temporal
 * @param {string} mensaje - Texto del mensaje
 */
function mostrarMensajeError(mensaje) {
  // Remover mensaje anterior si existe
  const mensajeAnterior = document.querySelector(".mensaje-validacion");
  if (mensajeAnterior) {
    mensajeAnterior.remove();
  }

  // Crear nuevo mensaje
  const div = document.createElement("div");
  div.className = "mensaje-validacion";
  div.style.cssText = `
    position: fixed;
    top: 20px;
    right: 20px;
    background: linear-gradient(135deg, #fee2e2, #fecaca);
    color: #991b1b;
    padding: 1rem 1.5rem;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(239, 68, 68, 0.3);
    z-index: 10001;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-weight: 600;
    border: 1px solid #fca5a5;
    animation: slideInRight 0.4s ease-out;
  `;
  div.innerHTML = `
    <i class="fas fa-exclamation-circle" style="font-size: 1.2rem;"></i>
    <span>${mensaje}</span>
  `;

  document.body.appendChild(div);

  // Agregar animación de entrada
  const style = document.createElement("style");
  style.textContent = `
    @keyframes slideInRight {
      from {
        opacity: 0;
        transform: translateX(100px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }
  `;
  document.head.appendChild(style);

  // Auto-remover después de 4 segundos
  setTimeout(() => {
    div.style.animation = "slideOutRight 0.4s ease-out";
    setTimeout(() => div.remove(), 400);
  }, 4000);
}

/**
 * Muestra indicador de carga en el modal
 */
function mostrarIndicadorCargaModal() {
  const indicador = document.createElement("div");
  indicador.id = "indicador-carga-modal";
  indicador.style.cssText = `
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(17, 24, 39, 0.8);
    backdrop-filter: blur(8px);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 10002;
  `;
  indicador.innerHTML = `
    <div style="background: white; padding: 2.5rem; border-radius: 16px; text-align: center; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);">
      <i class="fas fa-spinner fa-spin" style="font-size: 3.5rem; color: #10b981; margin-bottom: 1rem;"></i>
      <p style="margin: 0; font-weight: 600; color: #374151; font-size: 1.1rem;">Guardando cita...</p>
      <p style="margin: 0.5rem 0 0 0; color: #6b7280; font-size: 0.9rem;">Por favor espere</p>
    </div>
  `;
  document.body.appendChild(indicador);
}

// ========================================
// 5. INFORMACIÓN DINÁMICA DEL SERVICIO
// ========================================

/**
 * Muestra información del servicio seleccionado
 * @param {string} selectId - ID del select de servicio
 * @param {string} containerId - ID del contenedor de información
 */
function mostrarInfoServicio(selectId, containerId) {
  const selectServicio = document.getElementById(selectId);

  if (!selectServicio) return;

  selectServicio.addEventListener("change", function () {
    const opcionSeleccionada = this.options[this.selectedIndex];
    const duracion = opcionSeleccionada.getAttribute("data-duracion");

    if (duracion && containerId) {
      let infoContainer = document.getElementById(containerId);

      // Crear contenedor si no existe
      if (!infoContainer) {
        infoContainer = document.createElement("div");
        infoContainer.id = containerId;
        infoContainer.style.cssText = `
          margin-top: 0.5rem;
          padding: 0.75rem;
          background: linear-gradient(135deg, #ecfdf5, #d1fae5);
          border-radius: 8px;
          border-left: 4px solid #10b981;
          font-size: 0.85rem;
          color: #065f46;
        `;
        this.parentElement.appendChild(infoContainer);
      }

      infoContainer.innerHTML = `
        <i class="fas fa-clock" style="margin-right: 0.5rem;"></i>
        <strong>Duración:</strong> ${duracion} minutos
      `;
    }
  });
}

// ========================================
// 6. CONFIRMACIÓN AL CERRAR CON DATOS
// ========================================

/**
 * Advierte si hay datos sin guardar al cerrar el modal
 */
function advertirDatosSinGuardar() {
  const formsIds = ["formAgregarCita", "formEditarCita"];

  formsIds.forEach((formId) => {
    const form = document.getElementById(formId);
    if (!form) return;

    let datosModificados = false;

    // Detectar cambios en el formulario
    const inputs = form.querySelectorAll("input, select, textarea");
    inputs.forEach((input) => {
      input.addEventListener("change", () => {
        datosModificados = true;
      });
    });

    // Confirmar al cerrar si hay datos
    const modalId =
      formId === "formAgregarCita" ? "modalAgregarCita" : "modalEditarCita";
    const btnCerrar = document.querySelector(`#${modalId} .btn-cerrar-modal`);
    const btnCancelar = document.querySelector(
      `#${modalId} .btn-cancelar-form`
    );

    [btnCerrar, btnCancelar].forEach((btn) => {
      if (btn) {
        const clickOriginal = btn.onclick;
        btn.onclick = function (e) {
          if (datosModificados) {
            const confirmar = confirm(
              "¿Está seguro de cerrar? Los cambios no guardados se perderán."
            );
            if (!confirmar) {
              e.preventDefault();
              return false;
            }
          }
          datosModificados = false;
          if (clickOriginal) clickOriginal.call(this, e);
        };
      }
    });
  });
}

// ========================================
// 7. PREVENIR ENVÍO MÚLTIPLE
// ========================================

/**
 * Previene el envío múltiple del formulario
 */
function prevenirEnvioMultiple() {
  const forms = [
    document.getElementById("formAgregarCita"),
    document.getElementById("formEditarCita"),
  ];

  forms.forEach((form) => {
    if (form) {
      let enviando = false;

      form.addEventListener("submit", function (e) {
        if (enviando) {
          e.preventDefault();
          return false;
        }

        // Validar formulario
        const esValido = validarFormularioCita(e, form.id);

        if (esValido) {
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

            // Restaurar después de 5 segundos por seguridad
            setTimeout(() => {
              btnSubmit.disabled = false;
              btnSubmit.style.opacity = "";
              btnSubmit.style.cursor = "";
              btnSubmit.innerHTML = textoOriginal;
              enviando = false;
            }, 5000);
          }
        }
      });
    }
  });
}

// ========================================
// 8. MEJORAS VISUALES Y UX
// ========================================

/**
 * Agrega efectos visuales a los campos del formulario
 */
function mejorarCamposFormulario() {
  const campos = document.querySelectorAll(
    ".modal-form input, .modal-form select"
  );

  campos.forEach((campo) => {
    // Efecto de focus
    campo.addEventListener("focus", function () {
      this.parentElement.style.transform = "scale(1.01)";
      this.parentElement.style.transition = "transform 0.2s ease";
    });

    campo.addEventListener("blur", function () {
      this.parentElement.style.transform = "";
    });

    // Validación visual en tiempo real
    if (campo.hasAttribute("required")) {
      campo.addEventListener("blur", function () {
        if (this.value.trim() === "") {
          this.style.borderColor = "#ef4444";
          this.style.boxShadow = "0 0 0 3px rgba(239, 68, 68, 0.1)";
        } else {
          this.style.borderColor = "#10b981";
          this.style.boxShadow = "0 0 0 3px rgba(16, 185, 129, 0.1)";

          // Quitar borde verde después de 1 segundo
          setTimeout(() => {
            this.style.borderColor = "";
            this.style.boxShadow = "";
          }, 1000);
        }
      });
    }
  });
}

/**
 * Agrega contador de caracteres si es necesario
 */
function agregarContadorCaracteres() {
  const textareas = document.querySelectorAll(".modal-form textarea");

  textareas.forEach((textarea) => {
    if (textarea.hasAttribute("maxlength")) {
      const maxLength = textarea.getAttribute("maxlength");
      const contador = document.createElement("div");
      contador.className = "contador-caracteres";
      contador.style.cssText = `
        text-align: right;
        font-size: 0.75rem;
        color: #6b7280;
        margin-top: 0.25rem;
      `;

      const actualizarContador = () => {
        const actual = textarea.value.length;
        contador.textContent = `${actual} / ${maxLength}`;

        if (actual > maxLength * 0.9) {
          contador.style.color = "#ef4444";
        } else {
          contador.style.color = "#6b7280";
        }
      };

      textarea.addEventListener("input", actualizarContador);
      textarea.parentElement.appendChild(contador);
      actualizarContador();
    }
  });
}

/**
 * Agrega indicador de campo obligatorio
 */
function indicarCamposObligatorios() {
  const camposRequeridos = document.querySelectorAll(
    ".modal-form input[required], .modal-form select[required]"
  );

  camposRequeridos.forEach((campo) => {
    campo.style.borderLeft = "3px solid #10b981";
  });
}

// ========================================
// 9. FUNCIONES DE UTILIDAD
// ========================================

/**
 * Resetea completamente un formulario
 * @param {string} formId - ID del formulario
 */
function resetearFormulario(formId) {
  const form = document.getElementById(formId);
  if (form) {
    form.reset();

    // Limpiar estilos de validación
    const campos = form.querySelectorAll("input, select, textarea");
    campos.forEach((campo) => {
      campo.style.borderColor = "";
      campo.style.boxShadow = "";
    });

    console.log(`🔄 Formulario ${formId} reseteado`);
  }
}

/**
 * Precarga datos en un select
 * @param {string} selectId - ID del select
 * @param {string} valor - Valor a seleccionar
 */
function precargarSelect(selectId, valor) {
  const select = document.getElementById(selectId);
  if (select && valor) {
    select.value = valor;

    // Disparar evento change para actualizar info relacionada
    const event = new Event("change", { bubbles: true });
    select.dispatchEvent(event);
  }
}

/**
 * Obtiene los datos del formulario como objeto
 * @param {string} formId - ID del formulario
 * @returns {Object} Datos del formulario
 */
function obtenerDatosFormulario(formId) {
  const form = document.getElementById(formId);
  if (!form) return null;

  const formData = new FormData(form);
  const datos = {};

  for (let [key, value] of formData.entries()) {
    datos[key] = value;
  }

  return datos;
}

// ========================================
// 10. ANIMACIONES ADICIONALES
// ========================================

/**
 * Agrega animaciones CSS adicionales para los modales
 */
function agregarAnimacionesModales() {
  const style = document.createElement("style");
  style.textContent = `
    @keyframes slideOutRight {
      from {
        opacity: 1;
        transform: translateX(0);
      }
      to {
        opacity: 0;
        transform: translateX(100px);
      }
    }
    
    @keyframes shake {
      0%, 100% { transform: translateX(0); }
      10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
      20%, 40%, 60%, 80% { transform: translateX(5px); }
    }
    
    .modal-container-form.shake {
      animation: shake 0.5s;
    }
    
    /* Efecto de pulsación en botones */
    .btn-modal-form:active {
      transform: scale(0.95);
    }
    
    /* Transición suave en inputs */
    .modal-form input,
    .modal-form select {
      transition: all 0.3s ease;
    }
  `;
  document.head.appendChild(style);
}

/**
 * Anima el modal con efecto shake si hay error
 */
function animarErrorModal(modalId) {
  const modalContainer = document.querySelector(
    `#${modalId} .modal-container-form`
  );
  if (modalContainer) {
    modalContainer.classList.add("shake");
    setTimeout(() => {
      modalContainer.classList.remove("shake");
    }, 500);
  }
}

// ========================================
// 11. INICIALIZACIÓN
// ========================================

/**
 * Inicializa todas las funcionalidades de los modales
 */
function inicializarModales() {
  console.log("✅ Sistema de Citas - Módulo de Modales Cargado");

  // Configurar eventos
  configurarCierreExterior();
  configurarAtajosModales();
  prevenirEnvioMultiple();

  // Mejoras visuales
  mejorarCamposFormulario();
  agregarContadorCaracteres();
  indicarCamposObligatorios();
  agregarAnimacionesModales();

  // Información dinámica de servicios
  mostrarInfoServicio("servicioAgregar", "infoServicioAgregar");
  mostrarInfoServicio("servicioEditar", "infoServicioEditar");

  // Advertencia de datos sin guardar
  advertirDatosSinGuardar();

  console.log("🎯 Funcionalidades de modales cargadas:");
  console.log("  - Apertura/cierre con animaciones");
  console.log("  - Validaciones en tiempo real");
  console.log("  - Prevención de envío múltiple");
  console.log("  - Cierre con ESC o clic exterior");
  console.log("  - Información dinámica de servicios");
  console.log("  - Advertencia de datos sin guardar");
}

// Inicializar cuando el DOM esté listo
if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", inicializarModales);
} else {
  inicializarModales();
}

// ========================================
// 12. EXPORTAR FUNCIONES GLOBALES
// ========================================

// Estas funciones necesitan estar disponibles globalmente
window.abrirModalAgregar = abrirModalAgregar;
window.cerrarModalAgregar = cerrarModalAgregar;
window.abrirModalEditar = abrirModalEditar;
window.cerrarModalEditar = cerrarModalEditar;
window.validarFormularioCita = validarFormularioCita;
window.resetearFormulario = resetearFormulario;
window.precargarSelect = precargarSelect;
window.obtenerDatosFormulario = obtenerDatosFormulario;
window.animarErrorModal = animarErrorModal;
