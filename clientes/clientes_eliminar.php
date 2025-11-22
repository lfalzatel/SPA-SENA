<?php
// clientes/clientes_eliminar.php
session_start();
require_once("../conexion.php");

// Validar que solo admin pueda entrar
if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "administrador") {
  header("Location: ../login.php");
  exit;
}

$id = $_GET["id"] ?? null;

if ($id) {
  try {
    $conexion = conectar();

    // Verificar que el cliente existe
    $stmt_verificar = $conexion->prepare("SELECT nombre_completo FROM clientes WHERE id_cliente = ?");
    $stmt_verificar->execute([$id]);
    $cliente = $stmt_verificar->fetch(PDO::FETCH_ASSOC);

    if (!$cliente) {
      $_SESSION["mensaje_error"] = "El cliente no existe";
      header("Location: clientes_listar.php");
      exit;
    }

    // Cambiar estado a 'inactivo' en lugar de eliminar
    $stmt = $conexion->prepare("UPDATE clientes SET estado = 'inactivo' WHERE id_cliente = ?");
    $stmt->execute([$id]);

    $_SESSION["mensaje_exito"] = "Cliente '" . htmlspecialchars($cliente["nombre_completo"]) . "' desactivado correctamente";
  } catch (PDOException $e) {
    $_SESSION["mensaje_error"] = "Error al desactivar el cliente: " . $e->getMessage();
  }
} else {
  $_SESSION["mensaje_error"] = "ID de cliente no válido";
}

header("Location: clientes_listar.php");
exit;
