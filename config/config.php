<?php
// Configuración central. Las credenciales NO están aquí: se leen del archivo .env
// (copia .env.example a .env y completa los valores). Ver README.md.

// URL base de la aplicación. Si APP_URL está en el .env se usa tal cual;
// si no, se calcula sola (sirve para localhost, XAMPP y Laragon).
$esHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
$appUrl  = Env::get('APP_URL', '');
if ($appUrl !== '') {
    define('BASE_URL', rtrim($appUrl, '/') . '/');
} else {
    $carpeta = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
    define('BASE_URL', ($esHttps ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . $carpeta . '/');
}

// Base de datos (por defecto, valores típicos de Laragon/XAMPP en local)
define('DB_HOST', Env::get('DB_HOST', 'localhost'));
define('DB_NAME', Env::get('DB_NAME', 'makeup_shop_cloud'));
define('DB_USER', Env::get('DB_USER', 'root'));
define('DB_PASS', Env::get('DB_PASS', ''));

define('APP_NAME', Env::get('APP_NAME', 'Makeup Shop'));
define('APP_DEBUG', Env::get('APP_DEBUG', 'false') === 'true');

// Si copias AdminLTE en public/assets/adminlte/ se usa la versión local; si no, se usa el CDN
define('ADMINLTE_LOCAL', file_exists(PUBLIC_PATH . '/assets/adminlte/dist/css/adminlte.min.css'));

// ---- Pago con Yape (datos del negocio, definidos en el .env) ----
define('YAPE_NUMERO',  Env::get('YAPE_NUMERO', ''));
define('YAPE_TITULAR', Env::get('YAPE_TITULAR', ''));
// QR de Yape: guárdalo como public/assets/img/yape-qr.png (Yape > Mi QR)
define('YAPE_QR', file_exists(PUBLIC_PATH . '/assets/img/yape-qr.png') ? 'assets/img/yape-qr.png' : null);
