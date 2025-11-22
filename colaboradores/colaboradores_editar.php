<?php
// colaboradores/editar.php
session_start();
require_once("../conexion.php");

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "administrador") {
  header("Location: ../login.php");
  exit;
}

$id = $_GET["id"] ?? null;
$conexion = conectar();

if (!$id) {
  header("Location: colaboradores_listar.php");
  exit;
}

$stmt = $conexion->prepare("SELECT * FROM colaboradores WHERE id_colaborador=?");
$stmt->execute([$id]);
$colaborador = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$colaborador) {
  header("Location: colaboradores_listar.php");
  exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $nombre = $_POST["nombre"] ?? "";
  $email = $_POST["email"] ?? "";
  $telefono = $_POST["telefono"] ?? "";
  $contrasena = $_POST["contrasena"] ?? "";
  $rol = $_POST["rol"] ?? "asesor";
  $estado = $_POST["estado"] ?? "activo";
  
  // === PREPARA UPDATE DE CONTRASEÑA SOLO SI VIENE NUEVA ===
$debe_actualizar_password = isset($_POST['contrasena']) && $_POST['contrasena'] !== '';
if ($debe_actualizar_password) {
    $contrasena_hash = password_hash((string)$_POST['contrasena'], PASSWORD_DEFAULT);
}

  $stmt = $conexion->prepare("UPDATE colaboradores SET nombre_completo=?, email=?, telefono=?, contrasena=?, rol=?, estado=? WHERE id_colaborador=?");
  $stmt->execute([$nombre, $email, $telefono, $contrasena_hash, $rol, $estado, $id]);

  header("Location: colaboradores_listar.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Editar Colaborador</title>
</head>

<body>
  <h1>Editar Colaborador</h1>
  <form method="post">
    <label>Nombre: <input type="text" name="nombre" value="<?= htmlspecialchars($colaborador["nombre_completo"]) ?>" required></label><br><br>
    <label>Email: <input type="email" name="email" value="<?= htmlspecialchars($colaborador["email"]) ?>" required></label><br><br>
    <label>Teléfono: <input type="text" name="telefono" value="<?= htmlspecialchars($colaborador["telefono"]) ?>"></label><br><br>
    <label>Contraseña: <input type="text" name="contrasena" value="<?= htmlspecialchars($colaborador["contrasena"]) ?>" required></label><br><br>
    <label>Rol:
      <select name="rol">
        <option value="asesor" <?= $colaborador["rol"] === "asesor" ? "selected" : "" ?>>Asesor</option>
        <option value="administrador" <?= $colaborador["rol"] === "administrador" ? "selected" : "" ?>>Administrador</option>
      </select>
    </label><br><br>
    <label>Estado:
      <select name="estado">
        <option value="activo" <?= $colaborador["estado"] === "activo" ? "selected" : "" ?>>Activo</option>
        <option value="inactivo" <?= $colaborador["estado"] === "inactivo" ? "selected" : "" ?>>Inactivo</option>
      </select>
    </label><br><br>
    <button type="submit">Actualizar</button>
  </form>
  <p><a href="colaboradores_listar.php">⬅ Volver</a></p>
</body>

</html>