<?php
// colaboradores/agregar.php
session_start();
require_once("../conexion.php");

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "administrador") {
  header("Location: ../login.php");
  exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $nombre = $_POST["nombre"] ?? "";
  $email = $_POST["email"] ?? "";
  $telefono = $_POST["telefono"] ?? "";
  $contrasena = $_POST["contrasena"] ?? "";
  $rol = $_POST["rol"] ?? "asesor";
  $estado = $_POST["estado"] ?? "activo";

  if ($nombre === "" || $email === "" || $contrasena === "") {
    echo " Nombre, email y contraseña son obligatorios. <a href='colaboradores_agregar.php'>Volver</a>";
    exit;
  }

  // Validar longitud mínima de contraseña
  if (strlen($contrasena) < 8) {
    echo " La contraseña debe tener al menos 8 caracteres. <a href='colaboradores_agregar.php'>Volver</a>";
    exit;
  }

  // Encriptar la contraseña
  $contrasena_hash = password_hash($contrasena, PASSWORD_DEFAULT);



  $conexion = conectar();
  $stmt = $conexion->prepare("INSERT INTO colaboradores (nombre_completo, email, telefono, contrasena, rol, estado) VALUES (?, ?, ?, ?, ?, ?)");
  $stmt->execute([$nombre, $email, $telefono, $contrasena_hash, $rol, $estado]);

  header("Location: colaboradores_listar.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Agregar Colaborador</title>
</head>

<body>
  <h1>Agregar Colaborador</h1>
  <form method="post">
    <label>Nombre: <input type="text" name="nombre" required></label><br><br>
    <label>Email: <input type="email" name="email" required></label><br><br>
    <label>Teléfono: <input type="text" name="telefono"></label><br><br>
    <label>Contraseña: <input type="password" name="contrasena" required minlength="8" pattern=".{8,}"></label><br><br>
    <label>Rol:
      <select name="rol">
        <option value="asesor">Asesor</option>
        <option value="administrador">Administrador</option>
      </select>
    </label><br><br>
    <label>Estado:
      <select name="estado">
        <option value="activo">Activo</option>
        <option value="inactivo">Inactivo</option>
      </select>
    </label><br><br>
    <button type="submit">Guardar</button>
  </form>
  <p><a href="colaboradores_listar.php">⬅ Volver</a></p>
</body>

</html>