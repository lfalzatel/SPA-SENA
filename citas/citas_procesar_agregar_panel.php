<?php
// citas/citas_procesar_agregar_panel.php
session_start();
require_once("../conexion.php");

// Validar sesión
if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "administrador") {
  header("Location: ../login.php");
  exit;
}

$conexion = conectar();

// Capturar datos del formulario
$id_cliente = $_POST["id_cliente"];
$id_colaborador = $_POST["id_colaborador"];
$id_servicio = $_POST["id_servicio"];
$id_pago = !empty($_POST["id_pago"]) ? $_POST["id_pago"] : null;
$fecha_cita = $_POST["fecha_cita"];
$hora_cita = $_POST["hora_cita"];

try {
  // Obtener duración del servicio
  $stmt = $conexion->prepare("SELECT duracion FROM servicios WHERE id_servicio=?");
  $stmt->execute([$id_servicio]);
  $duracion = $stmt->fetchColumn();

  // Calcular hora fin
  $hora_fin = date("H:i:s", strtotime("$hora_cita +$duracion minutes"));

  // Validar traslape de citas para el mismo asesor
  $sql = "SELECT COUNT(*) FROM citas 
          WHERE id_colaborador=? AND fecha_cita=? 
          AND ((hora_cita <= ? AND hora_fin > ?) 
          OR (hora_cita < ? AND hora_fin >= ?))";
  $stmt = $conexion->prepare($sql);
  $stmt->execute([$id_colaborador, $fecha_cita, $hora_cita, $hora_cita, $hora_fin, $hora_fin]);
  $existeTraslape = $stmt->fetchColumn();

  if ($existeTraslape > 0) {
    $_SESSION["mensaje_error"] = "El asesor ya tiene una cita en ese horario";
    header("Location: ../panel_admin.php");
  } else {
    // Insertar cita
    $sql = "INSERT INTO citas (id_cliente, id_colaborador, id_servicio, id_pago, fecha_cita, hora_cita, hora_fin, estado)
            VALUES (?, ?, ?, ?, ?, ?, ?, 'pendiente')";
    $stmt = $conexion->prepare($sql);
    $stmt->execute([$id_cliente, $id_colaborador, $id_servicio, $id_pago, $fecha_cita, $hora_cita, $hora_fin]);

    // Mensaje de éxito y redirigir de vuelta al panel_admin
    $_SESSION["mensaje_exito"] = "Cita agendada con éxito";
    header("Location: ../panel_admin.php");
  }
} catch (Exception $e) {
  $_SESSION["mensaje_error"] = "Error al agregar cita: " . $e->getMessage();
  header("Location: ../panel_admin.php");
}

exit;
