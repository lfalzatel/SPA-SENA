<?php
// citas/citas_listar.php
// Sistema de gestión de citas con cancelación soft delete
session_start();
require_once("../conexion.php");

// ============================================
// VALIDACIÓN DE ACCESO
// ============================================
// Solo administradores pueden acceder a este módulo
if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "administrador") {
  header("Location: ../login.php");
  exit;
}

$conexion = conectar();

// ============================================
// PROCESAR AGREGAR CITA
// ============================================
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["accion"]) && $_POST["accion"] === "agregar") {
  $id_cliente = $_POST["id_cliente"];
  $id_colaborador = $_POST["id_colaborador"];
  $id_servicio = $_POST["id_servicio"];
  $id_pago = !empty($_POST["id_pago"]) ? $_POST["id_pago"] : null;
  $fecha_cita = $_POST["fecha_cita"];
  $hora_cita = $_POST["hora_cita"];

  try {
    // Obtener duración del servicio seleccionado
    $stmt = $conexion->prepare("SELECT duracion FROM servicios WHERE id_servicio=?");
    $stmt->execute([$id_servicio]);
    $duracion = $stmt->fetchColumn();

    // Calcular hora de finalización basada en la duración del servicio
    $hora_fin = date("H:i:s", strtotime("$hora_cita +$duracion minutes"));

    // Validar que no exista traslape de horarios con otras citas del mismo colaborador
    // Solo se validan citas activas (visible = 1)
    $sql = "SELECT COUNT(*) FROM citas 
            WHERE id_colaborador=? 
            AND fecha_cita=? 
            AND visible=1
            AND ((hora_cita <= ? AND hora_fin > ?) 
            OR (hora_cita < ? AND hora_fin >= ?))";
    $stmt = $conexion->prepare($sql);
    $stmt->execute([$id_colaborador, $fecha_cita, $hora_cita, $hora_cita, $hora_fin, $hora_fin]);
    $existeTraslape = $stmt->fetchColumn();

    if ($existeTraslape > 0) {
      $_SESSION["mensaje_error"] = "El asesor ya tiene una cita en ese horario";
    } else {
      // Insertar nueva cita (por defecto visible=1 y estado='pendiente')
      $sql = "INSERT INTO citas (id_cliente, id_colaborador, id_servicio, id_pago, fecha_cita, hora_cita, hora_fin, estado, visible)
              VALUES (?, ?, ?, ?, ?, ?, ?, 'pendiente', 1)";
      $stmt = $conexion->prepare($sql);
      $stmt->execute([$id_cliente, $id_colaborador, $id_servicio, $id_pago, $fecha_cita, $hora_cita, $hora_fin]);
      $_SESSION["mensaje_exito"] = "Cita agregada exitosamente";
    }
  } catch (Exception $e) {
    $_SESSION["mensaje_error"] = "Error al agregar cita: " . $e->getMessage();
  }

  header("Location: citas_listar.php");
  exit;
}

// ============================================
// PROCESAR EDITAR CITA
// ============================================
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["accion"]) && $_POST["accion"] === "editar") {
  $id_cita = $_POST["id_cita"];
  $id_cliente = $_POST["id_cliente"];
  $id_colaborador = $_POST["id_colaborador"];
  $id_servicio = $_POST["id_servicio"];
  $id_pago = !empty($_POST["id_pago"]) ? $_POST["id_pago"] : null;
  $fecha_cita = $_POST["fecha_cita"];
  $hora_cita = $_POST["hora_cita"];
  $estado = $_POST["estado"];

  try {
    // Obtener duración del servicio
    $stmt = $conexion->prepare("SELECT duracion FROM servicios WHERE id_servicio=?");
    $stmt->execute([$id_servicio]);
    $duracion = $stmt->fetchColumn();

    // Calcular hora de finalización
    $hora_fin = date("H:i:s", strtotime("$hora_cita +$duracion minutes"));

    // Validar traslape de horarios (excluyendo la misma cita y solo citas visibles)
    $sql = "SELECT COUNT(*) FROM citas 
            WHERE id_colaborador=? 
            AND fecha_cita=? 
            AND id_cita<>? 
            AND visible=1
            AND ((hora_cita <= ? AND hora_fin > ?) 
            OR (hora_cita < ? AND hora_fin >= ?))";
    $stmt = $conexion->prepare($sql);
    $stmt->execute([$id_colaborador, $fecha_cita, $id_cita, $hora_cita, $hora_cita, $hora_fin, $hora_fin]);
    $existeTraslape = $stmt->fetchColumn();

    if ($existeTraslape > 0) {
      $_SESSION["mensaje_error"] = "El asesor ya tiene otra cita en ese horario";
    } else {
      // Actualizar información de la cita
      $sql = "UPDATE citas 
              SET id_cliente=?, id_colaborador=?, id_servicio=?, id_pago=?, 
                  fecha_cita=?, hora_cita=?, hora_fin=?, estado=? 
              WHERE id_cita=?";
      $stmt = $conexion->prepare($sql);
      $stmt->execute([$id_cliente, $id_colaborador, $id_servicio, $id_pago, $fecha_cita, $hora_cita, $hora_fin, $estado, $id_cita]);
      $_SESSION["mensaje_exito"] = "Cita actualizada exitosamente";
    }
  } catch (Exception $e) {
    $_SESSION["mensaje_error"] = "Error al actualizar cita: " . $e->getMessage();
  }

  header("Location: citas_listar.php");
  exit;
}

