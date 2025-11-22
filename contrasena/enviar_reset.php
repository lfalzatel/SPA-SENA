<?php
require_once("../conexion.php");
require_once("../configuracion.php");

$email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
if (!$email) {
  header('Location: recuperar.php?ok=1'); exit;
}

$pdo = conectar();
if (!$pdo) { header('Location: recuperar.php?ok=1'); exit; }

// Busca usuario activo
$stmt = $pdo->prepare("SELECT id_colaborador, nombre_completo, estado FROM colaboradores WHERE email = :e LIMIT 1");
$stmt->execute([':e' => $email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Respuesta genérica siempre (para no filtrar existencia)
if (!$user || $user['estado'] !== 'activo') {
  header('Location: recuperar.php?ok=1'); exit;
}

// Generar token y hash
$token = bin2hex(random_bytes(32)); // 64 caracteres hex
$tokenHash = hash('sha256', $token);

$expira = new DateTime();
$expira->add(new DateInterval('PT1H')); // +1 hora

// Guardar token en BD
$stmt = $pdo->prepare("INSERT INTO password_resets (email, token_hash, expires_at) VALUES (:e, :t, :x)");
if (!$stmt->execute([':e' => $email, ':t' => $tokenHash, ':x' => $expira->format('Y-m-d H:i:s')])) {
  header('Location: recuperar.php?e=db'); exit;
}

$link = rtrim(APP_URL, '/').'/contrasena/restablecer.php?token='.$token;

// Enviar email
require_once("../PHPMailer-master/PHPMailer-master/src/PHPMailer.php");
require_once("../PHPMailer-master/PHPMailer-master/src/SMTP.php");
require_once("../PHPMailer-master/PHPMailer-master/src/Exception.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

try {
  $mail = new PHPMailer();
  $mail->isSMTP();
  $mail->CharSet = 'UTF-8';
  $mail->Host = SMTP_HOST;
  $mail->SMTPAuth = true;
  $mail->Username = SMTP_USER;
  $mail->Password = SMTP_PASS;
  $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
  $mail->Port = SMTP_PORT;

  $mail->setFrom(SMTP_USER, 'SpaNails');
  $mail->addAddress($email, $user['nombre_completo']);
  
  $mail->isHTML(true);
  $mail->Subject = 'Restablecer contraseña';
  
  $mail->Body = <<<HTML
    <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;">
      <h2 style="color: #333;">Hola {$user['nombre_completo']}</h2>
      <p>Recibimos una solicitud para restablecer tu contraseña.</p>
      <p>Si no la solicitaste, puedes ignorar este correo.</p>
      <p>Para crear una nueva contraseña, haz clic en el siguiente botón:</p>
      <p style="text-align: center; margin: 15px;">
        <a href="{$link}" 
           >
          Restablecer contraseña
        </a>
      </p>
      <p style="color: #666; font-size: 0.9em;">
        Este enlace expirará en 1 hora por seguridad.
      </p>
      <!-- <hr style="border: none; border-top: 1px solid #eee; margin: 25px 0;">
      <p style="color: #666; font-size: 0.8em;">
        Si el botón no funciona, copia y pega este enlace en tu navegador:<br>
        {$link}
      </p> -->
    </div>
HTML;

  $mail->send();
  header('Location: recuperar.php?ok=1');
  
} catch (Exception $e) {
  error_log("Error al enviar email de reset: {$e->getMessage()}");
  header('Location: recuperar.php?e=mail');
}