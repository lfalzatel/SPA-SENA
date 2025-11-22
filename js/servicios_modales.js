// js/servicios_modales.js - Manejo de modales para agregar y editar servicios

// Función para abrir modal de agregar
function abrirModalAgregar() {
  const modal = document.getElementById("modalAgregarServicio");
  const form = document.getElementById("formAgregarServicio");

  form.reset();
  modal.style.display = "flex";
  setTimeout(() => modal.classList.add("show"), 10);
  document.getElementById("nombreAgregar").focus();
  document.body.style.overflow = "hidden";
}

// Función para cerrar modal de agregar
function cerrarModalAgregar() {
  const modal = document.getElementById("modalAgregarServicio");
  modal.classList.remove("show");
  setTimeout(() => {
    modal.style.display = "none";
    document.body.style.overflow = "auto";
  }, 300);
}

// Función para abrir modal de editar
function abrirModalEditar(servicio) {
  const modal = document.getElementById("modalEditarServicio");
  document.getElementById("idServicioEditar").value = servicio.id_servicio;
  document.getElementById("nombreEditar").value = servicio.nombre_servicio;
  document.getElementById("descripcionEditar").value = servicio.descripcion || "";
  document.getElementById("precioEditar").value = servicio.precio || "";
  document.getElementById("duracionEditar").value = servicio.duracion || "";
  modal.style.display = "flex";
  setTimeout(() => modal.classList.add("show"), 10);
  document.getElementById("nombreEditar").focus();
  document.body.style.overflow = "hidden";
}

// Función para cerrar modal de editar
function cerrarModalEditar() {
  const modal = document.getElementById("modalEditarServicio");
  modal.classList.remove("show");
  setTimeout(() => {
    modal.style.display = "none";
    document.body.style.overflow = "auto";
  }, 300);
}

// Cerrar modales al hacer clic fuera del contenido
document.addEventListener("DOMContentLoaded", function () {
  const modalAgregar = document.getElementById("modalAgregarServicio");
  const modalEditar = document.getElementById("modalEditarServicio");

  if (modalAgregar) {
    modalAgregar.addEventListener("click", function (e) {
      if (e.target === modalAgregar) {
        cerrarModalAgregar();
      }
    });
  }

  if (modalEditar) {
    modalEditar.addEventListener("click", function (e) {
      if (e.target === modalEditar) {
        cerrarModalEditar();
      }
    });
  }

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

  const formAgregar = document.getElementById("formAgregarServicio");
  const formEditar = document.getElementById("formEditarServicio");

  if (formAgregar) {
    formAgregar.addEventListener("submit", function (e) {
      const nombre = document.getElementById("nombreAgregar").value.trim();
      const precio = document.getElementById("precioAgregar").value.trim();
      const duracion = document.getElementById("duracionAgregar").value.trim();
      if (nombre === "") {
        e.preventDefault();
        alert("Por favor ingrese el nombre del servicio");
        document.getElementById("nombreAgregar").focus();
        return false;
      }
      if (precio === "") {
        e.preventDefault();
        alert("Por favor ingrese el precio del servicio");
        document.getElementById("precioAgregar").focus();
        return false;
      }
      if (duracion === "") {
        e.preventDefault();
        alert("Por favor ingrese la duración del servicio");
        document.getElementById("duracionAgregar").focus();
        return false;
      }
    });
  }

  if (formEditar) {
    formEditar.addEventListener("submit", function (e) {
      const nombre = document.getElementById("nombreEditar").value.trim();
      const precio = document.getElementById("precioEditar").value.trim();
      const duracion = document.getElementById("duracionEditar").value.trim();
      if (nombre === "") {
        e.preventDefault();
        alert("Por favor ingrese el nombre del servicio");
        document.getElementById("nombreEditar").focus();
        return false;
      }
      if (precio === "") {
        e.preventDefault();
        alert("Por favor ingrese el precio del servicio");
        document.getElementById("precioEditar").focus();
        return false;
      }
      if (duracion === "") {
        e.preventDefault();
        alert("Por favor ingrese la duración del servicio");
        document.getElementById("duracionEditar").focus();
        return false;
      }
    });
  }

  const mensajeExito = document.querySelector(".mensaje-exito");
  const mensajeError = document.querySelector(".mensaje-error");

  if (mensajeExito) {
    setTimeout(() => {
      mensajeExito.style.animation = "slideOutUp 0.4s ease-out";
      setTimeout(() => mensajeExito.remove(), 400);
    }, 5000);
  }

  if (mensajeError) {
    setTimeout(() => {
      mensajeError.style.animation = "slideOutUp 0.4s ease-out";
      setTimeout(() => mensajeError.remove(), 400);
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