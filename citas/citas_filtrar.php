<?php
// citas/citas_filtrar.php
session_start();
require_once("../conexion.php");

// Validar que solo admin pueda acceder
if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "administrador") {
  http_response_code(403);
  echo json_encode(["error" => "Acceso denegado"]);
  exit;
}

// Establecer header para JSON
header('Content-Type: application/json; charset=utf-8');

try {
  $conexion = conectar();

  // Obtener parámetros de filtro
  $fecha = $_GET['fecha'] ?? '';
  $asesor = $_GET['asesor'] ?? '';
  $estado = $_GET['estado'] ?? '';
  $busqueda = $_GET['busqueda'] ?? '';

  // Construir consulta SQL dinámica
  $sql = "SELECT c.id_cita, 
                 cl.nombre_completo AS cliente, 
                 cl.id_cliente,
                 co.nombre_completo AS colaborador,
                 co.id_colaborador,
                 s.nombre_servicio, 
                 s.id_servicio,
                 s.precio AS valor_servicio,
                 c.fecha_cita, 
                 c.hora_cita, 
                 c.hora_fin,
                 c.estado, 
                 mp.tipo_pago, 
                 c.id_pago
          FROM citas c
          JOIN clientes cl ON c.id_cliente = cl.id_cliente
          JOIN colaboradores co ON c.id_colaborador = co.id_colaborador
          JOIN servicios s ON c.id_servicio = s.id_servicio
          LEFT JOIN medios_pago mp ON c.id_pago = mp.id_pago
          WHERE 1=1";

  $params = [];

  // Filtro por fecha
  if (!empty($fecha)) {
    $sql .= " AND c.fecha_cita = ?";
    $params[] = $fecha;
  }

  // Filtro por asesor
  if (!empty($asesor)) {
    $sql .= " AND c.id_colaborador = ?";
    $params[] = $asesor;
  }

  // Filtro por estado
  if (!empty($estado)) {
    $sql .= " AND c.estado = ?";
    $params[] = $estado;
  }

  // Filtro por búsqueda (cliente, asesor o servicio)
  if (!empty($busqueda)) {
    $sql .= " AND (cl.nombre_completo LIKE ? OR co.nombre_completo LIKE ? OR s.nombre_servicio LIKE ?)";
    $busquedaParam = "%{$busqueda}%";
    $params[] = $busquedaParam;
    $params[] = $busquedaParam;
    $params[] = $busquedaParam;
  }

  // Ordenar por fecha descendente
  $sql .= " ORDER BY c.fecha_cita DESC, c.hora_cita DESC";

  // Ejecutar consulta
  $stmt = $conexion->prepare($sql);
  $stmt->execute($params);
  $citas = $stmt->fetchAll(PDO::FETCH_ASSOC);

  // Obtener medios de pago para los selects
  $medios_pago_stmt = $conexion->query("SELECT id_pago, tipo_pago FROM medios_pago ORDER BY tipo_pago");
  $medios_pago = $medios_pago_stmt->fetchAll(PDO::FETCH_ASSOC);

  // Generar HTML de la tabla
  $html = '';

  if (count($citas) > 0) {
    $html .= '<div class="table-wrapper">';
    $html .= '<table class="citas-table">';
    $html .= '<thead>';
    $html .= '<tr>';
    $html .= '<th><i class="fas fa-user"></i> Cliente</th>';
    $html .= '<th><i class="fas fa-user-tie"></i> Asesor</th>';
    $html .= '<th><i class="fas fa-spa"></i> Servicio</th>';
    $html .= '<th><i class="fas fa-dollar-sign"></i> Valor</th>';
    $html .= '<th><i class="fas fa-calendar"></i> Fecha</th>';
    $html .= '<th><i class="fas fa-clock"></i> Horario</th>';
    $html .= '<th><i class="fas fa-info-circle"></i> Estado</th>';
    $html .= '<th><i class="fas fa-credit-card"></i> Pago</th>';
    $html .= '<th><i class="fas fa-cogs"></i> Acciones</th>';
    $html .= '</tr>';
    $html .= '</thead>';
    $html .= '<tbody id="tablaCitasBody">';

    foreach ($citas as $cita) {
      $estadoClass = strtolower($cita['estado']);
      $html .= '<tr class="cita-' . $estadoClass . '">';

      // Cliente
      $html .= '<td class="cliente-cell">' . htmlspecialchars($cita["cliente"]) . '</td>';

      // Asesor
      $html .= '<td class="asesor-cell">' . htmlspecialchars($cita["colaborador"]) . '</td>';

      // Servicio
      $html .= '<td class="servicio-cell">' . htmlspecialchars($cita["nombre_servicio"]) . '</td>';

      // Valor
      $html .= '<td class="valor-cell">$' . number_format($cita["valor_servicio"], 0, ',', '.') . '</td>';

      // Fecha
      $fecha = new DateTime($cita["fecha_cita"]);
      $html .= '<td class="fecha-cell">';
      $html .= $fecha->format("d/m/Y");
      $html .= '<br><small>' . ucfirst(strftime("%A", strtotime($cita["fecha_cita"]))) . '</small>';
      $html .= '</td>';

      // Horario
      $html .= '<td class="horario-cell">';
      $html .= date("g:i A", strtotime($cita["hora_cita"]));
      $html .= '<br><small>hasta ' . date("g:i A", strtotime($cita["hora_fin"])) . '</small>';
      $html .= '</td>';

      // Estado
      $html .= '<td class="estado-cell">';
      $html .= '<form action="citas_actualizar_estado.php" method="POST" class="form-inline-update">';
      $html .= '<input type="hidden" name="id_cita" value="' . $cita['id_cita'] . '">';
      $html .= '<select name="estado" class="select-estado select-estado-' . $cita['estado'] . '" onchange="this.form.submit()">';
      $html .= '<option value="pendiente"' . ($cita["estado"] === 'pendiente' ? ' selected' : '') . '>Pendiente</option>';
      $html .= '<option value="confirmada"' . ($cita["estado"] === 'confirmada' ? ' selected' : '') . '>Confirmada</option>';
      $html .= '<option value="cancelada"' . ($cita["estado"] === 'cancelada' ? ' selected' : '') . '>Cancelada</option>';
      $html .= '<option value="finalizada"' . ($cita["estado"] === 'finalizada' ? ' selected' : '') . '>Finalizada</option>';
      $html .= '</select>';
      $html .= '</form>';
      $html .= '</td>';

      // Pago
      $html .= '<td class="pago-cell">';
      $html .= '<form action="citas_actualizar_pago.php" method="POST" class="form-inline-update">';
      $html .= '<input type="hidden" name="id_cita" value="' . $cita['id_cita'] . '">';
      $html .= '<select name="id_pago" class="select-pago" onchange="this.form.submit()">';
      $html .= '<option value="">Sin asignar</option>';
      foreach ($medios_pago as $pago) {
        $selected = ($cita["id_pago"] == $pago['id_pago']) ? ' selected' : '';
        $html .= '<option value="' . $pago['id_pago'] . '"' . $selected . '>' . htmlspecialchars($pago['tipo_pago']) . '</option>';
      }
      $html .= '</select>';
      $html .= '</form>';
      $html .= '</td>';

      // Acciones
      $html .= '<td class="acciones-cell">';
      $html .= '<div class="action-buttons">';
      $html .= '<button class="btn-action btn-agregar-pequeño" onclick="abrirModalAgregar()">';
      $html .= '<i class="fas fa-plus"></i>';
      $html .= '</button>';
      $html .= '<button class="btn-action btn-editar" onclick=\'abrirModalEditar(' . json_encode($cita) . ')\'>';
      $html .= '<i class="fas fa-edit"></i>';
      $html .= '</button>';
      $html .= '<button class="btn-action btn-eliminar" onclick="confirmarEliminar(' . $cita['id_cita'] . ', \'' . htmlspecialchars($cita['cliente']) . '\')">';
      $html .= '<i class="fas fa-trash"></i>';
      $html .= '</button>';
      $html .= '</div>';
      $html .= '</td>';

      $html .= '</tr>';
    }

    $html .= '</tbody>';
    $html .= '</table>';
    $html .= '</div>';
  } else {
    // No hay resultados
    $html .= '<div class="empty-state">';
    $html .= '<i class="fas fa-search"></i>';
    $html .= '<h3>No se encontraron resultados</h3>';
    $html .= '<p>No hay citas que coincidan con los filtros aplicados</p>';
    $html .= '<button class="btn-agregar" onclick="limpiarFiltros()">';
    $html .= '<i class="fas fa-eraser"></i>';
    $html .= 'Limpiar Filtros';
    $html .= '</button>';
    $html .= '</div>';
  }

  // Respuesta JSON
  echo json_encode([
    "success" => true,
    "html" => $html,
    "total" => count($citas),
    "filtros_aplicados" => [
      "fecha" => $fecha,
      "asesor" => $asesor,
      "estado" => $estado,
      "busqueda" => $busqueda
    ]
  ]);
} catch (Exception $e) {
  http_response_code(500);
  echo json_encode([
    "success" => false,
    "error" => "Error al filtrar citas: " . $e->getMessage()
  ]);
}
