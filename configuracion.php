<?php

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'SpaCitas2');
define('DB_PORT', 3307);

// ==== SMTP & App URL (añadir al final) ====
if (!defined('SMTP_HOST')) define('SMTP_HOST', 'smtp.gmail.com');
if (!defined('SMTP_USER')) define('SMTP_USER', 'crisestrada5.delfin@gmail.com');
if (!defined('SMTP_PASS')) define('SMTP_PASS', 'ycfnunarcghcdbpq');
if (!defined('SMTP_PORT')) define('SMTP_PORT', 465); // 465 si usas SSL
if (!defined('APP_URL'))   define('APP_URL', 'http://localhost:8080/VersionpPoyecto_20_10/SpaNails_ProyectoFormativo_17_09_2025'); // sin / al final para evitar dobles barras