// citas_listar.js - Funcionalidad principal del listado de citas
// Versión mejorada con cancelación dinámica (soft delete)

// ========================================
// 1. BÚSQUEDA EN TIEMPO REAL
// ========================================

/**
 * Busca citas en la tabla según el texto ingresado
 * Permite buscar por cliente, asesor, servicio, fecha y estado
 * @param {string} texto - Texto a buscar
 */
function buscarCita(texto) {
  const tabla = document.querySelector(".citas-table tbody");
  const filas = tabla.getElementsByTagName("tr");
  const textoLower = texto.toLowerCase().trim();
  let resultadosEncontrados = 0;

  // Iterar sobre todas las filas de la tabla
  for (let i = 0; i < filas.length; i++) {
    const fila = filas[i];
    const celdas = fila.getElementsByTagName("td");
    let encontrado = false;

    // Buscar en las columnas relevantes: cliente, asesor, servicio, fecha, estado
    if (celdas.length > 0) {
      const cliente = celdas[0].textContent.toLowerCase(); // Columna 0: Cliente
      const asesor = celdas[1].textContent.toLowerCase(); // Columna 1: Asesor
      const servicio = celdas[2].textContent.toLowerCase(); // Columna 2: Servicio
      const fecha = celdas[4].textContent.toLowerCase(); // Columna 4: Fecha
      const estado = celdas[6].textContent.toLowerCase(); // Columna 6: Estado

      // Verificar si el texto está en alguna columna
      if (
        cliente.includes(textoLower) ||
        asesor.includes(textoLower) ||
        servicio.includes(textoLower) ||
        fecha.includes(textoLower) ||
        estado.includes(textoLower)
      ) {
        encontrado = true;
        resultadosEncontrados++;
      }
    }

    // Mostrar u ocultar fila con animación suave
    if (encontrado || textoLower === "") {
      fila.style.display = "";
      fila.style.animation = "fadeIn 0.3s ease-out";
    } else {
      fila.style.display = "none";
    }
  }

  // Mostrar mensaje si no hay resultados
  mostrarMensajeBusqueda(textoLower, resultadosEncontrados, filas.length);
}

/**
 * Muestra un mensaje cuando no hay resultados de búsqueda
 * @param {string} texto - Texto buscado
 * @param {number} resultados - Cantidad de resultados encontrados
 * @param {number} total - Total de filas en la tabla
 */
function mostrarMensajeBusqueda(texto, resultados, total) {
  const tableWrapper = document.querySelector(".table-wrapper");
  let mensajeExistente = document.getElementById("mensaje-sin-resultados");

  // Eliminar mensaje existente si lo hay
  if (mensajeExistente) {
    mensajeExistente.remove();
  }

  // Si hay texto de búsqueda y no hay resultados
  if (texto !== "" && resultados === 0) {
    const mensaje = document.createElement("div");
    mensaje.id = "mensaje-sin-resultados";
    mensaje.className = "empty-state";
    mensaje.innerHTML = `
      <i class="fas fa-search"></i>
      <h3>No se encontraron resultados</h3>
      <p>No hay citas que coincidan con "<strong>${texto}</strong>"</p>
      <button class="btn-agregar" onclick="document.getElementById('inputBuscar').value=''; buscarCita('');">
        <i class="fas fa-times"></i>
        Limpiar búsqueda
      </button>
    `;
    tableWrapper.appendChild(mensaje);
  }
}

// ========================================
// 2. CANCELACIÓN DE CITA CON MODAL PERSONALIZADO
// ========================================
// NUEVO: Función de cancelación en lugar de eliminación permanente

/**
 * Muestra modal de confirmación antes de cancelar una cita
 * Esta función reemplaza la antigua función de eliminación
 * @param {number} idCita - ID de la cita a cancelar
 * @param {string} nombreCliente - Nombre del cliente
 */
