<?php
// colaboradores/colaboradores_listar.php
session_start();
require_once("../conexion.php");

// Validar que solo admin pueda entrar
if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "administrador") {
  header("Location: ../login.php");
  exit;
}

$conexion = conectar();

// Procesar agregar colaborador
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["accion"]) && $_POST["accion"] === "agregar") {
  $nombre = trim($_POST["nombre"]);
  $email = trim($_POST["email"]);
  $telefono = trim($_POST["telefono"]);
  $rol = $_POST["rol"];
    $contrasena = $_POST["contrasena"];
    // Encriptar la contraseña antes de guardar
    $contrasena_hash = password_hash($contrasena, PASSWORD_DEFAULT);

  try {
      $stmt = $conexion->prepare("INSERT INTO colaboradores (nombre_completo, email, telefono, rol, contrasena) VALUES (?, ?, ?, ?, ?)");
      $stmt->execute([$nombre, $email, $telefono, $rol, $contrasena_hash]);
    $_SESSION["mensaje_exito"] = "Colaborador agregado exitosamente";
  } catch (Exception $e) {
    $_SESSION["mensaje_error"] = "Error al agregar colaborador: " . $e->getMessage();
  }

  header("Location: colaboradores_listar.php");
  exit;
}

// Procesar editar colaborador
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["accion"]) && $_POST["accion"] === "editar") {
  $id = $_POST["id_colaborador"];
  $nombre = trim($_POST["nombre"]);
  $email = trim($_POST["email"]);
  $telefono = trim($_POST["telefono"]);
  $rol = $_POST["rol"];

  try {
    // Si se proporciona nueva contraseña, actualizarla
    if (!empty($_POST["contrasena"])) {
      $contrasena = $_POST["contrasena"];
        // Encriptar la nueva contraseña antes de guardar
        $contrasena_hash = password_hash($contrasena, PASSWORD_DEFAULT);
      $stmt = $conexion->prepare("UPDATE colaboradores SET nombre_completo=?, email=?, telefono=?, rol=?, contrasena=? WHERE id_colaborador=?");
        $stmt->execute([$nombre, $email, $telefono, $rol, $contrasena_hash, $id]);
    } else {
      $stmt = $conexion->prepare("UPDATE colaboradores SET nombre_completo=?, email=?, telefono=?, rol=? WHERE id_colaborador=?");
      $stmt->execute([$nombre, $email, $telefono, $rol, $id]);
    }
    $_SESSION["mensaje_exito"] = "Colaborador actualizado exitosamente";
  } catch (Exception $e) {
    $_SESSION["mensaje_error"] = "Error al actualizar colaborador: " . $e->getMessage();
  }

  header("Location: colaboradores_listar.php");
  exit;
}

// Mostrar todos los colaboradores (activos e inactivos)
$stmt = $conexion->query("SELECT * FROM colaboradores ORDER BY estado DESC, id_colaborador DESC");
$colaboradores = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Listado de Colaboradores - Madangel Spa</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../styles/colaboradores/colaboradores_listar.css">
  <link rel="stylesheet" href="../styles/colaboradores/modal_colaboradores_activo_inactivo.css">
  <link rel="stylesheet" href="../styles/colaboradores/modales_colaboradores.css">
</head>

