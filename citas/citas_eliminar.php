<?php
// citas/citas_eliminar.php
session_start();
require_once("../conexion.php");

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "administrador") {
  header("Location: ../login.php");
  exit;
}

$id = $_GET["id"] ?? null;

if ($id) {
  $conexion = conectar();
  $stmt = $conexion->prepare("DELETE FROM citas WHERE id_cita=?");
  $stmt->execute([$id]);
}

header("Location: citas_listar.php");
exit;
