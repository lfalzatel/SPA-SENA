<?php
// clientes/clientes_cambiar_estado.php
session_start();
require_once("../conexion.php");

// Validar que solo admin pueda entrar
if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "administrador") {
  header("Location: ../login.php");
  exit;
}

$id = $_GET["id"] ?? null;
$estado = $_GET["estado"] ?? null;

// Validar parámetros
if (!$id || !$estado || !in_array($estado, ['activo', 'inactivo'])) {
  $_SESSION["mensaje_error"] = "Parámetros inválidos";
  header("Location: clientes_listar.php");
  exit;
}

try {
  $conexion = conectar();

  // Verificar que el cliente existe
  $stmt_verificar = $conexion->prepare("SELECT nombre_completo, estado FROM clientes WHERE id_cliente = ?");
  $stmt_verificar->execute([$id]);
  $cliente = $stmt_verificar->fetch(PDO::FETCH_ASSOC);

  if (!$cliente) {
    $_SESSION["mensaje_error"] = "El cliente no existe";
    header("Location: clientes_listar.php");
    exit;
  }

  // Verificar si ya tiene ese estado
  if ($cliente["estado"] === $estado) {
    $_SESSION["mensaje_error"] = "El cliente ya se encuentra " . $estado;
    header("Location: clientes_listar.php");
    exit;
  }

  // Cambiar estado
  $stmt = $conexion->prepare("UPDATE clientes SET estado = ? WHERE id_cliente = ?");
  $stmt->execute([$estado, $id]);

  // Mensaje de éxito según la acción
  $accion = $estado === 'activo' ? 'activado' : 'desactivado';
  $_SESSION["mensaje_exito"] = "Cliente '" . htmlspecialchars($cliente["nombre_completo"]) . "' " . $accion . " correctamente";
} catch (PDOException $e) {
  $_SESSION["mensaje_error"] = "Error al cambiar el estado del cliente: " . $e->getMessage();
}

header("Location: clientes_listar.php");
exit;