function confirmarCancelar(idCita, nombreCliente) {
  // Crear modal si no existe
  let modal = document.getElementById("modalConfirmarCancelar");

  if (!modal) {
    modal = crearModalCancelar();
    document.body.appendChild(modal);
  }

  // Actualizar contenido del modal con el nombre del cliente
  const spanCliente = modal.querySelector(".modal-confirmar-cliente");
  if (spanCliente) {
    spanCliente.textContent = nombreCliente;
  }

  // Configurar botón de confirmar
  const btnConfirmar = modal.querySelector(".btn-cancelar-confirmar");
  if (btnConfirmar) {
    btnConfirmar.onclick = function () {
      cerrarModalCancelar();
      cancelarCitaDinamicamente(idCita);
    };
  }

  // Configurar botón de cancelar la acción
  const btnCancelarAccion = modal.querySelector(".btn-cancelar-accion");
  if (btnCancelarAccion) {
    btnCancelarAccion.onclick = cerrarModalCancelar;
  }

  // Mostrar modal con animación
  modal.style.display = "flex";
  setTimeout(() => {
    modal.classList.add("show");
  }, 10);

  // Bloquear scroll del body
  document.body.style.overflow = "hidden";

  // Cerrar con tecla ESC
  const handleEsc = (e) => {
    if (e.key === "Escape") {
      cerrarModalCancelar();
      document.removeEventListener("keydown", handleEsc);
    }
  };
  document.addEventListener("keydown", handleEsc);

  // Cerrar al hacer clic fuera del modal
  modal.onclick = function (e) {
    if (e.target === modal) {
      cerrarModalCancelar();
    }
  };
}

/**
 * NUEVO: Cancela la cita de forma dinámica sin recargar la página
 * Hace una petición al servidor y oculta la fila con animación
 * @param {number} idCita - ID de la cita a cancelar
 */
function cancelarCitaDinamicamente(idCita) {
  // Obtener la fila de la cita usando múltiples métodos
  let fila = document.getElementById(`cita-row-${idCita}`);

  // Si no se encuentra por ID, buscar por atributo data-id-cita
  if (!fila) {
    fila = document.querySelector(`tr[data-id-cita="${idCita}"]`);
  }

  if (!fila) {
    console.error(`No se encontró la fila de la cita con ID: ${idCita}`);
    mostrarMensajeError("No se pudo encontrar la cita en la tabla.");
    return;
  }

  console.log(`Cancelando cita ID: ${idCita}`);

  // Mostrar indicador de carga
  mostrarIndicadorCarga();

  // Hacer petición al servidor para cancelar la cita (soft delete)
  fetch(`citas_listar.php?cancelar=${idCita}`, {
    method: "GET",
    headers: {
      "X-Requested-With": "XMLHttpRequest",
    },
  })
    .then((response) => {
      console.log(`Respuesta del servidor - Status: ${response.status}`);
      if (!response.ok) {
        throw new Error(`Error del servidor: ${response.status}`);
      }
      return response.text();
    })
    .then((data) => {
      console.log("Respuesta exitosa del servidor");

      // Ocultar indicador de carga
      ocultarIndicadorCarga();

      // Animar la desaparición de la fila
      fila.style.transition = "all 0.5s ease-out";
      fila.style.opacity = "0";
      fila.style.transform = "translateX(100%)";

      // Después de la animación, remover la fila del DOM
      setTimeout(() => {
        fila.remove();
        console.log("Fila eliminada del DOM");

        // Verificar si quedan citas en la tabla
        verificarTablaCitasVacia();

        // Mostrar mensaje de éxito
        mostrarMensajeExito(
          "Cita cancelada exitosamente. Se ha movido al historial."
        );
      }, 500);
    })
    .catch((error) => {
      // Ocultar indicador de carga
      ocultarIndicadorCarga();

      // Mostrar mensaje de error
      console.error("Error al cancelar cita:", error);
      mostrarMensajeError(
        "Error al cancelar la cita. Por favor, intente de nuevo."
      );
    });
}

/**
 * NUEVO: Verifica si la tabla está vacía después de cancelar una cita
 * Si no quedan citas, muestra el estado vacío
 */
function verificarTablaCitasVacia() {
  const tbody = document.getElementById("tablaCitasBody");
  const filas = tbody.querySelectorAll("tr");

  if (filas.length === 0) {
    // Si no quedan citas, mostrar estado vacío
    const tableWrapper = document.querySelector(".table-wrapper");
    if (tableWrapper) {
      tableWrapper.innerHTML = `
        <div class="empty-state">
          <i class="fas fa-calendar-times"></i>
          <h3>No hay citas registradas</h3>
          <p>Todas las citas han sido canceladas o no hay citas activas</p>
          <button class="btn-agregar" onclick="abrirModalAgregar()">
            <i class="fas fa-plus"></i>
            Agregar Nueva Cita
          </button>
        </div>
      `;
    }
  }
}

