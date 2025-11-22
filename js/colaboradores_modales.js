// colaboradores_modales.js - Manejo de modales para agregar y editar colaboradores

// Función para abrir modal de agregar
function abrirModalAgregar() {
  console.log("Abriendo modal agregar...");
  const modal = document.getElementById("modalAgregarColaborador");

  if (!modal) {
    console.error("Modal modalAgregarColaborador no encontrado");
    return;
  }

  const form = document.getElementById("formAgregarColaborador");

  // Limpiar el formulario
  if (form) {
    form.reset();
  }

  // Mostrar el modal
  modal.style.display = "flex";

  // Agregar animación de entrada
  setTimeout(() => {
    modal.classList.add("show");
  }, 10);

  // Enfocar el primer campo
  const nombreInput = document.getElementById("nombreAgregar");
  if (nombreInput) {
    nombreInput.focus();
  }

  // Prevenir scroll del body
  document.body.style.overflow = "hidden";

  console.log("Modal agregar abierto");
}

// Función para cerrar modal de agregar
function cerrarModalAgregar() {
  console.log("Cerrando modal agregar...");
  const modal = document.getElementById("modalAgregarColaborador");

  if (!modal) {
    console.error("Modal modalAgregarColaborador no encontrado");
    return;
  }

  // Remover animación
  modal.classList.remove("show");

  // Ocultar después de la animación
  setTimeout(() => {
    modal.style.display = "none";
    document.body.style.overflow = "auto";
  }, 300);
}

// Función para abrir modal de editar
function abrirModalEditar(colaborador) {
  console.log("Abriendo modal editar...", colaborador);
  const modal = document.getElementById("modalEditarColaborador");

  if (!modal) {
    console.error("Modal modalEditarColaborador no encontrado");
    return;
  }

  // Rellenar los campos con los datos del colaborador
  const idInput = document.getElementById("idColaboradorEditar");
  const nombreInput = document.getElementById("nombreEditar");
  const emailInput = document.getElementById("emailEditar");
  const telefonoInput = document.getElementById("telefonoEditar");
  const rolSelect = document.getElementById("rolEditar");
  const contrasenaInput = document.getElementById("contrasenaEditar");

  if (idInput) idInput.value = colaborador.id_colaborador;
  if (nombreInput) nombreInput.value = colaborador.nombre_completo;
  if (emailInput) emailInput.value = colaborador.email || "";
  if (telefonoInput) telefonoInput.value = colaborador.telefono || "";
  if (rolSelect) rolSelect.value = colaborador.rol;
  if (contrasenaInput) contrasenaInput.value = ""; // Siempre vacío para editar

  // Mostrar el modal
  modal.style.display = "flex";

  // Agregar animación de entrada
  setTimeout(() => {
    modal.classList.add("show");
  }, 10);

  // Enfocar el primer campo
  if (nombreInput) {
    nombreInput.focus();
  }

  // Prevenir scroll del body
  document.body.style.overflow = "hidden";

  console.log("Modal editar abierto");
}

// Función para cerrar modal de editar
function cerrarModalEditar() {
  console.log("Cerrando modal editar...");
  const modal = document.getElementById("modalEditarColaborador");

  if (!modal) {
    console.error("Modal modalEditarColaborador no encontrado");
    return;
  }

  // Remover animación
  modal.classList.remove("show");

  // Ocultar después de la animación
  setTimeout(() => {
    modal.style.display = "none";
    document.body.style.overflow = "auto";
  }, 300);
}

// Esperar a que el DOM esté completamente cargado
if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", inicializarModales);
} else {
  inicializarModales();
}

function inicializarModales() {
  console.log("Inicializando modales...");

  const modalAgregar = document.getElementById("modalAgregarColaborador");
  const modalEditar = document.getElementById("modalEditarColaborador");

  if (!modalAgregar) {
    console.error("Modal modalAgregarColaborador no encontrado en el DOM");
  }

  if (!modalEditar) {
    console.error("Modal modalEditarColaborador no encontrado en el DOM");
  }

  // Cerrar modal agregar al hacer clic en el overlay
  if (modalAgregar) {
    modalAgregar.addEventListener("click", function (e) {
      if (e.target === modalAgregar) {
        cerrarModalAgregar();
      }
    });
    console.log("Event listener agregado a modalAgregar");
  }

  // Cerrar modal editar al hacer clic en el overlay
  if (modalEditar) {
    modalEditar.addEventListener("click", function (e) {
      if (e.target === modalEditar) {
        cerrarModalEditar();
      }
    });
    console.log("Event listener agregado a modalEditar");
  }

  // Cerrar modales con la tecla ESC
  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") {
      if (modalAgregar && modalAgregar.style.display === "flex") {
        cerrarModalAgregar();
      }
      if (modalEditar && modalEditar.style.display === "flex") {
        cerrarModalEditar();
      }
    }
  });

  // Auto-cerrar mensajes de éxito/error después de 5 segundos
  const mensajeExito = document.querySelector(".mensaje-exito");
  const mensajeError = document.querySelector(".mensaje-error");

  if (mensajeExito) {
    setTimeout(() => {
      mensajeExito.style.animation = "slideOutUp 0.4s ease-out";
      setTimeout(() => {
        mensajeExito.remove();
      }, 400);
    }, 5000);
  }

  if (mensajeError) {
    setTimeout(() => {
      mensajeError.style.animation = "slideOutUp 0.4s ease-out";
      setTimeout(() => {
        mensajeError.remove();
      }, 400);
    }, 5000);
  }

  console.log("Modales inicializados correctamente");
}

// Agregar estilos CSS para las animaciones
(function () {
  if (!document.getElementById("modales-animations-style")) {
    const styleElement = document.createElement("style");
    styleElement.id = "modales-animations-style";
    styleElement.textContent = `
      @keyframes slideOutUp {
        from {
          opacity: 1;
          transform: translateY(0);
        }
        to {
          opacity: 0;
          transform: translateY(-20px);
        }
      }
      
      .password-hint {
        display: block;
        margin-top: 0.375rem;
        font-size: 0.75rem;
        color: #6b7280;
        font-style: italic;
      }
      
      .optional {
        color: #6b7280;
        font-weight: 500;
        font-style: italic;
      }
    `;
    document.head.appendChild(styleElement);
  }
})();
