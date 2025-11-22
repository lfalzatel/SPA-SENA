<?php
// clientes/editar.php
session_start();
require_once("../conexion.php");

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "administrador") {
  header("Location: ../login.php");
  exit;
}

$conexion = conectar();
$id = $_GET["id"] ?? null;

if (!$id) {
  header("Location: listar.php");
  exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $nombre = $_POST["nombre"];
  $telefono = $_POST["telefono"];
  $email = $_POST["email"];

  $stmt = $conexion->prepare("UPDATE clientes SET nombre_completo=?, telefono=?, email=? WHERE id_cliente=?");
  $stmt->execute([$nombre, $telefono, $email, $id]);

  header("Location: listar.php");
  exit;
}

$stmt = $conexion->prepare("SELECT * FROM clientes WHERE id_cliente=?");
$stmt->execute([$id]);
$cliente = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$cliente) {
  header("Location: listar.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Editar Cliente</title>
  <link rel="stylesheet" href="../styles/clientes/clientes_editar.css">
</head>

<body>
  <h1>Editar Cliente</h1>
  <form method="POST">
    <label>Nombre:</label><br>
    <input type="text" name="nombre" value="<?= $cliente["nombre_completo"] ?>" required><br><br>

    <label>Teléfono:</label><br>
    <input type="text" name="telefono" value="<?= $cliente["telefono"] ?>"><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" value="<?= $cliente["email"] ?>"><br><br>

    <button type="submit">Actualizar</button>
  </form>
  <br>
  <a href="clientes_listar.php">⬅ Volver al listado</a>
</body>

</html>