<body>
  <!-- Header Section -->
  <div class="page-header">
    <img src="../img/Logo.png" alt="Madangel Spa" class="img-page-header">
    <h1>Listado de Colaboradores</h1>
    <div class="nav-links">
      <div class="search-container">
        <i class="fas fa-search"></i>
        <input
          type="text"
          id="inputBuscar"
          placeholder="Buscar por nombre, email o rol..."
          onkeyup="buscarColaborador(this.value)">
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

  <!-- Tabla de Colaboradores -->
  <div class="table-container">
    <?php if (!empty($colaboradores)): ?>
      <div class="table-wrapper">
        <table class="colaboradores-table">
          <thead>
            <tr>
              <th>
                <i class="fas fa-user-tie"></i>
                Nombre Completo
              </th>
              <th>
                <i class="fas fa-envelope"></i>
                Email
              </th>
              <th>
                <i class="fas fa-phone"></i>
                Teléfono
              </th>
              <!-- <th>
                <i class="fas fa-lock"></i>
                Contraseña
              </th> -->
              <th>
                <i class="fas fa-user-tag"></i>
                Rol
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
            <?php foreach ($colaboradores as $colaborador): ?>
              <tr class="<?= $colaborador['estado'] === 'inactivo' ? 'colaborador-inactivo' : '' ?>">
                <td class="nombre-cell">
                  <?= htmlspecialchars($colaborador["nombre_completo"]) ?>
                </td>
                <td class="email-cell">
                  <?php if (!empty($colaborador["email"])): ?>
                    <a href="mailto:<?= htmlspecialchars($colaborador["email"]) ?>"
                      style="color: inherit; text-decoration: none;">
                      <?= htmlspecialchars($colaborador["email"]) ?>
                    </a>
                  <?php else: ?>
                    <span style="color: #10b981; font-style: italic;">Sin email</span>
                  <?php endif; ?>
                </td>
                <td class="telefono-cell">
                  <?php if (!empty($colaborador["telefono"])): ?>
                    <a href="tel:<?= htmlspecialchars($colaborador["telefono"]) ?>"
                      style="color: inherit; text-decoration: none;">
                      <?= htmlspecialchars($colaborador["telefono"]) ?>
                    </a>
                  <?php else: ?>
                    <span style="color: #10b981; font-style: italic;">Sin teléfono</span>
                  <?php endif; ?>
                </td>
                <!-- <td class="password-cell">
                  <div class="password-container">
                    <span class="password-text" data-password="<?= htmlspecialchars($colaborador["contrasena"]) ?>">
                      ••••••••
                    </span>
                    <button class="btn-toggle-password" onclick="togglePassword(this)">
                      <i class="fas fa-eye"></i>
                    </button>
                  </div>
                </td> -->
                <td class="rol-cell">
                  <span class="rol-badge <?= $colaborador["rol"] ?>">
                    <?php if ($colaborador["rol"] === "administrador"): ?>
                      <i class="fas fa-user-shield"></i> Administrador
                    <?php else: ?>
                      <i class="fas fa-user"></i> Asesor
                    <?php endif; ?>
                  </span>
                </td>
                <td class="estado-cell">
                  <label class="toggle-switch">
                    <input
                      type="checkbox"
                      class="toggle-estado"
                      data-id="<?= $colaborador["id_colaborador"] ?>"
                      data-nombre="<?= htmlspecialchars($colaborador["nombre_completo"]) ?>"
                      <?= $colaborador["estado"] === "activo" ? "checked" : "" ?>>
                    <span class="toggle-slider"></span>
                  </label>
                  <span class="estado-label <?= $colaborador["estado"] === "activo" ? "activo" : "inactivo" ?>">
                    <?= $colaborador["estado"] === "activo" ? "Activo" : "Inactivo" ?>
                  </span>
                </td>
                <td class="acciones-cell">
                  <div class="action-buttons">
                    <button
                      class="btn-action btn-editar"
                      onclick='abrirModalEditar(<?= json_encode($colaborador) ?>)'>
                      <i class="fas fa-edit"></i>
                    </button>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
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
            <p class="modal-colaborador-info">
              <strong>Colaborador:</strong> <span id="nombreColaboradorModal"></span>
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

      <!-- Modal para Agregar Colaborador -->
      <div id="modalAgregarColaborador" class="modal-overlay-form">
        <div class="modal-container-form">
          <div class="modal-header-form">
            <div class="modal-logo-container">
              <img src="../img/Logo.png" alt="Madangel Spa" class="modal-logo">
            </div>
            <h2>Agregar Nuevo Colaborador</h2>
            <button class="btn-cerrar-modal" onclick="cerrarModalAgregar()">
              <i class="fas fa-times"></i>
            </button>
          </div>

          <form method="POST" class="modal-form" id="formAgregarColaborador">
            <input type="hidden" name="accion" value="agregar">

            <div class="form-group">
              <label for="nombreAgregar">
                <i class="fas fa-user-tie"></i>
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
              <label for="emailAgregar">
                <i class="fas fa-envelope"></i>
                Email <span class="required">*</span>
              </label>
              <input
                type="email"
                id="emailAgregar"
                name="email"
                placeholder="ejemplo@correo.com"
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
              <label for="rolAgregar">
                <i class="fas fa-user-tag"></i>
                Rol <span class="required">*</span>
              </label>
              <select id="rolAgregar" name="rol" required>
                <option value="">Seleccione un rol</option>
                <option value="administrador">Administrador</option>
                <option value="asesor">Asesor</option>
              </select>
            </div>

            <div class="form-group">
              <label for="contrasenaAgregar">
                <i class="fas fa-lock"></i>
                Contraseña <span class="required">*</span>
              </label>
              <input
                type="password"
                id="contrasenaAgregar"
                name="contrasena"
                placeholder="Ingrese la contraseña"
                required
                autocomplete="off">
            </div>

            <div class="modal-footer-form">
              <button type="button" class="btn-modal-form btn-cancelar-form" onclick="cerrarModalAgregar()">
                <i class="fas fa-times"></i>
                Cancelar
              </button>
              <button type="submit" class="btn-modal-form btn-guardar-form">
                <i class="fas fa-save"></i>
                Guardar Colaborador
              </button>
            </div>
          </form>
        </div>
      </div>

      <!-- Modal para Editar Colaborador -->
      <div id="modalEditarColaborador" class="modal-overlay-form">
        <div class="modal-container-form">
          <div class="modal-header-form modal-header-editar">
            <div class="modal-logo-container">
              <img src="../img/Logo.png" alt="Madangel Spa" class="modal-logo">
            </div>
            <h2>Editar Colaborador</h2>
            <button class="btn-cerrar-modal" onclick="cerrarModalEditar()">
              <i class="fas fa-times"></i>
            </button>
          </div>

          <form method="POST" class="modal-form" id="formEditarColaborador">
            <input type="hidden" name="accion" value="editar">
            <input type="hidden" name="id_colaborador" id="idColaboradorEditar">

            <div class="form-group">
              <label for="nombreEditar">
                <i class="fas fa-user-tie"></i>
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
              <label for="emailEditar">
                <i class="fas fa-envelope"></i>
                Email <span class="required">*</span>
              </label>
              <input
                type="email"
                id="emailEditar"
                name="email"
                placeholder="ejemplo@correo.com"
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
              <label for="rolEditar">
                <i class="fas fa-user-tag"></i>
                Rol <span class="required">*</span>
              </label>
              <select id="rolEditar" name="rol" required>
                <option value="">Seleccione un rol</option>
                <option value="administrador">Administrador</option>
                <option value="asesor">Asesor</option>
              </select>
            </div>

            <div class="form-group">
              <label for="contrasenaEditar">
                <i class="fas fa-lock"></i>
                Nueva Contraseña <span class="optional">(Opcional)</span>
              </label>
              <input
                type="password"
                id="contrasenaEditar"
                name="contrasena"
                placeholder="Dejar vacío para mantener la actual"
                autocomplete="off">
              <small class="password-hint">Solo ingrese si desea cambiar la contraseña</small>
            </div>

            <div class="modal-footer-form">
              <button type="button" class="btn-modal-form btn-cancelar-form" onclick="cerrarModalEditar()">
                <i class="fas fa-times"></i>
                Cancelar
              </button>
              <button type="submit" class="btn-modal-form btn-actualizar-form">
                <i class="fas fa-save"></i>
                Actualizar Colaborador
              </button>
            </div>
          </form>
        </div>
      </div>

      <script src="../js/colaboradores_listar.js"></script>
      <script src="../js/colaboradores_modales.js"></script>
</body>

</html>
<?php else: ?>
  <div class="no-colaboradores">
    <i class="fas fa-user-slash"></i>
    <p>No hay colaboradores registrados.</p>
    <button class="btn-agregar-colaborador" onclick="abrirModalAgregar()">
      <i class="fas fa-plus"></i>
      Agregar Primer Colaborador
    </button>
  </div>
<?php endif; ?>
</div>