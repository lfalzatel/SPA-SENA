<?php
// citas/citas_editar.php
session_start();
require_once("../conexion.php");

// Solo el administrador puede acceder
if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "administrador") {
  header("Location: ../login.php");
  exit;
}

$conexion = conectar();
$id = $_GET["id"] ?? null;

if (!$id) {
  header("Location: citas_listar.php");
  exit;
}

// Traemos cita
$stmt = $conexion->prepare("SELECT * FROM citas WHERE id_cita=?");
$stmt->execute([$id]);
$cita = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$cita) {
  header("Location: citas_listar.php");
  exit;
}

// Traemos listas
$clientes = $conexion->query("SELECT id_cliente, nombre_completo FROM clientes")->fetchAll(PDO::FETCH_ASSOC);
$asesores = $conexion->query("SELECT id_colaborador, nombre_completo FROM colaboradores WHERE rol='asesor' AND estado='activo'")->fetchAll(PDO::FETCH_ASSOC);
$servicios = $conexion->query("SELECT id_servicio, nombre_servicio, duracion FROM servicios")->fetchAll(PDO::FETCH_ASSOC);
$pago = $conexion->query("SELECT id_pago, tipo_pago FROM medios_pago")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Editar Cita</title>
</head>

<body>
  <h1>Editar Cita</h1>
  <form action="citas_procesar_editar.php" method="post">
    <input type="hidden" name="id_cita" value="<?= $cita['id_cita'] ?>">

    <label>Cliente:</label>
    <select name="id_cliente" required>
      <?php foreach ($clientes as $c): ?>
        <option value="<?= $c['id_cliente'] ?>" <?= ($c['id_cliente'] == $cita['id_cliente']) ? 'selected' : '' ?>><?= $c['nombre_completo'] ?></option>
      <?php endforeach; ?>
    </select><br><br>

    <label>Asesor:</label>
    <select name="id_colaborador" required>
      <?php foreach ($asesores as $a): ?>
        <option value="<?= $a['id_colaborador'] ?>" <?= ($a['id_colaborador'] == $cita['id_colaborador']) ? 'selected' : '' ?>><?= $a['nombre_completo'] ?></option>
      <?php endforeach; ?>
    </select><br><br>

    <label>Servicio:</label>
    <select name="id_servicio" required>
      <?php foreach ($servicios as $s): ?>
        <option value="<?= $s['id_servicio'] ?>" <?= ($s['id_servicio'] == $cita['id_servicio']) ? 'selected' : '' ?>><?= $s['nombre_servicio'] ?> (<?= $s['duracion'] ?> min)</option>
      <?php endforeach; ?>
    </select><br><br>

    <label>Medio de pago:</label>
    <select name="id_pago">
      <option value="">Seleccione</option>
      <?php foreach ($pago as $p): ?>
        <option value="<?= $p['id_pago'] ?>" <?= ($p['id_pago'] == $cita['id_pago']) ? 'selected' : '' ?>><?= $p['tipo_pago'] ?></option>
      <?php endforeach; ?>
    </select><br><br>

    <label>Fecha:</label>
    <input type="date" name="fecha_cita" value="<?= $cita['fecha_cita'] ?>" required><br><br>

    <label>Hora inicio:</label>
    <input type="time" name="hora_cita" value="<?= $cita['hora_cita'] ?>" required><br><br>

    <label>Estado:</label>
    <select name="estado">
      <option value="pendiente" <?= ($cita['estado'] == 'pendiente') ? 'selected' : '' ?>>Pendiente</option>
      <option value="confirmada" <?= ($cita['estado'] == 'confirmada') ? 'selected' : '' ?>>Confirmada</option>
      <option value="cancelada" <?= ($cita['estado'] == 'cancelada') ? 'selected' : '' ?>>Cancelada</option>
      <option value="finalizada" <?= ($cita['estado'] == 'finalizada') ? 'selected' : '' ?>>Finalizada</option>
    </select><br><br>

    <input type="submit" value="Actualizar Cita">
  </form>
  <br>
  <a href="citas_listar.php">Volver</a>
</body>

</html>