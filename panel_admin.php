<?php
session_start();
if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "administrador") {
  header("Location: login.php");
  exit;
}
require_once("conexion.php");
$conexion = conectar();

// Configurar zona horaria para Colombia
date_default_timezone_set('America/Bogota');

// Fecha actual o seleccionada
$fecha = isset($_GET["fecha"]) ? $_GET["fecha"] : date("Y-m-d");

// Total de citas
$stmt = $conexion->prepare("SELECT COUNT(*) FROM citas WHERE fecha_cita = ?");
$stmt->execute([$fecha]);
$total_citas = $stmt->fetchColumn();

// Citas por asesor
$stmt = $conexion->prepare("
  SELECT co.nombre_completo AS asesor, COUNT(*) AS cantidad
  FROM citas c
  JOIN colaboradores co ON c.id_colaborador = co.id_colaborador
  WHERE c.fecha_cita = ?
  GROUP BY co.nombre_completo
  ORDER BY cantidad DESC
");
$stmt->execute([$fecha]);
$citas_por_asesor = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Citas por servicio
$stmt = $conexion->prepare("
  SELECT s.nombre_servicio, COUNT(*) AS cantidad
  FROM citas c
  JOIN servicios s ON c.id_servicio = s.id_servicio
  WHERE c.fecha_cita = ?
  GROUP BY s.nombre_servicio
  ORDER BY cantidad DESC
");
$stmt->execute([$fecha]);
$citas_por_servicio = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Obtener listas para el modal de agregar cita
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
  <title>Panel Spa Madangel</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="styles/panel_ppal_admin.css">
  <link rel="stylesheet" href="styles/citas/citas_modales.css">
</head>

<body>
  <!-- Header -->
  <header class="header">
    <div class="logo">
      <img src="./img/Logo.png" alt="">
      Madangel Spa
    </div>

    <!-- Navegación en el header -->
    <nav class="header-nav">
      <!-- Botón Agregar Cita con modal -->
      <button onclick="abrirModalAgregarCita()" class="menu-link btn-agregar-cita">
        <i class="fas fa-plus-circle"></i>
        Agregar Cita
      </button>

      <a href="clientes/clientes_listar.php" target="contenido" class="menu-link" data-page="clientes_listar">
        <i class="fas fa-users"></i>
        Clientes
      </a>
      <a href="servicios/servicios_listar.php" target="contenido" class="menu-link" data-page="servicios_listar">
        <i class="fas fa-concierge-bell"></i>
        Servicios
      </a>
      <a href="colaboradores/colaboradores_listar.php" target="contenido" class="menu-link" data-page="colaboradores_listar">
        <i class="fas fa-user-tie"></i>
        Colaboradores
      </a>
      <a href="citas/citas_listar.php" target="contenido" class="menu-link" data-page="citas_listar">
        <i class="fas fa-calendar-alt"></i>
        Citas
      </a>
      <a href="reportes/reportes_panel.php" target="contenido" class="menu-link" data-page="reportes_panel">
        <i class="fas fa-file-excel"></i>
        Reportes
      </a>
    </nav>

    <div class="user-info">
      <span>
        <i class="fas fa-user-shield"></i>
        <?php echo htmlspecialchars($_SESSION["nombre_colaborador"]); ?>
      </span>
      <a href="logout.php" class="logout">
        <i class="fas fa-sign-out-alt"></i>
        Salir
      </a>
    </div>
  </header>

  <div class="container">
    <!-- Main Content -->
    <main class="main">
      <!-- Mensajes de Feedback (mostrar si existen) -->
      <?php if (isset($_SESSION["mensaje_exito"])): ?>
        <div class="mensaje-exito-panel">
          <i class="fas fa-check-circle"></i>
          <?= $_SESSION["mensaje_exito"] ?>
        </div>
        <?php
        $mostrar_citas = true; // Flag para cargar automáticamente citas_listar.php
        unset($_SESSION["mensaje_exito"]);
        ?>
      <?php endif; ?>

      <?php if (isset($_SESSION["mensaje_error"])): ?>
        <div class="mensaje-error-panel">
          <i class="fas fa-exclamation-circle"></i>
          <?= $_SESSION["mensaje_error"] ?>
        </div>
        <?php unset($_SESSION["mensaje_error"]); ?>
      <?php endif; ?>

      <!-- Título y formulario solo en panel principal -->
      <div id="panelPrincipal">
        <h1 class="page-title">
          <i class="fas fa-chart-line"></i>
          Panel principal de gestión
        </h1>

        <form method="get" class="fecha-form">
          <label for="fecha">Seleccionar fecha:</label>
          <input type="date" name="fecha" id="fecha" value="<?php echo htmlspecialchars($fecha); ?>">
          <button type="submit">
            <i class="fas fa-sync-alt"></i>
            Actualizar
          </button>
        </form>
      </div>

      <!-- Cards Dashboard -->
      <div class="cards" id="cardsDashboard">
        <div class="card">
          <h2>Total Citas</h2>
          <div class="total-citas"><?php echo $total_citas; ?></div>
        </div>

        <div class="card">
          <h2>Citas por Asesor</h2>
          <?php if (!empty($citas_por_asesor)): ?>
            <ul>
              <?php foreach ($citas_por_asesor as $row): ?>
                <li>
                  <?php echo htmlspecialchars($row["asesor"]); ?>
                  <span class="count"><?php echo $row["cantidad"]; ?></span>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php else: ?>
            <div class="empty-state">
              <i class="fas fa-calendar-times"></i>
              <p>Sin citas registradas para esta fecha</p>
            </div>
          <?php endif; ?>
        </div>

        <div class="card">
          <h2>Citas por Servicio</h2>
          <?php if (!empty($citas_por_servicio)): ?>
            <ul>
              <?php foreach ($citas_por_servicio as $row): ?>
                <li>
                  <?php echo htmlspecialchars($row["nombre_servicio"]); ?>
                  <span class="count"><?php echo $row["cantidad"]; ?></span>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php else: ?>
            <div class="empty-state">
              <i class="fas fa-spa"></i>
              <p>Sin servicios registrados para esta fecha</p>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <!-- Contenido dinámico (cuando seleccionas menú) -->
      <iframe name="contenido" class="iframe-contenido" id="iframeContenido" style="display:none;"></iframe>
    </main>
  </div>

  <!-- Modal para Agregar Cita -->
  <div id="modalAgregarCita" class="modal-overlay-form">
    <div class="modal-container-form">
      <div class="modal-header-form">
        <div class="modal-logo-container">
          <img src="./img/Logo.png" alt="Madangel Spa" class="modal-logo">
        </div>
        <h2>Agregar Nueva Cita</h2>
        <button class="btn-cerrar-modal" onclick="cerrarModalAgregarCita()">
          <i class="fas fa-times"></i>
        </button>
      </div>

      <form action="citas/citas_procesar_agregar_panel.php" method="POST" class="modal-form" id="formAgregarCitaPanel">
        <div class="form-group">
          <label for="clienteAgregarPanel">
            <i class="fas fa-user"></i>
            Cliente <span class="required">*</span>
          </label>
          <select id="clienteAgregarPanel" name="id_cliente" required>
            <option value="">Seleccione un cliente</option>
            <?php foreach ($clientes as $cliente): ?>
              <option value="<?= $cliente['id_cliente'] ?>"><?= htmlspecialchars($cliente['nombre_completo']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label for="asesorAgregarPanel">
            <i class="fas fa-user-tie"></i>
            Asesor <span class="required">*</span>
          </label>
          <select id="asesorAgregarPanel" name="id_colaborador" required>
            <option value="">Seleccione un asesor</option>
            <?php foreach ($asesores as $asesor): ?>
              <option value="<?= $asesor['id_colaborador'] ?>"><?= htmlspecialchars($asesor['nombre_completo']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label for="servicioAgregarPanel">
            <i class="fas fa-spa"></i>
            Servicio <span class="required">*</span>
          </label>
          <select id="servicioAgregarPanel" name="id_servicio" required>
            <option value="">Seleccione un servicio</option>
            <?php foreach ($servicios as $servicio): ?>
              <option value="<?= $servicio['id_servicio'] ?>" data-duracion="<?= $servicio['duracion'] ?>">
                <?= htmlspecialchars($servicio['nombre_servicio']) ?> - <?= $servicio['duracion'] ?> min - $<?= number_format($servicio['precio'], 0, ',', '.') ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="fechaAgregarPanel">
              <i class="fas fa-calendar"></i>
              Fecha <span class="required">*</span>
            </label>
            <input
              type="date"
              id="fechaAgregarPanel"
              name="fecha_cita"
              required>
          </div>

          <div class="form-group">
            <label for="horaAgregarPanel">
              <i class="fas fa-clock"></i>
              Hora <span class="required">*</span>
            </label>
            <input
              type="time"
              id="horaAgregarPanel"
              name="hora_cita"
              required>
          </div>
        </div>

        <div class="form-group">
          <label for="pagoAgregarPanel">
            <i class="fas fa-credit-card"></i>
            Medio de Pago
          </label>
          <select id="pagoAgregarPanel" name="id_pago">
            <option value="">Sin asignar</option>
            <?php foreach ($medios_pago as $pago): ?>
              <option value="<?= $pago['id_pago'] ?>"><?= htmlspecialchars($pago['tipo_pago']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="modal-footer-form">
          <button type="button" class="btn-modal-form btn-cancelar-form" onclick="cerrarModalAgregarCita()">
            <i class="fas fa-times"></i>
            Cancelar
          </button>
          <button type="submit" class="btn-modal-form btn-guardar-form">
            <i class="fas fa-save"></i>
            Guardar Cita
          </button>
        </div>
      </form>
    </div>
  </div>

  <script src="js/panel_admin.js"></script>
</body>

</html>