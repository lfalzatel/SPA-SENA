<?php
// clientes/clientes_listar.php
session_start();
require_once("../conexion.php");

// Validar que solo admin pueda entrar
if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "administrador") {
  header("Location: ../login.php");
  exit;
}

$conexion = conectar();

// Procesar agregar cliente
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["accion"]) && $_POST["accion"] === "agregar") {
  $nombre = trim($_POST["nombre"]);
  $telefono = trim($_POST["telefono"]);
  $email = trim($_POST["email"]);

  try {
    $stmt = $conexion->prepare("INSERT INTO clientes (nombre_completo, telefono, email) VALUES (?, ?, ?)");
    $stmt->execute([$nombre, $telefono, $email]);
    $_SESSION["mensaje_exito"] = "Cliente agregado exitosamente";
  } catch (Exception $e) {
    $_SESSION["mensaje_error"] = "Error al agregar cliente: " . $e->getMessage();
  }

  header("Location: clientes_listar.php");
  exit;
}

// Procesar editar cliente
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["accion"]) && $_POST["accion"] === "editar") {
  $id = $_POST["id_cliente"];
  $nombre = trim($_POST["nombre"]);
  $telefono = trim($_POST["telefono"]);
  $email = trim($_POST["email"]);

  try {
    $stmt = $conexion->prepare("UPDATE clientes SET nombre_completo=?, telefono=?, email=? WHERE id_cliente=?");
    $stmt->execute([$nombre, $telefono, $email, $id]);
    $_SESSION["mensaje_exito"] = "Cliente actualizado exitosamente";
  } catch (Exception $e) {
    $_SESSION["mensaje_error"] = "Error al actualizar cliente: " . $e->getMessage();
  }

  header("Location: clientes_listar.php");
  exit;
}

// Mostrar todos los clientes (activos e inactivos)
$stmt = $conexion->query("SELECT * FROM clientes ORDER BY estado DESC, id_cliente DESC");
$clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Listado de Clientes - Madangel Spa</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../styles/clientes/clientes_listar.css">
  <link rel="stylesheet" href="../styles/clientes/modal_clientes_activo_inactivo.css">
  <link rel="stylesheet" href="../styles/clientes/modales_clientes.css">
</head>

