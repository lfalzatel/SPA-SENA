<?php
// recuperar.php - VERSIÓN CON DEBUG VISUAL
session_start();
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Recuperar contraseña</title>
  <link rel="stylesheet" href="../styles/recuperar.css">
  <style>
    /* Estilos para el modo desarrollo */
    .dev-container {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      padding: 25px;
      border-radius: 16px;
      margin-top: 20px;
      box-shadow: 0 8px 24px rgba(102, 126, 234, 0.4);
      animation: slideIn 0.5s ease-out;
    }

    @keyframes slideIn {
      from {
        opacity: 0;
        transform: translateY(20px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .dev-container h3 {
      margin: 0 0 15px 0;
      font-size: 1.3rem;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .dev-container p {
      margin: 12px 0;
      font-size: 0.95rem;
      line-height: 1.6;
      opacity: 0.95;
    }

    .url-box {
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(10px);
      padding: 15px;
      border-radius: 10px;
      margin: 15px 0;
      border-left: 4px solid rgba(255, 255, 255, 0.5);
      word-break: break-all;
      font-family: 'Courier New', monospace;
      font-size: 0.85rem;
      line-height: 1.8;
    }

    .btn-link {
      display: inline-block;
      background: rgba(255, 255, 255, 0.9);
      color: #667eea;
      padding: 12px 24px;
      border-radius: 10px;
      text-decoration: none;
      font-weight: 700;
      margin-top: 12px;
      transition: all 0.3s ease;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }

    .btn-link:hover {
      background: white;
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(0, 0, 0, 0.3);
    }

    .info-item {
      display: flex;
      align-items: center;
      gap: 10px;
      margin: 10px 0;
      padding: 10px;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 8px;
    }

    .copy-btn {
      background: rgba(255, 255, 255, 0.2);
      border: 1px solid rgba(255, 255, 255, 0.3);
      color: white;
      padding: 8px 16px;
      border-radius: 6px;
      cursor: pointer;
      font-size: 0.85rem;
      font-weight: 600;
      transition: all 0.3s ease;
      margin-top: 10px;
    }

    .copy-btn:hover {
      background: rgba(255, 255, 255, 0.3);
    }

    .copy-btn:active {
      transform: scale(0.95);
    }

    .copied {
      background: rgba(76, 175, 80, 0.8) !important;
    }
  </style>
</head>

<body>
  <div class="card-recuperar">
    <h1>Recuperar contraseña</h1>

    <?php if (isset($_GET['ok'])): ?>
      <div class="status-msg success" id="status-ok">
        ✓ Si el correo existe, se ha generado el enlace de recuperación.
      </div>

      <?php if (isset($_SESSION['reset_url'])): ?>
        <div class="dev-container">
          <h3>
            <span style="font-size: 1.5rem;">🔧</span>
            Modo Desarrollo
          </h3>

          <p>
            <strong>En localhost el email no se envía automáticamente.</strong><br>
            Usa el enlace de abajo para restablecer tu contraseña:
          </p>

          <div class="info-item">
            <span style="font-size: 1.2rem;">📧</span>
            <strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['reset_email']); ?>
          </div>

          <?php if (isset($_SESSION['reset_token'])): ?>
            <div class="info-item">
              <span style="font-size: 1.2rem;">🔑</span>
              <strong>Token:</strong>
              <span style="font-size: 0.75rem; opacity: 0.8;">
                <?php echo substr($_SESSION['reset_token'], 0, 20); ?>...
              </span>
            </div>
          <?php endif; ?>

          <div class="url-box" id="resetUrl">
            <?php echo htmlspecialchars($_SESSION['reset_url']); ?>
          </div>

          <button class="copy-btn" onclick="copiarURL()">
            📋 Copiar URL
          </button>

          <a href="<?php echo htmlspecialchars($_SESSION['reset_url']); ?>" class="btn-link">
            ➜ Ir a restablecer contraseña
          </a>

          <p style="font-size: 0.85rem; margin-top: 20px; opacity: 0.8;">
            ⏱️ El enlace expirará en <strong>1 hora</strong>
          </p>
        </div>

        <script>
          function copiarURL() {
            const url = document.getElementById('resetUrl').textContent.trim();
            const btn = event.target;

            navigator.clipboard.writeText(url).then(() => {
              btn.textContent = '✓ Copiado!';
              btn.classList.add('copied');

              setTimeout(() => {
                btn.textContent = '📋 Copiar URL';
                btn.classList.remove('copied');
              }, 2000);
            }).catch(err => {
              // Fallback para navegadores antiguos
              const textarea = document.createElement('textarea');
              textarea.value = url;
              document.body.appendChild(textarea);
              textarea.select();
              document.execCommand('copy');
              document.body.removeChild(textarea);

              btn.textContent = '✓ Copiado!';
              btn.classList.add('copied');

              setTimeout(() => {
                btn.textContent = '📋 Copiar URL';
                btn.classList.remove('copied');
              }, 2000);
            });
          }
        </script>

        <?php
        // Limpiar sesión después de mostrar
        unset($_SESSION['reset_url']);
        unset($_SESSION['reset_email']);
        unset($_SESSION['reset_token']);
        ?>
      <?php endif; ?>

    <?php elseif (isset($_GET['e'])): ?>
      <div class="status-msg error">
        ✗ Ocurrió un error. Por favor, intenta de nuevo.
      </div>
    <?php endif; ?>

    <form method="post" action="enviar_reset.php">
      <label for="email">Email</label>
      <input
        type="email"
        name="email"
        id="email"
        required
        placeholder="tu@email.com"
        autocomplete="email">
      <button type="submit">Enviar enlace</button>
    </form>

    <div class="form-footer">
      <a href="../login.php">← Volver al login</a>
    </div>
  </div>

  <script src="../js/recuperar.js"></script>
</body>

</html>