<?php

include_once('configuracion.php');

function conectar()
{
  try {
    $conexion = new PDO(
      "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";port=" . DB_PORT,
      DB_USER,
      DB_PASS
    );

    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $conexion;
  } catch (\Throwable $th) {
    echo "Error: " . $th->getMessage();
    return null;
  }
}
