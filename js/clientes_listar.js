// Variables globales para el modal
let clienteIdCambio = null;
let nuevoEstado = null;
let toggleActual = null;

// Animaciones y efectos mejorados
document.addEventListener("DOMContentLoaded", function () {
  // Efecto de carga suave para las filas
  const rows = document.querySelectorAll(".clientes-table tbody tr");
  rows.forEach((row, index) => {
    row.style.animationDelay = `${index * 0.05}s`;
  });

  // Configurar toggles de estado
  const toggles = document.querySelectorAll(".toggle-estado");
  toggles.forEach((toggle) => {
    toggle.addEventListener("change", function (e) {
      e.preventDefault();

      // Guardar toggle actual para revertir si cancela
      toggleActual = this;

      // Obtener datos del cliente
      clienteIdCambio = this.getAttribute("data-id");
      const clienteNombre = this.getAttribute("data-nombre");
      nuevoEstado = this.checked ? "activo" : "inactivo";

      // Revertir temporalmente el cambio visual
      this.checked = !this.checked;

      // Actualizar contenido del modal
      document.getElementById("nombreClienteModal").textContent = clienteNombre;

      if (nuevoEstado === "inactivo") {
        // Modal para desactivar
        document.getElementById("modalTitulo").textContent =
          "Confirmar Desactivación";
        document.querySelector(".modal-icon-warning i").className =
          "fas fa-user-slash";
        document.getElementById("modalContenido").innerHTML = `
              <p><strong>Esta acción desactivará al cliente:</strong></p>
              <ul>
                <li><i class="fas fa-info-circle"></i> El cliente no aparecerá en búsquedas rápidas</li>
                <li><i class="fas fa-info-circle"></i> No se podrán crear nuevas citas</li>
                <li><i class="fas fa-info-circle"></i> El historial se conservará</li>
                <li><i class="fas fa-check-circle"></i> Se puede reactivar en cualquier momento</li>
              </ul>
            `;
        document.getElementById("modalPregunta").textContent =
          "¿Deseas desactivar este cliente?";
        document.getElementById("btnConfirmarCambio").innerHTML =
          '<i class="fas fa-user-slash"></i> Sí, Desactivar';
        document.getElementById("btnConfirmarCambio").className =
          "btn-modal btn-confirmar-desactivar";
      } else {
        // Modal para activar
        document.getElementById("modalTitulo").textContent =
          "Confirmar Activación";
        document.querySelector(".modal-icon-warning i").className =
          "fas fa-user-check";
        document.getElementById("modalContenido").innerHTML = `
              <p><strong>Esta acción activará al cliente:</strong></p>
              <ul>
                <li><i class="fas fa-check-circle"></i> El cliente aparecerá en búsquedas y listados</li>
                <li><i class="fas fa-check-circle"></i> Se podrán crear nuevas citas</li>
                <li><i class="fas fa-check-circle"></i> Recuperará acceso completo al sistema</li>
              </ul>
            `;
        document.getElementById("modalPregunta").textContent =
          "¿Deseas activar este cliente?";
        document.getElementById("btnConfirmarCambio").innerHTML =
          '<i class="fas fa-user-check"></i> Sí, Activar';
        document.getElementById("btnConfirmarCambio").className =
          "btn-modal btn-confirmar-activar";
      }

      // Mostrar modal
      document
        .getElementById("modalCambiarEstado")
        .classList.add("modal-active");
      document.body.style.overflow = "hidden";
    });
  });

  // Botón cancelar - cerrar modal
  document.getElementById("btnCancelar").addEventListener("click", cerrarModal);

  // Cerrar modal al hacer clic en el overlay
  document
    .getElementById("modalCambiarEstado")
    .addEventListener("click", function (e) {
      if (e.target === this) {
        cerrarModal();
      }
    });

  // Cerrar modal con tecla ESC
  document.addEventListener("keydown", function (e) {
    if (
      e.key === "Escape" &&
      document
        .getElementById("modalCambiarEstado")
        .classList.contains("modal-active")
    ) {
      cerrarModal();
    }
  });

  // Botón confirmar - ejecutar cambio de estado
  document
    .getElementById("btnConfirmarCambio")
    .addEventListener("click", function () {
      if (clienteIdCambio && nuevoEstado) {
        // Cambiar texto del botón
        this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Procesando...';
        this.disabled = true;

        // Redirigir a la página de cambio de estado
        setTimeout(() => {
          window.location.href = `clientes_cambiar_estado.php?id=${clienteIdCambio}&estado=${nuevoEstado}`;
        }, 500);
      }
    });

  // Agregar tooltips informativos
  const phoneLinks = document.querySelectorAll('a[href^="tel:"]');
  phoneLinks.forEach((link) => {
    link.title = "Hacer llamada a este número";
    link.addEventListener("mouseenter", function () {
      this.style.textDecoration = "underline";
    });
    link.addEventListener("mouseleave", function () {
      this.style.textDecoration = "none";
    });
  });

  const emailLinks = document.querySelectorAll('a[href^="mailto:"]');
  emailLinks.forEach((link) => {
    link.title = "Enviar email a este cliente";
    link.addEventListener("mouseenter", function () {
      this.style.textDecoration = "underline";
    });
    link.addEventListener("mouseleave", function () {
      this.style.textDecoration = "none";
    });
  });

  // Contador dinámico
  const totalClientes = rows.length;
  const clientesActivos = document.querySelectorAll(
    ".clientes-table tbody tr:not(.cliente-inactivo)"
  ).length;
  if (totalClientes > 0) {
    document.title = `Clientes (${clientesActivos}/${totalClientes}) - Madangel Spa`;
  }

  // Auto-ocultar mensajes después de 5 segundos
  const mensajes = document.querySelectorAll(".mensaje-exito, .mensaje-error");
  mensajes.forEach((mensaje) => {
    setTimeout(() => {
      mensaje.style.opacity = "0";
      setTimeout(() => mensaje.remove(), 300);
    }, 5000);
  });
});

