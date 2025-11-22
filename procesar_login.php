<?php
// procesar_login.php
// Valida las credenciales y crea la sesión

session_start();
require_once("conexion.php"); // usamos tu función conectar()

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = $_POST["email"] ?? '';
  $contrasena = $_POST["contrasena"] ?? '';

  if ($email === '' || $contrasena === '') {
    echo "❌ Completa todos los campos. <a href='login.php'>Volver</a>";
    exit;
  }

  $conexion = conectar();

  if ($conexion) {
    // Busca solo por email (no por contraseña)
    $sql = "SELECT id_colaborador, nombre_completo, email, contrasena, rol, estado
            FROM colaboradores WHERE email = :email LIMIT 1";
    $stmt = $conexion->prepare($sql);
    $stmt->execute([":email" => $email]);
    $colaborador = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($colaborador && $colaborador["estado"] === "activo" && password_verify($contrasena, $colaborador["contrasena"])) {
      // Rehash si el coste cambió
      if (password_needs_rehash($colaborador["contrasena"], PASSWORD_DEFAULT)) {
        $newHash = password_hash($contrasena, PASSWORD_DEFAULT);
        $u = $conexion->prepare("UPDATE colaboradores SET contrasena = :h WHERE id_colaborador = :id");
        $u->execute([":h" => $newHash, ":id" => $colaborador["id_colaborador"]]);
      }

      // Sesión
      $_SESSION["id_colaborador"] = $colaborador["id_colaborador"];
      $_SESSION["nombre_colaborador"] = $colaborador["nombre_completo"];
      $_SESSION["rol"] = $colaborador["rol"];

      // Redirigimos según el rol
      if ($colaborador["rol"] === "administrador") {
        header("Location: panel_admin.php");
      } else {
        header("Location: panel_asesor.php");
      }
      exit;
    } else {
      // Redirigir al login con indicador de error para mostrar mensaje
      header("Location: login.php?error=1");
      exit;
    }
  } else {
    echo " Error de conexión a la base de datos";
  }
}
