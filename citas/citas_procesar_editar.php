<?php
// citas/citas_procesar_editar.php
session_start();
require_once("../conexion.php");

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "administrador") {
  header("Location: ../login.php");
  exit;
}

$conexion = conectar();

$id_cita = $_POST["id_cita"];
$id_cliente = $_POST["id_cliente"];
$id_colaborador = $_POST["id_colaborador"];
$id_servicio = $_POST["id_servicio"];
$id_pago = $_POST["id_pago"] ?? null;
$fecha_cita = $_POST["fecha_cita"];
$hora_cita = $_POST["hora_cita"];
$estado = $_POST["estado"];

// Obtenemos duración
$stmt = $conexion->prepare("SELECT duracion FROM servicios WHERE id_servicio=?");
$stmt->execute([$id_servicio]);
$duracion = $stmt->fetchColumn();

// Calculamos hora fin
$hora_fin = date("H:i:s", strtotime("$hora_cita +$duracion minutes"));

// Validamos traslape de citas (excluyendo la misma cita)
$sql = "SELECT COUNT(*) FROM citas 
        WHERE id_colaborador=? AND fecha_cita=? 
        AND id_cita<>? 
        AND ((hora_cita <= ? AND hora_fin > ?) 
        OR (hora_cita < ? AND hora_fin >= ?))";
$stmt = $conexion->prepare($sql);
$stmt->execute([$id_colaborador, $fecha_cita, $id_cita, $hora_cita, $hora_cita, $hora_fin, $hora_fin]);
$existeTraslape = $stmt->fetchColumn();

if ($existeTraslape > 0) {
  echo "<p style='color:red;'>Error: El asesor ya tiene otra cita en ese horario.</p>";
  echo "<a href='citas_editar.php?id=$id_cita'>Volver</a>";
  exit;
}

// Actualizamos cita
$sql = "UPDATE citas SET id_cliente=?, id_colaborador=?, id_servicio=?, id_pago=?, 
        fecha_cita=?, hora_cita=?, hora_fin=?, estado=? WHERE id_cita=?";
$stmt = $conexion->prepare($sql);
$stmt->execute([$id_cliente, $id_colaborador, $id_servicio, $id_pago, $fecha_cita, $hora_cita, $hora_fin, $estado, $id_cita]);

header("Location: citas_listar.php");
exit;