// ============================================
// PROCESAR CANCELAR CITA (SOFT DELETE)
// ============================================
// NUEVO: En lugar de eliminar permanentemente, se oculta la cita
// Esto permite mantener un historial completo de todas las citas
if (isset($_GET["cancelar"])) {
  $id_cita = $_GET["cancelar"];
  try {
    // Cambiar el campo 'visible' a 0 en lugar de eliminar el registro
    // La cita permanece en la base de datos para historial
    $stmt = $conexion->prepare("UPDATE citas SET visible=0 WHERE id_cita=?");
    $stmt->execute([$id_cita]);
    $_SESSION["mensaje_exito"] = "Cita cancelada exitosamente. Se ha movido al historial.";
  } catch (Exception $e) {
    $_SESSION["mensaje_error"] = "Error al cancelar cita: " . $e->getMessage();
  }
  header("Location: citas_listar.php");
  exit;
}

// ============================================
// CONSULTAR CITAS ACTIVAS (VISIBLES)
// ============================================
// MODIFICADO: Ahora solo se consultan las citas con visible=1
// Las citas canceladas (visible=0) permanecen en la BD pero no se muestran aquí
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
        WHERE c.visible = 1
        ORDER BY c.fecha_cita DESC, c.hora_cita DESC";

$stmt = $conexion->query($sql);
$citas = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ============================================
// OBTENER DATOS PARA LOS SELECT
// ============================================
// Cargar listas necesarias para los formularios
$clientes = $conexion->query("SELECT id_cliente, nombre_completo FROM clientes ORDER BY nombre_completo")->fetchAll(PDO::FETCH_ASSOC);

$asesores = $conexion->query("SELECT id_colaborador, nombre_completo FROM colaboradores WHERE rol='asesor' AND estado='activo' ORDER BY nombre_completo")->fetchAll(PDO::FETCH_ASSOC);

$servicios = $conexion->query("SELECT id_servicio, nombre_servicio, duracion, precio FROM servicios ORDER BY nombre_servicio")->fetchAll(PDO::FETCH_ASSOC);

$medios_pago = $conexion->query("SELECT id_pago, tipo_pago FROM medios_pago ORDER BY tipo_pago")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Listado de Citas - Madangel Spa</title>

  <!-- Fuentes e Iconos -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Estilos CSS -->
  <link rel="stylesheet" href="../styles/citas/citas_listar.css">
  <link rel="stylesheet" href="../styles/citas/citas_modales.css">
</head>

