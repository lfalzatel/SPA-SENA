// citas_filtros.js - Sistema de filtros para el listado de citas
// Versión corregida con manejo adecuado de fechas y filtros

// ========================================
// VARIABLES GLOBALES DE FILTROS
// ========================================

let filtrosActivos = {
  fecha: null,
  asesor: null,
  estado: null,
};

// ========================================
// FUNCIÓN PRINCIPAL DE FILTRADO
// ========================================

/**
 * Aplica todos los filtros activos a la tabla de citas
 */
function aplicarFiltros() {
  const tabla = document.querySelector(".citas-table tbody");
  if (!tabla) {
    console.warn("No se encontró la tabla de citas");
    return;
  }

  const filas = tabla.getElementsByTagName("tr");

  // Obtener valores de los filtros
  const filtroFecha = document.getElementById("filtroFecha");
  const filtroAsesor = document.getElementById("filtroAsesor");
  const filtroEstado = document.getElementById("filtroEstado");

  // Actualizar filtros activos con validación
  filtrosActivos.fecha =
    filtroFecha && filtroFecha.value ? filtroFecha.value : null;
  filtrosActivos.asesor =
    filtroAsesor && filtroAsesor.value ? filtroAsesor.value : null;
  filtrosActivos.estado =
    filtroEstado && filtroEstado.value ? filtroEstado.value : null;

  let resultadosEncontrados = 0;

  // Iterar sobre todas las filas
  for (let i = 0; i < filas.length; i++) {
    const fila = filas[i];
    const celdas = fila.getElementsByTagName("td");

    if (celdas.length === 0) continue;

    let cumpleFiltros = true;

    // FILTRO 1: Validar filtro de FECHA
    if (filtrosActivos.fecha) {
      const fechaCelda = celdas[4]; // Columna de fecha (índice 4)
      if (fechaCelda) {
        // Extraer solo la primera línea del texto (dd/mm/yyyy)
        const fechaTexto = fechaCelda.textContent.trim().split("\n")[0].trim();

        // Convertir fecha de formato dd/mm/yyyy a yyyy-mm-dd para comparar
        const partesFecha = fechaTexto.split("/");
        if (partesFecha.length === 3) {
          const fechaFormateada = `${partesFecha[2]}-${partesFecha[1]}-${partesFecha[0]}`;

          if (fechaFormateada !== filtrosActivos.fecha) {
            cumpleFiltros = false;
          }
        } else {
          cumpleFiltros = false;
        }
      } else {
        cumpleFiltros = false;
      }
    }

    // FILTRO 2: Validar filtro de ASESOR
    if (cumpleFiltros && filtrosActivos.asesor) {
      const asesorCelda = celdas[1]; // Columna de asesor (índice 1)
      if (asesorCelda) {
        const asesorTexto = asesorCelda.textContent.trim();
        if (asesorTexto !== filtrosActivos.asesor) {
          cumpleFiltros = false;
        }
      } else {
        cumpleFiltros = false;
      }
    }

    // FILTRO 3: Validar filtro de ESTADO
    if (cumpleFiltros && filtrosActivos.estado) {
      const estadoCelda = celdas[6]; // Columna de estado (índice 6)
      if (estadoCelda) {
        // Obtener el select dentro de la celda
        const selectEstado = estadoCelda.querySelector('select[name="estado"]');
        if (selectEstado) {
          const estadoActual = selectEstado.value.toLowerCase();
          if (estadoActual !== filtrosActivos.estado.toLowerCase()) {
            cumpleFiltros = false;
          }
        } else {
          cumpleFiltros = false;
        }
      } else {
        cumpleFiltros = false;
      }
    }

    // Mostrar u ocultar fila según filtros
    if (cumpleFiltros) {
      fila.style.display = "";
      fila.style.animation = "fadeIn 0.3s ease-out";
      resultadosEncontrados++;
    } else {
      fila.style.display = "none";
    }
  }

  // Actualizar indicador de filtros
  actualizarIndicadorFiltros(resultadosEncontrados);
}

// ========================================
// INDICADOR DE FILTROS ACTIVOS
// ========================================

/**
 * Muestra un indicador con los filtros activos y cantidad de resultados
 * @param {number} resultados - Cantidad de resultados encontrados
 */
