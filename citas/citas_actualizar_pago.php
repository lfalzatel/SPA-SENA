<?php
// citas/citas_actualizar_pago.php
session_start();
require_once("../conexion.php");

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "administrador") {
  header("Location: ../login.php");
  exit;
}

$id_cita = $_POST["id_cita"] ?? null;
$id_pago = $_POST["id_pago"] ?? null;

if ($id_cita !== null) {
  try {
    $conexion = conectar();
    $stmt = $conexion->prepare("UPDATE citas SET id_pago=? WHERE id_cita=?");
    $stmt->execute([$id_pago ?: null, $id_cita]);
    $_SESSION["mensaje_exito"] = "Medio de pago actualizado correctamente";
  } catch (Exception $e) {
    $_SESSION["mensaje_error"] = "Error al actualizar pago: " . $e->getMessage();
  }
}

header("Location: citas_listar.php");
exit;
