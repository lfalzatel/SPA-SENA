// colaboradores_listar.js - Búsqueda y cambio de estado

// Función de búsqueda en la tabla
function buscarColaborador(valor) {
  const filtro = valor.toLowerCase().trim();
  const tabla = document.querySelector(".colaboradores-table tbody");
  const filas = tabla.getElementsByTagName("tr");

  for (let i = 0; i < filas.length; i++) {
    const nombre =
      filas[i].querySelector(".nombre-cell")?.textContent.toLowerCase() || "";
    const email =
      filas[i].querySelector(".email-cell")?.textContent.toLowerCase() || "";
    const telefono =
      filas[i].querySelector(".telefono-cell")?.textContent.toLowerCase() || "";
    const rol =
      filas[i].querySelector(".rol-badge")?.textContent.toLowerCase() || "";

    if (
      nombre.includes(filtro) ||
      email.includes(filtro) ||
      telefono.includes(filtro) ||
      rol.includes(filtro)
    ) {
      filas[i].style.display = "";
    } else {
      filas[i].style.display = "none";
    }
  }
}

// Manejo del cambio de estado
document.addEventListener("DOMContentLoaded", function () {
  const modal = document.getElementById("modalCambiarEstado");
  const btnCancelar = document.getElementById("btnCancelar");
  const btnConfirmar = document.getElementById("btnConfirmarCambio");

  let idColaboradorActual = null;
  let estadoNuevo = null;
  let toggleActual = null;

  // Event listeners para todos los toggles
  document.querySelectorAll(".toggle-estado").forEach((toggle) => {
    toggle.addEventListener("change", function (e) {
      e.preventDefault();

      idColaboradorActual = this.getAttribute("data-id");
      const nombreColaborador = this.getAttribute("data-nombre");
      estadoNuevo = this.checked ? "activo" : "inactivo";
      toggleActual = this;

      // Revertir temporalmente el cambio hasta que se confirme
      this.checked = !this.checked;

      // Mostrar modal de confirmación
      mostrarModalConfirmacion(nombreColaborador, estadoNuevo);
    });
  });

  // Mostrar modal con información
  function mostrarModalConfirmacion(nombre, nuevoEstado) {
    const nombreSpan = document.getElementById("nombreColaboradorModal");
    const contenido = document.getElementById("modalContenido");
    const pregunta = document.getElementById("modalPregunta");
    const titulo = document.getElementById("modalTitulo");

    nombreSpan.textContent = nombre;

    if (nuevoEstado === "inactivo") {
      titulo.textContent = "Desactivar Colaborador";
      contenido.innerHTML = `
        <p>⚠️ Al desactivar este colaborador:</p>
        <ul>
          <li><i class="fas fa-ban"></i> No podrá acceder al sistema</li>
          <li><i class="fas fa-calendar-times"></i> No podrá gestionar citas</li>
          <li><i class="fas fa-history"></i> Se mantendrá su historial</li>
          <li><i class="fas fa-undo"></i> Podrás reactivarlo cuando quieras</li>
        </ul>
      `;
      pregunta.textContent = "¿Deseas desactivar este colaborador?";
      btnConfirmar.className =
        "btn-modal btn-confirmar-cambio btn-confirmar-desactivar";
    } else {
      titulo.textContent = "Activar Colaborador";
      contenido.innerHTML = `
        <p>✅ Al activar este colaborador:</p>
        <ul>
          <li><i class="fas fa-check-circle"></i> Podrá acceder al sistema</li>
          <li><i class="fas fa-calendar-check"></i> Podrá gestionar citas</li>
          <li><i class="fas fa-user-check"></i> Tendrá acceso completo según su rol</li>
        </ul>
      `;
      pregunta.textContent = "¿Deseas activar este colaborador?";
      btnConfirmar.className =
        "btn-modal btn-confirmar-cambio btn-confirmar-activar";
    }

    modal.classList.add("modal-active");
  }

  // Confirmar cambio de estado
  btnConfirmar.addEventListener("click", function () {
    if (!idColaboradorActual) return;

    // Deshabilitar botón mientras procesa
    btnConfirmar.disabled = true;

    // Enviar petición al servidor
    fetch("colaboradores_cambiar_estado.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/x-www-form-urlencoded",
      },
      body: `id=${idColaboradorActual}&estado=${estadoNuevo}`,
    })
      .then((response) => response.json())
      .then((data) => {
        if (data.success) {
          // Aplicar el cambio visual
          toggleActual.checked = estadoNuevo === "activo";

          // Actualizar la etiqueta de estado
          const fila = toggleActual.closest("tr");
          const estadoLabel = fila.querySelector(".estado-label");

          if (estadoNuevo === "activo") {
            estadoLabel.textContent = "Activo";
            estadoLabel.className = "estado-label activo";
            fila.classList.remove("colaborador-inactivo");
          } else {
            estadoLabel.textContent = "Inactivo";
            estadoLabel.className = "estado-label inactivo";
            fila.classList.add("colaborador-inactivo");
          }

          // Mostrar mensaje de éxito
          mostrarMensaje(
            "success",
            data.mensaje || "Estado actualizado correctamente"
          );
        } else {
          // Revertir el toggle en caso de error
          toggleActual.checked = !toggleActual.checked;
          mostrarMensaje("error", data.mensaje || "Error al cambiar el estado");
        }
      })
      .catch((error) => {
        console.error("Error:", error);
        toggleActual.checked = !toggleActual.checked;
        mostrarMensaje("error", "Error de conexión al cambiar el estado");
      })
      .finally(() => {
        cerrarModal();
        btnConfirmar.disabled = false;
      });
  });

  // Cancelar cambio
  btnCancelar.addEventListener("click", cerrarModal);

  // Cerrar modal al hacer clic fuera
  modal.addEventListener("click", function (e) {
    if (e.target === modal) {
      cerrarModal();
    }
  });

  function cerrarModal() {
    modal.classList.remove("modal-active");
    idColaboradorActual = null;
    estadoNuevo = null;
    toggleActual = null;
  }

  // Función para mostrar mensajes
  function mostrarMensaje(tipo, texto) {
    const contenedor = document.querySelector(".page-header");
    const mensaje = document.createElement("div");
    mensaje.className = tipo === "success" ? "mensaje-exito" : "mensaje-error";
    mensaje.innerHTML = `
      <i class="fas fa-${
        tipo === "success" ? "check-circle" : "exclamation-circle"
      }"></i>
      ${texto}
    `;

    contenedor.insertAdjacentElement("afterend", mensaje);

    // Auto-eliminar después de 5 segundos
    setTimeout(() => {
      mensaje.style.animation = "slideOutUp 0.4s ease-out";
      setTimeout(() => mensaje.remove(), 400);
    }, 5000);
  }

  // Auto-cerrar mensajes existentes
  const mensajes = document.querySelectorAll(".mensaje-exito, .mensaje-error");
  mensajes.forEach((mensaje) => {
    setTimeout(() => {
      mensaje.style.animation = "slideOutUp 0.4s ease-out";
      setTimeout(() => mensaje.remove(), 400);
    }, 5000);
  });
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

// Función para mostrar/ocultar contraseña
function togglePassword(button) {
  const passwordContainer = button.closest(".password-container");
  const passwordText = passwordContainer.querySelector(".password-text");
  const icon = button.querySelector("i");
  const actualPassword = passwordText.getAttribute("data-password");

  if (passwordText.textContent === "••••••••") {
    // Mostrar contraseña
    passwordText.textContent = actualPassword;
    icon.classList.remove("fa-eye");
    icon.classList.add("fa-eye-slash");
    button.title = "Ocultar contraseña";
  } else {
    // Ocultar contraseña
    passwordText.textContent = "••••••••";
    icon.classList.remove("fa-eye-slash");
    icon.classList.add("fa-eye");
    button.title = "Mostrar contraseña";
  }
}
