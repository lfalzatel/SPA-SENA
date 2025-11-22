<?php
// panel_asesor.php
// Solo accesible si el rol es asesor
// MEJORADO: Mejor diseño, filtrado funcional y visualización optimizada

session_start();

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "asesor") {
  header("Location: login.php");
  exit;
}

require_once("conexion.php");
$conexion = conectar();

// Configurar zona horaria para Colombia
date_default_timezone_set('America/Bogota');

// Obtener estadísticas del asesor
$id_colaborador = $_SESSION["id_colaborador"];

// MEJORA: Fecha actual por defecto
$fecha_seleccionada = isset($_GET["fecha"]) ? $_GET["fecha"] : date("Y-m-d");
$es_hoy = $fecha_seleccionada === date("Y-m-d");

// Citas del día seleccionado del asesor
$stmt = $conexion->prepare("
  SELECT COUNT(*) FROM citas 
  WHERE id_colaborador = ? AND fecha_cita = ?
");
$stmt->execute([$id_colaborador, $fecha_seleccionada]);
$citas_dia = $stmt->fetchColumn();

// Citas pendientes del asesor (desde la fecha seleccionada en adelante)
$stmt = $conexion->prepare("
  SELECT COUNT(*) FROM citas 
  WHERE id_colaborador = ? AND fecha_cita >= ? AND estado = 'pendiente'
");
$stmt->execute([$id_colaborador, $fecha_seleccionada]);
$citas_pendientes = $stmt->fetchColumn();

// Total de citas del asesor (todas las fechas)
$stmt = $conexion->prepare("
  SELECT COUNT(*) FROM citas 
  WHERE id_colaborador = ?
");
$stmt->execute([$id_colaborador]);
$total_citas_asesor = $stmt->fetchColumn();

// MEJORA: Obtener citas del día con mejor ordenamiento
$stmt = $conexion->prepare("
  SELECT c.*, cl.nombre_completo as cliente_nombre, s.nombre_servicio, c.hora_cita, c.estado
  FROM citas c
  JOIN clientes cl ON c.id_cliente = cl.id_cliente
  JOIN servicios s ON c.id_servicio = s.id_servicio
  WHERE c.id_colaborador = ? AND c.fecha_cita = ?
  ORDER BY c.hora_cita ASC
");
$stmt->execute([$id_colaborador, $fecha_seleccionada]);
$citas_del_dia = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel Asesor - Madangel Spa</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="styles/panel_asesor.css">
</head>

<body>
  <!-- Header Mejorado -->
  <header class="header">
    <div class="logo">
      <img src="img/Logo.png" alt="Madangel Spa Logo" onerror="this.style.display='none'">
      <span>Madangel Spa</span>
    </div>
    <div class="user-info">
      <span class="welcome-text">
        <i class="fas fa-user-tie"></i>
        <?php echo htmlspecialchars($_SESSION["nombre_colaborador"]); ?>
        <small>Asesor</small>
      </span>
      <a href="logout.php" class="logout">
        <i class="fas fa-sign-out-alt"></i>
        Salir
      </a>
    </div>
  </header>

  <!-- MEJORA: Contenedor principal más organizado y centrado -->
  <div class="container">
    <main class="main">
      <!-- Sección de Bienvenida -->
      <div class="welcome-section">
        <h1 class="page-title">
          <i class="fas fa-calendar-check"></i>
          Panel de Asesor
        </h1>
        <p class="subtitle">Gestiona tus citas y servicios de manera eficiente</p>
      </div>

      <!-- MEJORA: Filtro de Fecha más visible y funcional -->
      <div class="filter-section">
        <form method="get" class="fecha-form">
          <div class="form-group">
            <label for="fecha">
              <i class="fas fa-calendar-alt"></i>
              Seleccionar fecha:
            </label>
            <input type="date" name="fecha" id="fecha" value="<?php echo htmlspecialchars($fecha_seleccionada); ?>" required>
          </div>
          <div class="form-actions">
            <button type="submit" class="btn-primary">
              <i class="fas fa-filter"></i>
              Filtrar
            </button>
            <?php if (!$es_hoy): ?>
              <a href="?" class="btn-secondary">
                <i class="fas fa-calendar-day"></i>
                Ir a hoy
              </a>
            <?php endif; ?>
          </div>
        </form>
      </div>

      <!-- MEJORA: Tarjetas de estadísticas más grandes y visibles -->
      <div class="stats-section">
        <div class="stats-cards">
          <div class="stat-card primary">
            <div class="stat-icon">
              <i class="fas fa-calendar-day"></i>
            </div>
            <div class="stat-content">
              <h3><?php echo $es_hoy ? 'Citas Hoy' : 'Citas del Día'; ?></h3>
              <span class="stat-number"><?php echo $citas_dia; ?></span>
              <small class="stat-label">
                <?php echo date("d/m/Y", strtotime($fecha_seleccionada)); ?>
                <?php if ($es_hoy): ?>
                  <span class="today-badge">HOY</span>
                <?php endif; ?>
              </small>
            </div>
          </div>

          <div class="stat-card warning">
            <div class="stat-icon">
              <i class="fas fa-clock"></i>
            </div>
            <div class="stat-content">
              <h3>Pendientes</h3>
              <span class="stat-number"><?php echo $citas_pendientes; ?></span>
              <small class="stat-label">Desde hoy en adelante</small>
            </div>
          </div>

          <div class="stat-card success">
            <div class="stat-icon">
              <i class="fas fa-chart-bar"></i>
            </div>
            <div class="stat-content">
              <h3>Total Citas</h3>
              <span class="stat-number"><?php echo $total_citas_asesor; ?></span>
              <small class="stat-label">Todas las fechas</small>
            </div>
          </div>
        </div>
      </div>

      <!-- MEJORA: Agenda del día mejorada -->
      <div class="schedule-section">
        <div class="section-header">
          <h2 class="section-title">
            <i class="fas fa-list-ul"></i>
            <?php echo $es_hoy ? 'Agenda de Hoy' : 'Agenda del ' . date("d/m/Y", strtotime($fecha_seleccionada)); ?>
          </h2>
          <?php if (!empty($citas_del_dia)): ?>
            <span class="badge badge-info"><?php echo count($citas_del_dia); ?> citas</span>
          <?php endif; ?>
        </div>

        <div class="schedule-card">
          <?php if (!empty($citas_del_dia)): ?>
            <div class="appointments-list">
              <?php foreach ($citas_del_dia as $index => $cita): ?>
                <!-- MEJORA: Diseño de citas más limpio y organizado -->
                <div class="appointment-item" style="animation-delay: <?php echo ($index * 0.1); ?>s;">
                  <div class="appointment-time">
                    <i class="fas fa-clock"></i>
                    <span class="time"><?php echo date("h:i A", strtotime($cita['hora_cita'])); ?></span>
                  </div>
                  <div class="appointment-details">
                    <h4 class="client-name">
                      <i class="fas fa-user"></i>
                      <?php echo htmlspecialchars($cita['cliente_nombre']); ?>
                    </h4>
                    <p class="service-name">
                      <i class="fas fa-spa"></i>
                      <?php echo htmlspecialchars($cita['nombre_servicio']); ?>
                    </p>
                  </div>
                  <div class="appointment-status">
                    <?php
                    // MEJORA: Estados con colores más distintivos
                    $estado_class = '';
                    $estado_icon = '';
                    switch ($cita['estado']) {
                      case 'pendiente':
                        $estado_class = 'status-pendiente';
                        $estado_icon = 'fa-hourglass-half';
                        break;
                      case 'confirmada':
                        $estado_class = 'status-confirmada';
                        $estado_icon = 'fa-check-circle';
                        break;
                      case 'completada':
                        $estado_class = 'status-completada';
                        $estado_icon = 'fa-check-double';
                        break;
                      case 'cancelada':
                        $estado_class = 'status-cancelada';
                        $estado_icon = 'fa-times-circle';
                        break;
                      default:
                        $estado_class = 'status-pendiente';
                        $estado_icon = 'fa-question-circle';
                    }
                    ?>
                    <span class="status-badge <?php echo $estado_class; ?>">
                      <i class="fas <?php echo $estado_icon; ?>"></i>
                      <?php echo ucfirst($cita['estado']); ?>
                    </span>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php else: ?>
            <!-- MEJORA: Estado vacío más atractivo -->
            <div class="empty-schedule">
              <div class="empty-icon">
                <i class="fas fa-calendar-times"></i>
              </div>
              <h3>No hay citas programadas</h3>
              <p>
                <?php if ($es_hoy): ?>
                  ¡Perfecto momento para descansar o preparar el siguiente día!
                <?php else: ?>
                  No hay citas programadas para <?php echo date("d/m/Y", strtotime($fecha_seleccionada)); ?>
                <?php endif; ?>
              </p>
              <a href="?" class="btn-empty-action">
                <i class="fas fa-calendar-plus"></i>
                Ver otras fechas
              </a>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </main>
  </div>

  <!-- MEJORA: Scripts optimizados -->
  <script>
    // Animaciones y efectos mejorados
    document.addEventListener('DOMContentLoaded', function() {
      // MEJORA: Animación de entrada
      setTimeout(() => {
        document.body.classList.add('loaded');
      }, 100);

      // MEJORA: Añadir animaciones a las tarjetas de citas
      const appointmentItems = document.querySelectorAll('.appointment-item');
      appointmentItems.forEach((item, index) => {
        item.style.opacity = '0';
        item.style.transform = 'translateY(20px)';
        setTimeout(() => {
          item.style.transition = 'all 0.4s ease';
          item.style.opacity = '1';
          item.style.transform = 'translateY(0)';
        }, 100 * index);
      });

      // MEJORA: Validación del formulario de fecha
      const fechaForm = document.querySelector('.fecha-form');
      const fechaInput = document.getElementById('fecha');

      if (fechaForm && fechaInput) {
        fechaForm.addEventListener('submit', function(e) {
          if (!fechaInput.value) {
            e.preventDefault();
            alert('Por favor selecciona una fecha');
            fechaInput.focus();
          }
        });
      }
    });

    // MEJORA: Actualización automática solo para el día actual (cada 5 minutos)
    <?php if ($es_hoy): ?>
      let autoRefreshInterval = setInterval(function() {
        location.reload();
      }, 300000); // 5 minutos

      // Limpiar intervalo al cerrar
      window.addEventListener('beforeunload', function() {
        clearInterval(autoRefreshInterval);
      });
    <?php endif; ?>
  </script>
</body>

</html>