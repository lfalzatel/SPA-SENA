<?php
// citas/citas_agregar.php
session_start();
require_once("../conexion.php");

// Solo el administrador puede acceder
if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "administrador") {
  header("Location: ../login.php");
  exit;
}

$conexion = conectar();

// Traemos listas para el formulario
$clientes = $conexion->query("SELECT id_cliente, nombre_completo FROM clientes")->fetchAll(PDO::FETCH_ASSOC);
$asesores = $conexion->query("SELECT id_colaborador, nombre_completo FROM colaboradores WHERE rol='asesor' AND estado='activo'")->fetchAll(PDO::FETCH_ASSOC);
$servicios = $conexion->query("SELECT id_servicio, nombre_servicio, duracion FROM servicios")->fetchAll(PDO::FETCH_ASSOC);
$pago = $conexion->query("SELECT id_pago, tipo_pago FROM medios_pago")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Agregar Cita</title>
</head>

<body>
  <h1>Agregar Nueva Cita</h1>
  <form action="citas_procesar_agregar.php" method="post">
    <label>Cliente:</label>
    <select name="id_cliente" required>
      <option value="">Seleccione</option>
      <?php foreach ($clientes as $c): ?>
        <option value="<?= $c['id_cliente'] ?>"><?= $c['nombre_completo'] ?></option>
      <?php endforeach; ?>
    </select><br><br>

    <label>Asesor:</label>
    <select name="id_colaborador" required>
      <option value="">Seleccione</option>
      <?php foreach ($asesores as $a): ?>
        <option value="<?= $a['id_colaborador'] ?>"><?= $a['nombre_completo'] ?></option>
      <?php endforeach; ?>
    </select><br><br>

    <label>Servicio:</label>
    <select name="id_servicio" required>
      <option value="">Seleccione</option>
      <?php foreach ($servicios as $s): ?>
        <option value="<?= $s['id_servicio'] ?>"><?= $s['nombre_servicio'] ?> (<?= $s['duracion'] ?> min)</option>
      <?php endforeach; ?>
    </select><br><br>

    <label>Medio de pago:</label>
    <select name="id_pago">
      <option value="">Seleccione</option>
      <?php foreach ($pago as $p): ?>
        <option value="<?= $p['id_pago'] ?>"><?= $p['tipo_pago'] ?></option>
      <?php endforeach; ?>
    </select><br><br>

    <label>Fecha:</label>
    <input type="date" name="fecha_cita" required><br><br>

    <label>Hora inicio:</label>
    <input type="time" name="hora_cita" required><br><br>

    <input type="submit" value="Guardar Cita">
  </form>
  <br>
  <a href="citas_listar.php">Volver</a>
</body>

</html>