<body>
  <!-- Header Section -->
  <div class="page-header">
    <img src="../img/Logo.png" alt="Madamgel Spa" class="img-page-header">
    <h1>Listado de Clientes</h1>
    <div class="nav-links">
      <div class="search-container">
        <i class="fas fa-search"></i>
        <input
          type="text"
          id="inputBuscar"
          placeholder="Buscar por nombre, teléfono o email..."
          onkeyup="buscarCliente(this.value)">
      </div>
    </div>
      <button
      class="btn-action btn-agregar-pequeño"
      onclick="abrirModalAgregar()"
     >
      <i>Agregar</i>
      <i class="fas fa-plus"></i>
    </button>
  </div>

  <!-- Mensajes de Feedback -->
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

  <!-- Tabla de Clientes -->
  <div class="table-container">
    <?php if (!empty($clientes)): ?>
      <div class="table-wrapper">
        <table class="clientes-table">
          <thead>
            <tr>
              <th>
                <i class="fas fa-user"></i>
                Nombre Completo
              </th>
              <th>
                <i class="fas fa-phone"></i>
                Teléfono
              </th>
              <th>
                <i class="fas fa-envelope"></i>
                Email
              </th>
              <th>
                <i class="fas fa-calendar-plus"></i>
                Fecha Registro
              </th>
              <th>
                <i class="fas fa-toggle-on"></i>
                Estado
              </th>
              <th>
                <i class="fas fa-cogs"></i>
                Acciones
              </th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($clientes as $cliente): ?>
              <tr class="<?= $cliente['estado'] === 'inactivo' ? 'cliente-inactivo' : '' ?>">
                <td class="nombre-cell">
                  <?= htmlspecialchars($cliente["nombre_completo"]) ?>
                </td>
                <td class="telefono-cell">
                  <?php if (!empty($cliente["telefono"])): ?>
                    <a href="tel:<?= htmlspecialchars($cliente["telefono"]) ?>"
                      style="color: inherit; text-decoration: none;">
                      <?= htmlspecialchars($cliente["telefono"]) ?>
                    </a>
                  <?php else: ?>
                    <span style="color: #10b981; font-style: italic;">Sin teléfono</span>
                  <?php endif; ?>
                </td>
                <td class="email-cell">
                  <?php if (!empty($cliente["email"])): ?>
                    <a href="mailto:<?= htmlspecialchars($cliente["email"]) ?>"
                      style="color: inherit; text-decoration: none;">
                      <?= htmlspecialchars($cliente["email"]) ?>
                    </a>
                  <?php else: ?>
                    <span style="color: #10b981; font-style: italic;">Sin email</span>
                  <?php endif; ?>
                </td>
                <td class="fecha-cell">
                  <?php
                  $fecha = new DateTime($cliente["fecha_registro"]);
                  echo $fecha->format("d/m/Y");
                  ?>
                </td>
                <td class="estado-cell">
                  <label class="toggle-switch">
                    <input
                      type="checkbox"
                      class="toggle-estado"
                      data-id="<?= $cliente["id_cliente"] ?>"
                      data-nombre="<?= htmlspecialchars($cliente["nombre_completo"]) ?>"
                      <?= $cliente["estado"] === "activo" ? "checked" : "" ?>>
                    <span class="toggle-slider"></span>
                  </label>
                  <span class="estado-label <?= $cliente["estado"] === "activo" ? "activo" : "inactivo" ?>">
                    <?= $cliente["estado"] === "activo" ? "Activo" : "Inactivo" ?>
                  </span>
                </td>
                <td class="acciones-cell">
                  <div class="action-buttons">
                    <button
                      class="btn-action btn-editar"
                      onclick='abrirModalEditar(<?= json_encode($cliente) ?>)'>
                      <i class="fas fa-edit"></i>
                    </button>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <!-- Estado vacío -->
      <div class="empty-state">
        <i class="fas fa-users-slash"></i>
        <h3>No hay clientes registrados</h3>
        <p>Comienza agregando tu primer cliente al sistema</p>
        <button class="btn-agregar" onclick="abrirModalAgregar()">
          <i class="fas fa-plus"></i>
          Agregar Primer Cliente
        </button>
      </div>
    <?php endif; ?>
  </div>

  <!-- Modal de Confirmación de Cambio de Estado -->
  <div id="modalCambiarEstado" class="modal-overlay">
    <div class="modal-container">
      <div class="modal-header">
        <div class="modal-icon-warning">
          <i class="fas fa-exchange-alt"></i>
        </div>
        <h2 id="modalTitulo">Confirmar Cambio de Estado</h2>
      </div>

      <div class="modal-body">
        <p class="modal-cliente-info">
          <strong>Cliente:</strong> <span id="nombreClienteModal"></span>
        </p>
        <div class="modal-warning-list" id="modalContenido">
          <!-- Contenido dinámico según la acción -->
        </div>
        <p class="modal-pregunta" id="modalPregunta">¿Estás seguro de continuar?</p>
      </div>

      <div class="modal-footer">
        <button id="btnCancelar" class="btn-modal btn-cancelar">
          <i class="fas fa-times"></i>
          Cancelar
        </button>
        <button id="btnConfirmarCambio" class="btn-modal btn-confirmar-cambio">
          <i class="fas fa-check"></i>
          Confirmar
        </button>
      </div>
    </div>
  </div>

  <!-- Modal para Agregar Cliente -->
  <div id="modalAgregarCliente" class="modal-overlay-form">
    <div class="modal-container-form">
      <div class="modal-header-form">
        <div class="modal-logo-container">
          <img src="../img/Logo.png" alt="Madangel Spa" class="modal-logo">
        </div>
        <h2>Agregar Nuevo Cliente</h2>
        <button class="btn-cerrar-modal" onclick="cerrarModalAgregar()">
          <i class="fas fa-times"></i>
        </button>
      </div>

      <form method="POST" class="modal-form" id="formAgregarCliente">
        <input type="hidden" name="accion" value="agregar">

        <div class="form-group">
          <label for="nombreAgregar">
            <i class="fas fa-user"></i>
            Nombre Completo <span class="required">*</span>
          </label>
          <input
            type="text"
            id="nombreAgregar"
            name="nombre"
            placeholder="Ingrese el nombre completo"
            required
            autocomplete="off">
        </div>

        <div class="form-group">
          <label for="telefonoAgregar">
            <i class="fas fa-phone"></i>
            Teléfono
          </label>
          <input
            type="tel"
            id="telefonoAgregar"
            name="telefono"
            placeholder="Ej: 3001234567"
            autocomplete="off">
        </div>

        <div class="form-group">
          <label for="emailAgregar">
            <i class="fas fa-envelope"></i>
            Email
          </label>
          <input
            type="email"
            id="emailAgregar"
            name="email"
            placeholder="ejemplo@correo.com"
            autocomplete="off">
        </div>

        <div class="modal-footer-form">
          <button type="button" class="btn-modal-form btn-cancelar-form" onclick="cerrarModalAgregar()">
            <i class="fas fa-times"></i>
            Cancelar
          </button>
          <button type="submit" class="btn-modal-form btn-guardar-form">
            <i class="fas fa-save"></i>
            Guardar Cliente
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Modal para Editar Cliente -->
  <div id="modalEditarCliente" class="modal-overlay-form">
    <div class="modal-container-form">
      <div class="modal-header-form modal-header-editar">
        <div class="modal-logo-container">
          <img src="../img/Logo.png" alt="Madangel Spa" class="modal-logo">
        </div>
        <h2>Editar Cliente</h2>
        <button class="btn-cerrar-modal" onclick="cerrarModalEditar()">
          <i class="fas fa-times"></i>
        </button>
      </div>

      <form method="POST" class="modal-form" id="formEditarCliente">
        <input type="hidden" name="accion" value="editar">
        <input type="hidden" name="id_cliente" id="idClienteEditar">

        <div class="form-group">
          <label for="nombreEditar">
            <i class="fas fa-user"></i>
            Nombre Completo <span class="required">*</span>
          </label>
          <input
            type="text"
            id="nombreEditar"
            name="nombre"
            placeholder="Ingrese el nombre completo"
            required
            autocomplete="off">
        </div>

        <div class="form-group">
          <label for="telefonoEditar">
            <i class="fas fa-phone"></i>
            Teléfono
          </label>
          <input
            type="tel"
            id="telefonoEditar"
            name="telefono"
            placeholder="Ej: 3001234567"
            autocomplete="off">
        </div>

        <div class="form-group">
          <label for="emailEditar">
            <i class="fas fa-envelope"></i>
            Email
          </label>
          <input
            type="email"
            id="emailEditar"
            name="email"
            placeholder="ejemplo@correo.com"
            autocomplete="off">
        </div>

        <div class="modal-footer-form">
          <button type="button" class="btn-modal-form btn-cancelar-form" onclick="cerrarModalEditar()">
            <i class="fas fa-times"></i>
            Cancelar
          </button>
          <button type="submit" class="btn-modal-form btn-actualizar-form">
            <i class="fas fa-save"></i>
            Actualizar Cliente
          </button>
        </div>
      </form>
    </div>
  </div>

  <script src="../js/clientes_listar.js"></script>
  <script src="../js/clientes_modales.js"></script>
</body>

</html>