function actualizarIndicadorFiltros(resultados) {
  const indicador = document.getElementById("indicadorFiltros");
  const textoFiltros = document.getElementById("textoFiltros");

  if (!indicador || !textoFiltros) return;

  // Verificar si hay algún filtro activo
  const hayFiltros =
    filtrosActivos.fecha || filtrosActivos.asesor || filtrosActivos.estado;

  if (hayFiltros) {
    let texto = `Mostrando ${resultados} cita${
      resultados !== 1 ? "s" : ""
    } con filtros: `;
    let filtrosTexto = [];

    // Agregar filtro de fecha si está activo
    if (filtrosActivos.fecha) {
      // Convertir fecha de yyyy-mm-dd a dd/mm/yyyy para mostrar
      const partes = filtrosActivos.fecha.split("-");
      const fechaMostrar = `${partes[2]}/${partes[1]}/${partes[0]}`;
      filtrosTexto.push(`fecha: ${fechaMostrar}`);
    }

    // Agregar filtro de asesor si está activo
    if (filtrosActivos.asesor) {
      filtrosTexto.push(`asesor: ${filtrosActivos.asesor}`);
    }

    // Agregar filtro de estado si está activo
    if (filtrosActivos.estado) {
      const estadoCapitalizado =
        filtrosActivos.estado.charAt(0).toUpperCase() +
        filtrosActivos.estado.slice(1);
      filtrosTexto.push(`estado: ${estadoCapitalizado}`);
    }

    texto += filtrosTexto.join(", ");
    textoFiltros.textContent = texto;
    indicador.style.display = "flex";
  } else {
    indicador.style.display = "none";
  }
}

// ========================================
// LIMPIAR FILTROS
// ========================================

/**
 * Limpia todos los filtros activos y muestra todas las citas
 */
function limpiarFiltros() {
  // Limpiar campos de filtro
  const filtroFecha = document.getElementById("filtroFecha");
  const filtroAsesor = document.getElementById("filtroAsesor");
  const filtroEstado = document.getElementById("filtroEstado");

  if (filtroFecha) filtroFecha.value = "";
  if (filtroAsesor) filtroAsesor.value = "";
  if (filtroEstado) filtroEstado.value = "";

  // Resetear filtros activos
  filtrosActivos = {
    fecha: null,
    asesor: null,
    estado: null,
  };

  // Mostrar todas las filas
  const tabla = document.querySelector(".citas-table tbody");
  if (tabla) {
    const filas = tabla.getElementsByTagName("tr");
    for (let i = 0; i < filas.length; i++) {
      filas[i].style.display = "";
      filas[i].style.animation = "fadeIn 0.3s ease-out";
    }
  }

  // Ocultar indicador
  const indicador = document.getElementById("indicadorFiltros");
  if (indicador) {
    indicador.style.display = "none";
  }

  // Limpiar también el campo de búsqueda si existe
  const inputBuscar = document.getElementById("inputBuscar");
  if (inputBuscar) {
    inputBuscar.value = "";
  }

  console.log("✅ Filtros limpiados");
}

// ========================================
// INICIALIZACIÓN
// ========================================

/**
 * Configura los event listeners para los filtros
 */
function inicializarFiltros() {
  console.log("🔧 Inicializando sistema de filtros...");

  // Configurar listeners para los filtros
  const filtroFecha = document.getElementById("filtroFecha");
  const filtroAsesor = document.getElementById("filtroAsesor");
  const filtroEstado = document.getElementById("filtroEstado");

  if (filtroFecha) {
    filtroFecha.addEventListener("change", aplicarFiltros);
    console.log("✅ Filtro de fecha configurado");
  }

  if (filtroAsesor) {
    filtroAsesor.addEventListener("change", aplicarFiltros);
    console.log("✅ Filtro de asesor configurado");
  }

  if (filtroEstado) {
    filtroEstado.addEventListener("change", aplicarFiltros);
    console.log("✅ Filtro de estado configurado");
  }

  console.log("✅ Sistema de filtros inicializado correctamente");
}

// Inicializar filtros cuando el DOM esté listo
document.addEventListener("DOMContentLoaded", inicializarFiltros);

// Exportar funciones para uso global
window.aplicarFiltros = aplicarFiltros;
window.limpiarFiltros = limpiarFiltros;