<body>
  <!-- ============================================ -->
  <!-- HEADER CON BÚSQUEDA Y FILTROS -->
  <!-- ============================================ -->
  <div class="page-header">
    <img src="../img/Logo.png" alt="Madangel Spa" class="img-page-header">
    <h1>Listado de Citas</h1>

    <div class="nav-links">
      <!-- Campo de Búsqueda -->
      <div class="search-container">
        <i class="fas fa-search"></i>
        <input
          type="text"
          id="inputBuscar"
          placeholder="Buscar por cliente, asesor o servicio..."
          onkeyup="buscarCita(this.value)"
          autocomplete="off">
      </div>

      <!-- Controles de Filtrado -->
      <div class="filtros-header">
        <!-- Filtro por Fecha -->
        <div class="filtro-item">
          <label for="filtroFecha">
            <i class="fas fa-calendar"></i>
          </label>
          <input
            type="date"
            id="filtroFecha"
            class="filtro-select"
            onchange="aplicarFiltros()">
        </div>

        <!-- Filtro por Asesor -->
        <div class="filtro-item">
          <label for="filtroAsesor">
            <i class="fas fa-user-tie"></i>
          </label>
          <select id="filtroAsesor" class="filtro-select" onchange="aplicarFiltros()">
            <option value="">Todos los asesores</option>
            <?php foreach ($asesores as $asesor): ?>
              <option value="<?= htmlspecialchars($asesor['nombre_completo']) ?>">
                <?= htmlspecialchars($asesor['nombre_completo']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <!-- Filtro por Estado -->
        <div class="filtro-item">
          <label for="filtroEstado">
            <i class="fas fa-info-circle"></i>
          </label>
          <select id="filtroEstado" class="filtro-select" onchange="aplicarFiltros()">
            <option value="">Todos los estados</option>
            <option value="pendiente">Pendiente</option>
            <option value="confirmada">Confirmada</option>
            <!-- <option value="cancelada">Cancelada</option> -->
            <option value="finalizada">Finalizada</option>
          </select>
        </div>

        <!-- Botón Limpiar Filtros -->
        <button class="btn-limpiar-filtros" onclick="limpiarFiltros()">
          <i class="fas fa-eraser"></i>
        </button>
      </div>
    </div>
  </div>

  <!-- ============================================ -->
  <!-- MENSAJES DE FEEDBACK -->
  <!-- ============================================ -->
  <?php if (isset($_SESSION["mensaje_exito"])): ?>
    <div class="mensaje-exito">
      <i class="fas fa-check-circle"></i>
      <?= $_SESSION["mensaje_exito"] ?>
    </div>
    <?php unset($_SESSION["mensaje_exito"]); ?>
  <?php endif; ?>

  <?php if (isset($_SESSION["mensaje_error"])): ?>
    <div class="mensaje-error">
      <i class="fas fa-exclamation-circle"></i>
      <?= $_SESSION["mensaje_error"] ?>
    </div>
    <?php unset($_SESSION["mensaje_error"]); ?>
  <?php endif; ?>

  <!-- ============================================ -->
  <!-- INDICADOR DE FILTROS ACTIVOS -->
  <!-- ============================================ -->
  <div id="indicadorFiltros" class="indicador-filtros" style="display: none;">
    <i class="fas fa-filter"></i>
    <span id="textoFiltros"></span>
    <button onclick="limpiarFiltros()" class="btn-cerrar-indicador">
      <i class="fas fa-times"></i>
    </button>
  </div>

  <!-- ============================================ -->
  <!-- TABLA DE CITAS -->
  <!-- ============================================ -->
  <div class="table-container">
    <div id="tablaCitasContainer">
      <?php if (!empty($citas)): ?>
        <div class="table-wrapper">
          <table class="citas-table">
            <thead>
              <tr>
                <th><i class="fas fa-user"></i> Cliente</th>
                <th><i class="fas fa-user-tie"></i> Asesor</th>
                <th><i class="fas fa-spa"></i> Servicio</th>
                <th><i class="fas fa-dollar-sign"></i> Valor</th>
                <th><i class="fas fa-calendar"></i> Fecha</th>
                <th><i class="fas fa-clock"></i> Horario</th>
                <th><i class="fas fa-info-circle"></i> Estado</th>
                <th><i class="fas fa-credit-card"></i> Pago</th>
                <th><i class="fas fa-cogs"></i> Acciones</th>
              </tr>
            </thead>
            <tbody id="tablaCitasBody">
              <?php foreach ($citas as $cita): ?>
                <!-- Cada fila tiene un ID único para manipulación dinámica -->
                <tr class="cita-<?= strtolower($cita['estado']) ?>" id="cita-row-<?= $cita['id_cita'] ?>" data-id-cita="<?= $cita['id_cita'] ?>">
                  <!-- Cliente -->
                  <td class="cliente-cell">
                    <?= htmlspecialchars($cita["cliente"]) ?>
                  </td>

                  <!-- Asesor -->
                  <td class="asesor-cell">
                    <?= htmlspecialchars($cita["colaborador"]) ?>
                  </td>

                  <!-- Servicio -->
                  <td class="servicio-cell">
                    <?= htmlspecialchars($cita["nombre_servicio"]) ?>
                  </td>

                  <!-- Valor del Servicio -->
                  <td class="valor-cell">
                    $<?= number_format($cita["valor_servicio"], 0, ',', '.') ?>
                  </td>

                  <!-- Fecha de la Cita -->
                  <td class="fecha-cell">
                    <?php
                    $fecha = new DateTime($cita["fecha_cita"]);
                    echo $fecha->format("d/m/Y");
                    ?>
                    <br>
                    <small><?php
                      // Mostrar día de la semana en español
                      $dias_semana = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
                      echo $dias_semana[date('w', strtotime($cita["fecha_cita"]))];
                    ?></small>
                  </td>

                  <!-- Horario -->
                  <td class="horario-cell">
                    <?= date("g:i A", strtotime($cita["hora_cita"])) ?>
                    <br>
                    <small>hasta <?= date("g:i A", strtotime($cita["hora_fin"])) ?></small>
                  </td>

                  <!-- Estado (con actualización inline) -->
                  <td class="estado-cell">
                    <form action="citas_actualizar_estado.php" method="POST" class="form-inline-update">
                      <input type="hidden" name="id_cita" value="<?= $cita['id_cita'] ?>">
                      <select name="estado" class="select-estado select-estado-<?= $cita['estado'] ?>" onchange="this.form.submit()">
                        <option value="pendiente" <?= $cita["estado"] === 'pendiente' ? 'selected' : '' ?>>Pendiente</option>
                        <option value="confirmada" <?= $cita["estado"] === 'confirmada' ? 'selected' : '' ?>>Confirmada</option>
                        <option value="cancelada" <?= $cita["estado"] === 'cancelada' ? 'selected' : '' ?>>Cancelada</option>
                        <option value="finalizada" <?= $cita["estado"] === 'finalizada' ? 'selected' : '' ?>>Finalizada</option>
                      </select>
                    </form>
                  </td>

                  <!-- Medio de Pago (con actualización inline) -->
                  <td class="pago-cell">
                    <form action="citas_actualizar_pago.php" method="POST" class="form-inline-update">
                      <input type="hidden" name="id_cita" value="<?= $cita['id_cita'] ?>">
                      <select name="id_pago" class="select-pago" onchange="this.form.submit()">
                        <option value="">Sin asignar</option>
                        <?php foreach ($medios_pago as $pago): ?>
                          <option value="<?= $pago['id_pago'] ?>" <?= $cita["id_pago"] == $pago['id_pago'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($pago['tipo_pago']) ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                    </form>
                  </td>

                  <!-- Botones de Acción -->
                  <td class="acciones-cell">
                    <div class="action-buttons">
                      <!-- Botón Editar -->
                      <button
                        class="btn-action btn-editar"
                        onclick='abrirModalEditar(<?= json_encode($cita) ?>)'>
                        <i class="fas fa-edit"></i>
                      </button>

                      <!-- MODIFICADO: Botón Cancelar (antes era Eliminar) -->
                      <!-- Ahora usa la función confirmarCancelar en lugar de confirmarEliminar -->
                      <button
                        class="btn-action btn-cancelar"
                        onclick="confirmarCancelar(<?= $cita['id_cita'] ?>, '<?= htmlspecialchars($cita['cliente']) ?>')">
                        <i class="fas fa-ban"></i>
                      </button>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <!-- Estado vacío cuando no hay citas -->
        <div class="empty-state">
          <i class="fas fa-calendar-times"></i>
          <h3>No hay citas registradas</h3>
          <p>Comienza agendando la primera cita</p>
          <button class="btn-agregar" onclick="abrirModalAgregar()">
            <i class="fas fa-plus"></i>
            Agregar Primera Cita
          </button>
        </div>
      <?php endif; ?>
    </div>

    <!-- Loader para cuando se aplican filtros -->
    <div id="loaderFiltros" class="loader-filtros" style="display: none;">
      <div class="spinner"></div>
      <p>Filtrando citas...</p>
    </div>
  </div>

  <!-- ============================================ -->
  <!-- MODALES -->
  <!-- ============================================ -->
  <?php include 'modales_citas.php'; ?>

  <!-- ============================================ -->
  <!-- SCRIPTS -->
  <!-- ============================================ -->
  <script src="../js/citas_listar.js"></script>
  <script src="../js/citas_modales.js"></script>
  <script src="../js/citas_filtros.js"></script>
</body>

</html>