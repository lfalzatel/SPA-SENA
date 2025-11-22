<?php
require_once("../conexion.php");
$pdo = conectar();

$token = $_GET['token'] ?? '';
$valido = false;

if ($token && ctype_xdigit($token) && strlen($token) === 64) {
  $tokenHash = hash('sha256', $token);
  $stmt = $pdo->prepare("SELECT email, expires_at, used FROM password_resets WHERE token_hash = :t LIMIT 1");
  $stmt->execute([':t' => $tokenHash]);
  $row = $stmt->fetch(PDO::FETCH_ASSOC);
  if ($row && !$row['used'] && new DateTime() < new DateTime($row['expires_at'])) {
    $valido = true;
  }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Restablecer contraseña</title>
  <link rel="stylesheet" href="../styles/cambio_contraseña.css">
</head>

<body>
  <div class="card-cambio">
    <?php if ($valido): ?>
      <h2>Elige tu nueva contraseña</h2>
      <form method="post" action="actualizar_password.php">
        <input type="hidden" name="token" value="<?= htmlspecialchars($token, ENT_QUOTES) ?>">
        <div class="input-wrapper">
          <label for="pass1">Nueva contraseña (mínimo 8)</label>
          <input type="password" name="pass1" id="pass1" required minlength="8">
        </div>
        <div class="input-wrapper">
          <label for="pass2">Repite la contraseña</label>
          <input type="password" name="pass2" id="pass2" required minlength="8">
        </div>
        <button type="submit">Cambiar contraseña</button>
      </form>
    <?php else: ?>
      <h2>Enlace inválido o expirado</h2>
      <div class="status-msg error">
        Solicita uno nuevo desde <a href="recuperar.php">Recuperar contraseña</a>.
      </div>
    <?php endif; ?>
  </div>
  <script src="../js/cambio_contrasena.js"></script>
</body>

</html>