/**
 * NUEVO: Muestra un mensaje de éxito temporal
 * @param {string} mensaje - Texto del mensaje a mostrar
 */
function mostrarMensajeExito(mensaje) {
  const mensajeDiv = document.createElement("div");
  mensajeDiv.className = "mensaje-exito";
  mensajeDiv.innerHTML = `
    <i class="fas fa-check-circle"></i>
    ${mensaje}
  `;

  // Insertar al inicio del body
  document.body.insertBefore(mensajeDiv, document.body.firstChild);

  // Agregar botón de cerrar
  agregarBotonCerrarMensaje(mensajeDiv);

  // Auto-cerrar después de 5 segundos
  setTimeout(() => {
    cerrarMensaje(mensajeDiv);
  }, 5000);
}

/**
 * NUEVO: Muestra un mensaje de error temporal
 * @param {string} mensaje - Texto del mensaje de error
 */
function mostrarMensajeError(mensaje) {
  const mensajeDiv = document.createElement("div");
  mensajeDiv.className = "mensaje-error";
  mensajeDiv.innerHTML = `
    <i class="fas fa-exclamation-circle"></i>
    ${mensaje}
  `;

  // Insertar al inicio del body
  document.body.insertBefore(mensajeDiv, document.body.firstChild);

  // Agregar botón de cerrar
  agregarBotonCerrarMensaje(mensajeDiv);

  // Auto-cerrar después de 5 segundos
  setTimeout(() => {
    cerrarMensaje(mensajeDiv);
  }, 5000);
}

/**
 * Agrega un botón de cerrar a los mensajes
 * @param {HTMLElement} mensaje - Elemento del mensaje
 */
function agregarBotonCerrarMensaje(mensaje) {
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
}

/**
 * Crea el HTML del modal de confirmación de cancelación
 * MODIFICADO: Ahora dice "Cancelar" en lugar de "Eliminar"
 * @returns {HTMLElement} Elemento del modal
 */
function crearModalCancelar() {
  const modal = document.createElement("div");
  modal.id = "modalConfirmarCancelar";
  modal.className = "modal-confirmar-eliminar";
  modal.innerHTML = `
    <div class="modal-confirmar-container">
      <div class="modal-confirmar-header">
        <i class="fas fa-exclamation-triangle"></i>
        <h3>Confirmar Cancelación</h3>
      </div>
      <div class="modal-confirmar-body">
        <p>¿Está seguro de que desea cancelar la cita de:</p>
        <span class="modal-confirmar-cliente"></span>
        <div class="modal-confirmar-advertencia">
          <i class="fas fa-info-circle"></i>
          <span>La cita se moverá al historial y no será visible en la lista principal, pero se conservará en la base de datos.</span>
        </div>
      </div>
      <div class="modal-confirmar-footer">
        <button class="btn-confirmar btn-cancelar-accion">
          <i class="fas fa-times"></i>
          No cancelar
        </button>
        <button class="btn-confirmar btn-cancelar-confirmar">
          <i class="fas fa-ban"></i>
          Sí, cancelar cita
        </button>
      </div>
    </div>
  `;
  return modal;
}

/**
 * Cierra el modal de confirmación de cancelación
 */
function cerrarModalCancelar() {
  const modal = document.getElementById("modalConfirmarCancelar");
  if (modal) {
    modal.classList.remove("show");
    setTimeout(() => {
      modal.style.display = "none";
      document.body.style.overflow = "";
    }, 300);
  }
}

/**
 * Muestra un indicador de carga mientras se procesa la acción
 */
function mostrarIndicadorCarga() {
  // Remover indicador existente si lo hay
  const indicadorExistente = document.getElementById("indicador-carga");
  if (indicadorExistente) {
    indicadorExistente.remove();
  }

  const indicador = document.createElement("div");
  indicador.id = "indicador-carga";
  indicador.style.cssText = `
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(17, 24, 39, 0.7);
    backdrop-filter: blur(8px);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 10000;
  `;
  indicador.innerHTML = `
    <div style="background: white; padding: 2rem; border-radius: 16px; text-align: center; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);">
      <i class="fas fa-spinner fa-spin" style="font-size: 3rem; color: #10b981; margin-bottom: 1rem;"></i>
      <p style="margin: 0; font-weight: 600; color: #374151;">Procesando...</p>
    </div>
  `;
  document.body.appendChild(indicador);
}