// Función para cerrar el modal
function cerrarModal() {
  document
    .getElementById("modalCambiarEstado")
    .classList.remove("modal-active");
  document.body.style.overflow = "";
  clienteIdCambio = null;
  nuevoEstado = null;
  toggleActual = null;

  // Restaurar botón de confirmar
  const btnConfirmar = document.getElementById("btnConfirmarCambio");
  btnConfirmar.innerHTML = '<i class="fas fa-check"></i> Confirmar';
  btnConfirmar.disabled = false;
}

// Función para buscar clientes (case-insensitive)
function buscarCliente(texto) {
  const rows = document.querySelectorAll(".clientes-table tbody tr");
  const textoBusqueda = texto.toLowerCase().trim();

  let resultadosVisibles = 0;

  rows.forEach((row) => {
    const nombre = row.querySelector(".nombre-cell").textContent.toLowerCase();
    const telefono = row
      .querySelector(".telefono-cell")
      .textContent.toLowerCase();
    const email = row.querySelector(".email-cell").textContent.toLowerCase();

    if (
      nombre.includes(textoBusqueda) ||
      telefono.includes(textoBusqueda) ||
      email.includes(textoBusqueda)
    ) {
      row.style.display = "";
      resultadosVisibles++;
    } else {
      row.style.display = "none";
    }
  });

  // Actualizar título con resultados
  const totalClientes = rows.length;
  if (textoBusqueda) {
    document.title = `Clientes (${resultadosVisibles}/${totalClientes}) - Madangel Spa`;
  } else {
    const clientesActivos = document.querySelectorAll(
      ".clientes-table tbody tr:not(.cliente-inactivo)"
    ).length;
    document.title = `Clientes (${clientesActivos}/${totalClientes}) - Madangel Spa`;
  }
}
