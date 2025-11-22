<?php
// citas/citas_actualizar_estado.php
session_start();
require_once("../conexion.php");

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "administrador") {
  header("Location: ../login.php");
  exit;
}

$id_cita = $_POST["id_cita"] ?? null;
$estado = $_POST["estado"] ?? null;

if ($id_cita && $estado) {
  try {
    $conexion = conectar();
    $stmt = $conexion->prepare("UPDATE citas SET estado=? WHERE id_cita=?");
    $stmt->execute([$estado, $id_cita]);
    $_SESSION["mensaje_exito"] = "Estado actualizado correctamente";
  } catch (Exception $e) {
    $_SESSION["mensaje_error"] = "Error al actualizar estado: " . $e->getMessage();
  }
}

header("Location: citas_listar.php");
exit;