/**
 * NUEVO: Oculta el indicador de carga
 */
function ocultarIndicadorCarga() {
  const indicador = document.getElementById("indicador-carga");
  if (indicador) {
    indicador.remove();
  }
}

// ========================================
// 3. AUTO-CIERRE DE MENSAJES
// ========================================

/**
 * Cierra automáticamente los mensajes de éxito/error después de 5 segundos
 */
function autoCerrarMensajes() {
  const mensajes = document.querySelectorAll(".mensaje-exito, .mensaje-error");

  mensajes.forEach((mensaje) => {
    // Agregar botón de cerrar
    agregarBotonCerrarMensaje(mensaje);

    // Auto-cerrar después de 5 segundos
    setTimeout(() => {
      cerrarMensaje(mensaje);
    }, 5000);
  });
}

/**
 * Cierra un mensaje con animación
 * @param {HTMLElement} mensaje - Elemento del mensaje a cerrar
 */
function cerrarMensaje(mensaje) {
  if (mensaje) {
    mensaje.style.animation = "slideOutUp 0.4s ease-out";
    setTimeout(() => {
      mensaje.remove();
    }, 400);
  }
}

// ========================================
// 4. VALIDACIÓN DE FORMULARIOS
// ========================================

/**
 * Valida que la fecha de la cita no sea en el pasado
 * @param {string} idInput - ID del input de fecha
 */
