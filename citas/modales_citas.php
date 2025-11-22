<?php
// modales_citas.php - Modales para agregar, editar y eliminar citas
?>

<!-- Modal para Agregar Cita -->
<div id="modalAgregarCita" class="modal-overlay-form">
  <div class="modal-container-form">
    <div class="modal-header-form">
      <div class="modal-logo-container">
        <img src="../img/Logo.png" alt="Madangel Spa" class="modal-logo">
      </div>
      <h2>Agregar Nueva Cita</h2>
      <button class="btn-cerrar-modal" onclick="cerrarModalAgregar()">
        <i class="fas fa-times"></i>
      </button>
    </div>

    <form method="POST" class="modal-form" id="formAgregarCita">
      <input type="hidden" name="accion" value="agregar">

      <div class="form-group">
        <label for="clienteAgregar">
          <i class="fas fa-user"></i>
          Cliente <span class="required">*</span>
        </label>
        <select id="clienteAgregar" name="id_cliente" required>
          <option value="">Seleccione un cliente</option>
          <?php foreach ($clientes as $cliente): ?>
            <option value="<?= $cliente['id_cliente'] ?>"><?= htmlspecialchars($cliente['nombre_completo']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group">
        <label for="asesorAgregar">
          <i class="fas fa-user-tie"></i>
          Asesor <span class="required">*</span>
        </label>
        <select id="asesorAgregar" name="id_colaborador" required>
          <option value="">Seleccione un asesor</option>
          <?php foreach ($asesores as $asesor): ?>
            <option value="<?= $asesor['id_colaborador'] ?>"><?= htmlspecialchars($asesor['nombre_completo']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group">
        <label for="servicioAgregar">
          <i class="fas fa-spa"></i>
          Servicio <span class="required">*</span>
        </label>
        <select id="servicioAgregar" name="id_servicio" required>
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
          <label for="fechaAgregar">
            <i class="fas fa-calendar"></i>
            Fecha <span class="required">*</span>
          </label>
          <input
            type="date"
            id="fechaAgregar"
            name="fecha_cita"
            required>
        </div>

        <div class="form-group">
          <label for="horaAgregar">
            <i class="fas fa-clock"></i>
            Hora <span class="required">*</span>
          </label>
          <input
            type="time"
            id="horaAgregar"
            name="hora_cita"
            required>
        </div>
      </div>

      <div class="form-group">
        <label for="pagoAgregar">
          <i class="fas fa-credit-card"></i>
          Medio de Pago
        </label>
        <select id="pagoAgregar" name="id_pago">
          <option value="">Sin asignar</option>
          <?php foreach ($medios_pago as $pago): ?>
            <option value="<?= $pago['id_pago'] ?>"><?= htmlspecialchars($pago['tipo_pago']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="modal-footer-form">
        <button type="button" class="btn-modal-form btn-cancelar-form" onclick="cerrarModalAgregar()">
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

<!-- Modal para Editar Cita -->
<div id="modalEditarCita" class="modal-overlay-form">
  <div class="modal-container-form">
    <div class="modal-header-form modal-header-editar">
      <div class="modal-logo-container">
        <img src="../img/Logo.png" alt="Madangel Spa" class="modal-logo">
      </div>
      <h2>Editar Cita</h2>
      <button class="btn-cerrar-modal" onclick="cerrarModalEditar()">
        <i class="fas fa-times"></i>
      </button>
    </div>

    <form method="POST" class="modal-form" id="formEditarCita">
      <input type="hidden" name="accion" value="editar">
      <input type="hidden" name="id_cita" id="idCitaEditar">

      <div class="form-group">
        <label for="clienteEditar">
          <i class="fas fa-user"></i>
          Cliente <span class="required">*</span>
        </label>
        <select id="clienteEditar" name="id_cliente" required>
          <option value="">Seleccione un cliente</option>
          <?php foreach ($clientes as $cliente): ?>
            <option value="<?= $cliente['id_cliente'] ?>"><?= htmlspecialchars($cliente['nombre_completo']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group">
        <label for="asesorEditar">
          <i class="fas fa-user-tie"></i>
          Asesor <span class="required">*</span>
        </label>
        <select id="asesorEditar" name="id_colaborador" required>
          <option value="">Seleccione un asesor</option>
          <?php foreach ($asesores as $asesor): ?>
            <option value="<?= $asesor['id_colaborador'] ?>"><?= htmlspecialchars($asesor['nombre_completo']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group">
        <label for="servicioEditar">
          <i class="fas fa-spa"></i>
          Servicio <span class="required">*</span>
        </label>
        <select id="servicioEditar" name="id_servicio" required>
          <option value="">Seleccione un servicio</option>
          <?php foreach ($servicios as $servicio): ?>
            <option value="<?= $servicio['id_servicio'] ?>">
              <?= htmlspecialchars($servicio['nombre_servicio']) ?> - <?= $servicio['duracion'] ?> min - $<?= number_format($servicio['precio'], 0, ',', '.') ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="fechaEditar">
            <i class="fas fa-calendar"></i>
            Fecha <span class="required">*</span>
          </label>
          <input
            type="date"
            id="fechaEditar"
            name="fecha_cita"
            required>
        </div>

        <div class="form-group">
          <label for="horaEditar">
            <i class="fas fa-clock"></i>
            Hora <span class="required">*</span>
          </label>
          <input
            type="time"
            id="horaEditar"
            name="hora_cita"
            required>
        </div>
      </div>

      <div class="form-group">
        <label for="estadoEditar">
          <i class="fas fa-info-circle"></i>
          Estado <span class="required">*</span>
        </label>
        <select id="estadoEditar" name="estado" required>
          <option value="pendiente">Pendiente</option>
          <option value="confirmada">Confirmada</option>
          <option value="cancelada">Cancelada</option>
          <option value="finalizada">Finalizada</option>
        </select>
      </div>

      <div class="form-group">
        <label for="pagoEditar">
          <i class="fas fa-credit-card"></i>
          Medio de Pago
        </label>
        <select id="pagoEditar" name="id_pago">
          <option value="">Sin asignar</option>
          <?php foreach ($medios_pago as $pago): ?>
            <option value="<?= $pago['id_pago'] ?>"><?= htmlspecialchars($pago['tipo_pago']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="modal-footer-form">
        <button type="button" class="btn-modal-form btn-cancelar-form" onclick="cerrarModalEditar()">
          <i class="fas fa-times"></i>
          Cancelar
        </button>
        <button type="submit" class="btn-modal-form btn-actualizar-form">
          <i class="fas fa-save"></i>
          Actualizar Cita
        </button>
      </div>
    </form>
  </div>
</div>

<!-- Modal de Confirmación de Eliminación -->
<div id="modalConfirmarEliminar" class="modal-confirmar-eliminar">
  <div class="modal-confirmar-container">
    <div class="modal-confirmar-header">
      <i class="fas fa-exclamation-triangle"></i>
      <h3>Confirmar Eliminación</h3>
    </div>
    <div class="modal-confirmar-body">
      <p>¿Está seguro de que desea eliminar la cita de:</p>
      <span class="modal-confirmar-cliente"></span>
      <div class="modal-confirmar-advertencia">
        <i class="fas fa-info-circle"></i>
        <span>Esta acción no se puede deshacer y toda la información de la cita se perderá permanentemente.</span>
      </div>
    </div>
    <div class="modal-confirmar-footer">
      <button class="btn-confirmar btn-cancelar-eliminar" onclick="cerrarModalEliminar()">
        <i class="fas fa-times"></i>
        Cancelar
      </button>
      <button class="btn-confirmar btn-eliminar-confirmar" id="btnConfirmarEliminar">
        <i class="fas fa-trash"></i>
        Sí, eliminar
      </button>
    </div>
  </div>
</div>