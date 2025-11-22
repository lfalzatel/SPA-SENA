<?php
require_once("../conexion.php");
$pdo = conectar();

$token = $_POST['token'] ?? '';
$pass1 = $_POST['pass1'] ?? '';
$pass2 = $_POST['pass2'] ?? '';

if (!($token && ctype_xdigit($token) && strlen($token) === 64)) {
  header('Location: recuperar.php?e=token'); exit;
}
if ($pass1 === '' || $pass1 !== $pass2 || strlen($pass1) < 8) {
  header('Location: recuperar.php?e=datos'); exit;
}

$tokenHash = hash('sha256', $token);

$pdo->beginTransaction();
try {
  $q = $pdo->prepare("SELECT email, expires_at, used FROM password_resets WHERE token_hash = :t FOR UPDATE");
  $q->execute([':t'=>$tokenHash]);
  $reset = $q->fetch(PDO::FETCH_ASSOC);
  
  // Validar token
  if (!$reset || $reset['used'] || new DateTime() >= new DateTime($reset['expires_at'])) {
    $pdo->rollBack();
  header('Location: recuperar.php?e=token');
    exit;
  }

  // Actualizar contraseña
  $passHash = password_hash($pass1, PASSWORD_DEFAULT);
  $u = $pdo->prepare("UPDATE colaboradores SET contrasena = :p WHERE email = :e");
  if (!$u->execute([':p'=>$passHash, ':e'=>$reset['email']])) {
    throw new Exception("Error al actualizar contraseña");
  }

  // Marcar token como usado
  $m = $pdo->prepare("UPDATE password_resets SET used = 1 WHERE token_hash = :t");
  if (!$m->execute([':t'=>$tokenHash])) {
    throw new Exception("Error al marcar token");
  }

  $pdo->commit();
  header('Location: ../login.php?ok=pass');
  
} catch (Exception $e) {
  $pdo->rollBack();
  error_log($e->getMessage());
  header('Location: recuperar.php?e=db');
}