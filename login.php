<?php
// login.php
// Formulario básico de login para colaboradores
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Madangel SPA</title>
  <link rel="stylesheet" href="styles/login-ppal.css">
</head>

<body>
  <div class="login-container">
    <div class="login-image">
      <img src="./img/Logo.png" alt="Madangel SPA Logo">
    </div>
    <form action="procesar_login.php" method="POST">
      <h2>Iniciar Sesión</h2>
      <img src="./img/loginPersona.png" alt="Persona Login" class="login-persona">
      <?php if (isset($_GET['error'])): ?>
        <div class="status-msg error" id="login-error" style="color: red;"> Credenciales incorrectas o usuario inactivo.</div>
        <script>
          setTimeout(function(){
            const el = document.getElementById('login-error');
            if (el) el.style.display = 'none';
          }, 3000);
        </script>
      <?php endif; ?>
      <div class="input-wrapper">
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>
      </div>
      <div class="input-wrapper">
        <label for="contrasena">Contraseña:</label>
        <input type="password" id="contrasena" name="contrasena" required>
      </div>
      <button type="submit">Ingresar</button>
      <p><a href="contrasena/recuperar.php">¿Olvidaste tu contraseña?</a></p>
    </form>

  </div>
</body>

</html>