function validarFechaCita(idInput) {
  const inputFecha = document.getElementById(idInput);

  if (inputFecha) {
    inputFecha.addEventListener("change", function () {
      const fechaSeleccionada = new Date(this.value);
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
 * Configura validaciones para los horarios de trabajo (8 AM - 8 PM)
 * @param {string} idInput - ID del input de hora
 */
function validarHoraTrabajo(idInput) {
  const inputHora = document.getElementById(idInput);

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

// ========================================
// 5. MEJORAS DE UX
// ========================================

/**
 * Resalta la fila al hacer hover sobre los botones de acción
 */
function mejorarHoverFilas() {
  const filas = document.querySelectorAll(".citas-table tbody tr");

  filas.forEach((fila) => {
    const botones = fila.querySelectorAll(".btn-action");

    botones.forEach((boton) => {
      boton.addEventListener("mouseenter", () => {
        fila.style.transform = "scale(1.01)";
        fila.style.boxShadow = "0 4px 12px rgba(16, 185, 129, 0.15)";
      });

      boton.addEventListener("mouseleave", () => {
        fila.style.transform = "";
        fila.style.boxShadow = "";
      });
    });
  });
}

/**
 * Agrega contador de citas por estado
 * Útil para estadísticas rápidas
 */
function agregarContadorEstados() {
  const filas = document.querySelectorAll(".citas-table tbody tr");
  const contadores = {
    pendiente: 0,
    confirmada: 0,
    cancelada: 0,
    finalizada: 0,
  };

  filas.forEach((fila) => {
    const clases = fila.className.split(" ");
    clases.forEach((clase) => {
      if (clase.startsWith("cita-")) {
        const estado = clase.replace("cita-", "");
        if (contadores.hasOwnProperty(estado)) {
          contadores[estado]++;
        }
      }
    });
  });

  // Mostrar contadores en consola (puedes crear un widget visual si deseas)
  console.log("📊 Estadísticas de Citas:", contadores);
  console.log(`📋 Total de citas visibles: ${filas.length}`);
}

/**
 * Formatea los números en los campos de precio
 */
function formatearPrecios() {
  const celdas = document.querySelectorAll(".valor-cell");

  celdas.forEach((celda) => {
    celda.style.fontWeight = "700";
    celda.style.color = "#10b981";
  });
}

/**
 * Agrega atajos de teclado para mejorar la productividad
 */
function configurarAtajosTeclado() {
  document.addEventListener("keydown", function (e) {
    // Ctrl/Cmd + K para enfocar el buscador
    if ((e.ctrlKey || e.metaKey) && e.key === "k") {
      e.preventDefault();
      const inputBuscar = document.getElementById("inputBuscar");
      if (inputBuscar) {
        inputBuscar.focus();
        inputBuscar.select();
      }
    }

    // ESC para limpiar búsqueda
    if (e.key === "Escape") {
      const inputBuscar = document.getElementById("inputBuscar");
      if (inputBuscar && inputBuscar.value !== "") {
        inputBuscar.value = "";
        buscarCita("");
        inputBuscar.blur();
      }
    }
  });
}

/**
 * Muestra tooltip con información del atajo de teclado
 */
function agregarTooltipBuscador() {
  const inputBuscar = document.getElementById("inputBuscar");
  if (inputBuscar) {
    inputBuscar.title = "Buscar (Ctrl/Cmd + K)";
    inputBuscar.placeholder =
      "Buscar por cliente, asesor o servicio... (Ctrl+K)";
  }
}

// ========================================
// 6. ANIMACIONES CSS ADICIONALES
// ========================================

/**
 * Agrega estilos de animación dinámicamente
 * Incluye nuevas animaciones para la cancelación de citas
 */
function agregarAnimacionesCSS() {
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

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(10px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* NUEVO: Animación para cuando se cancela una cita */
    @keyframes slideOutRight {
      from {
        opacity: 1;
        transform: translateX(0);
      }
      to {
        opacity: 0;
        transform: translateX(100%);
      }
    }

    .mensaje-exito, .mensaje-error {
      position: relative;
      display: flex;
      align-items: center;
      animation: fadeIn 0.4s ease-out;
    }

    #mensaje-sin-resultados {
      animation: fadeIn 0.4s ease-out;
    }

    /* Estilos para el botón de cancelar */
    .btn-cancelar {
      background-color: #ef4444 !important;
    }

    .btn-cancelar:hover {
      background-color: #dc2626 !important;
      transform: scale(1.05);
    }

    .btn-cancelar-confirmar {
      background-color: #ef4444 !important;
    }

    .btn-cancelar-confirmar:hover {
      background-color: #dc2626 !important;
    }
  `;
  document.head.appendChild(style);
}

// ========================================
// 7. INICIALIZACIÓN
// ========================================

/**
 * Inicializa todas las funcionalidades cuando el DOM está listo
 */
document.addEventListener("DOMContentLoaded", function () {
  console.log("✅ Sistema de Citas - Módulo de Listado Cargado");
  console.log("🆕 Versión con Cancelación Soft Delete");

  // Auto-cerrar mensajes
  autoCerrarMensajes();

  // Validaciones de campos
  validarFechaCita("fechaAgregar");
  validarFechaCita("fechaEditar");
  validarHoraTrabajo("horaAgregar");
  validarHoraTrabajo("horaEditar");

  // Mejoras de UX
  mejorarHoverFilas();
  agregarContadorEstados();
  formatearPrecios();
  configurarAtajosTeclado();
  agregarTooltipBuscador();
  agregarAnimacionesCSS();

  // Enfocar automáticamente el buscador al cargar la página
  const inputBuscar = document.getElementById("inputBuscar");
  if (inputBuscar && window.innerWidth > 768) {
    setTimeout(() => {
      inputBuscar.focus();
    }, 500);
  }

  console.log("🎯 Funcionalidades cargadas:");
  console.log("  - Búsqueda en tiempo real");
  console.log("  - Cancelación dinámica sin recarga (NUEVO)");
  console.log("  - Auto-cierre de mensajes");
  console.log("  - Validaciones de fecha y hora");
  console.log("  - Atajos de teclado (Ctrl+K, ESC)");
  console.log("  - Estadísticas de citas");
});

// ========================================
// 8. EXPORTAR FUNCIONES GLOBALES
// ========================================

// Estas funciones necesitan estar disponibles globalmente
// porque se llaman desde atributos onclick en el HTML
window.buscarCita = buscarCita;
window.confirmarCancelar = confirmarCancelar; // NUEVO: reemplaza confirmarEliminar
window.cancelarCitaDinamicamente = cancelarCitaDinamicamente; // NUEVO
