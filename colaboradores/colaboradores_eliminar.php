<?php
// colaboradores/eliminar.php
session_start();
require_once("../conexion.php");

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "administrador") {
  header("Location: ../login.php");
  exit;
}

$id = $_GET["id"] ?? null;

if ($id) {
  $conexion = conectar();
  $stmt = $conexion->prepare("DELETE FROM colaboradores WHERE id_colaborador=?");
  $stmt->execute([$id]);
}

header("Location: colaboradores_listar.php");
exit;
