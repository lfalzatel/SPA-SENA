<?php
// citas/citas_actualizar.php
session_start();
require_once("../conexion.php");

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "administrador") {
  header("Location: ../login.php");
  exit;
}

$id_cita = $_POST["id_cita"] ?? null;
$estado  = $_POST["estado"] ?? null;
$id_pago = $_POST["id_pago"] ?? null;

if ($id_cita) {
  $conexion = conectar();

  if ($estado) {
    $stmt = $conexion->prepare("UPDATE citas SET estado=? WHERE id_cita=?");
    $stmt->execute([$estado, $id_cita]);
  }

  if ($id_pago !== null) {
    $stmt = $conexion->prepare("UPDATE citas SET id_pago=? WHERE id_cita=?");
    $stmt->execute([$id_pago ?: null, $id_cita]); // null si no seleccionó nada
  }
}

header("Location: citas_listar.php");
exit;
