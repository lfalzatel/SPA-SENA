<?php
// colaboradores/colaboradores_cambiar_estado.php
session_start();
require_once("../conexion.php");

// Validar que solo admin pueda ejecutar esta acción
if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "administrador") {
  echo json_encode(['success' => false, 'mensaje' => 'No autorizado']);
  exit;
}

// Validar que sea una petición POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  echo json_encode(['success' => false, 'mensaje' => 'Método no permitido']);
  exit;
}

// Obtener datos
$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
$estado = isset($_POST['estado']) ? $_POST['estado'] : '';

// Validar datos
if ($id <= 0 || !in_array($estado, ['activo', 'inactivo'])) {
  echo json_encode(['success' => false, 'mensaje' => 'Datos inválidos']);
  exit;
}

try {
  $conexion = conectar();

  // Verificar que el colaborador existe
  $stmt = $conexion->prepare("SELECT id_colaborador, nombre_completo FROM colaboradores WHERE id_colaborador = ?");
  $stmt->execute([$id]);
  $colaborador = $stmt->fetch(PDO::FETCH_ASSOC);

  if (!$colaborador) {
    echo json_encode(['success' => false, 'mensaje' => 'Colaborador no encontrado']);
    exit;
  }

  // Actualizar el estado
  $stmt = $conexion->prepare("UPDATE colaboradores SET estado = ? WHERE id_colaborador = ?");
  $resultado = $stmt->execute([$estado, $id]);

  if ($resultado) {
    $mensaje = $estado === 'activo'
      ? 'Colaborador activado correctamente'
      : 'Colaborador desactivado correctamente';

    echo json_encode([
      'success' => true,
      'mensaje' => $mensaje,
      'estado' => $estado
    ]);
  } else {
    echo json_encode(['success' => false, 'mensaje' => 'Error al actualizar el estado']);
  }
} catch (Exception $e) {
  echo json_encode([
    'success' => false,
    'mensaje' => 'Error en el servidor: ' . $e->getMessage()
  ]);
}
