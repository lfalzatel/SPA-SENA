<?php
// logout.php
// Cierra la sesión y redirige al login

session_start();
session_unset(); // limpia variables
session_destroy(); // destruye la sesión

header("Location: login.php");
exit;
