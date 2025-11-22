// clientes_modales.js - Manejo de modales para agregar y editar clientes

// Función para abrir modal de agregar
function abrirModalAgregar() {
  const modal = document.getElementById("modalAgregarCliente");
  const form = document.getElementById("formAgregarCliente");

  // Limpiar el formulario
  form.reset();

  // Mostrar el modal
  modal.style.display = "flex";

  // Agregar animación de entrada
  setTimeout(() => {
    modal.classList.add("show");
  }, 10);

  // Enfocar el primer campo
  document.getElementById("nombreAgregar").focus();

  // Prevenir scroll del body
  document.body.style.overflow = "hidden";
}

// Función para cerrar modal de agregar
function cerrarModalAgregar() {
  const modal = document.getElementById("modalAgregarCliente");

  // Remover animación
  modal.classList.remove("show");

  // Ocultar después de la animación
  setTimeout(() => {
    modal.style.display = "none";
    document.body.style.overflow = "auto";
  }, 300);
}

// Función para abrir modal de editar
function abrirModalEditar(cliente) {
  const modal = document.getElementById("modalEditarCliente");

  // Rellenar los campos con los datos del cliente
  document.getElementById("idClienteEditar").value = cliente.id_cliente;
  document.getElementById("nombreEditar").value = cliente.nombre_completo;
  document.getElementById("telefonoEditar").value = cliente.telefono || "";
  document.getElementById("emailEditar").value = cliente.email || "";

  // Mostrar el modal
  modal.style.display = "flex";

  // Agregar animación de entrada
  setTimeout(() => {
    modal.classList.add("show");
  }, 10);

  // Enfocar el primer campo
  document.getElementById("nombreEditar").focus();

  // Prevenir scroll del body
  document.body.style.overflow = "hidden";
}

// Función para cerrar modal de editar
function cerrarModalEditar() {
  const modal = document.getElementById("modalEditarCliente");

  // Remover animación
  modal.classList.remove("show");

  // Ocultar después de la animación
  setTimeout(() => {
    modal.style.display = "none";
    document.body.style.overflow = "auto";
  }, 300);
}

// Cerrar modales al hacer clic fuera del contenido
document.addEventListener("DOMContentLoaded", function () {
  const modalAgregar = document.getElementById("modalAgregarCliente");
  const modalEditar = document.getElementById("modalEditarCliente");

  // Cerrar modal agregar al hacer clic en el overlay
  if (modalAgregar) {
    modalAgregar.addEventListener("click", function (e) {
      if (e.target === modalAgregar) {
        cerrarModalAgregar();
      }
    });
  }

  // Cerrar modal editar al hacer clic en el overlay
  if (modalEditar) {
    modalEditar.addEventListener("click", function (e) {
      if (e.target === modalEditar) {
        cerrarModalEditar();
      }
    });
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

  // Validación de formularios
  const formAgregar = document.getElementById("formAgregarCliente");
  const formEditar = document.getElementById("formEditarCliente");

  if (formAgregar) {
    formAgregar.addEventListener("submit", function (e) {
      const nombre = document.getElementById("nombreAgregar").value.trim();

      if (nombre === "") {
        e.preventDefault();
        alert("Por favor ingrese el nombre del cliente");
        document.getElementById("nombreAgregar").focus();
        return false;
      }
    });
  }

  if (formEditar) {
    formEditar.addEventListener("submit", function (e) {
      const nombre = document.getElementById("nombreEditar").value.trim();

      if (nombre === "") {
        e.preventDefault();
        alert("Por favor ingrese el nombre del cliente");
        document.getElementById("nombreEditar").focus();
        return false;
      }
    });
  }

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
});

// Animación de salida para mensajes
const style = document.createElement("style");
style.textContent = `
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
`;
document.head.appendChild(style);
