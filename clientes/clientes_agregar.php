<?php
// clientes/agregar.php
session_start();
require_once("../conexion.php");

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "administrador") {
  header("Location: ../login.php");
  exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $nombre = $_POST["nombre"];
  $telefono = $_POST["telefono"];
  $email = $_POST["email"];

  $conexion = conectar();
  $stmt = $conexion->prepare("INSERT INTO clientes (nombre_completo, telefono, email) VALUES (?, ?, ?)");
  $stmt->execute([$nombre, $telefono, $email]);

  header("Location: clientes_listar.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Agregar Cliente</title>
  <link rel="stylesheet" href="../styles/clientes/clientes_agregar.css">
</head>

<body>
  <h1>Agregar Cliente</h1>
  <form method="POST">
    <label>Nombre:</label><br>
    <input type="text" name="nombre" required><br><br>

    <label>Teléfono:</label><br>
    <input type="text" name="telefono"><br><br>

    <label>Email:</label><br>
    <input type="email" name="email"><br><br>

    <button type="submit">Guardar</button>
  </form>
  <br>
  <a href="clientes_listar.php">⬅ Volver al listado</a>
</body>

</html>