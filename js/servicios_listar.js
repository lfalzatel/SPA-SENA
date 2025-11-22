// js/servicios_listar.js - Manejo de la tabla y búsqueda de servicios

// Función para buscar servicios en tiempo real
function buscarServicio(texto) {
  const filas = document.querySelectorAll(".servicios-table tbody tr");
  const tableContainer = document.querySelector(".table-container");
  const emptyState = document.querySelector(".empty-state");
  let coincidencias = 0;

  filas.forEach((fila) => {
    const nombre = fila.querySelector(".nombre-cell").textContent.toLowerCase();
    const descripcion = fila.querySelector(".descripcion-cell").textContent.toLowerCase();
    if (nombre.includes(texto.toLowerCase()) || descripcion.includes(texto.toLowerCase())) {
      fila.style.display = "";
      coincidencias++;
    } else {
      fila.style.display = "none";
    }
  });

  if (coincidencias === 0 && emptyState) {
    tableContainer.innerHTML = `
      <div class="empty-state">
        <i class="fas fa-box-open"></i>
        <h3>No se encontraron servicios</h3>
        <p>Intenta con otro término de búsqueda</p>
        <button class="btn-agregar" onclick="abrirModalAgregar()">
          <i class="fas fa-plus"></i> Agregar Nuevo Servicio
        </button>
      </div>`;
  } else if (coincidencias > 0 && emptyState) {
    tableContainer.innerHTML = "";
    const tableWrapper = document.createElement("div");
    tableWrapper.className = "table-wrapper";
    const table = document.createElement("table");
    table.className = "servicios-table";
    table.innerHTML = `
      <thead>
        <tr>
          <th><i class="fas fa-box"></i> Nombre</th>
          <th><i class="fas fa-info-circle"></i> Descripción</th>
          <th><i class="fas fa-dollar-sign"></i> Precio</th>
          <th><i class="fas fa-clock"></i> Duración</th>
          <th><i class="fas fa-cogs"></i> Acciones</th>
        </tr>
      </thead>
      <tbody></tbody>`;
    tableWrapper.appendChild(table);
    tableContainer.appendChild(tableWrapper);
    const tbody = table.querySelector("tbody");
    filas.forEach((fila) => {
      if (fila.style.display !== "none") {
        tbody.appendChild(fila.cloneNode(true));
      }
    });
  }

  const h1 = document.querySelector(".page-header h1");
  h1.textContent = texto ? `Resultados para "${texto}" (${coincidencias})` : "Listado de Servicios";
}