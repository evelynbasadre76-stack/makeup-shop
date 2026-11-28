<?php
/**
 * FRONT CONTROLLER: único punto de entrada de la aplicación.
 * Apache envía aquí todas las peticiones (ver public/.htaccess).
 */
define('ROOT', dirname(__DIR__));          // carpeta del proyecto
define('PUBLIC_PATH', __DIR__);            // carpeta pública (document root)
define('APP_PATH', ROOT . '/app');

// 1. Autoload: Composer si está instalado, y siempre el autoloader propio
if (is_file(ROOT . '/vendor/autoload.php')) {
    require ROOT . '/vendor/autoload.php';
}
require APP_PATH . '/Core/Autoloader.php';
Autoloader::register();

// 2. Variables de entorno y configuración
Env::load(ROOT . '/.env');
require ROOT . '/config/config.php';

// 3. Manejo de errores: se registran en storage/logs y nunca se muestran al visitante
error_reporting(E_ALL);
ini_set('display_errors', APP_DEBUG ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', ROOT . '/storage/logs/php-error.log');

set_exception_handler(function ($e) {
    Logger::error(get_class($e) . ': ' . $e->getMessage() . ' en ' . $e->getFile() . ':' . $e->getLine());
    if (!headers_sent()) {
        http_response_code(500);
    }
    require APP_PATH . '/Views/errors/500.php';
    exit;
});

register_shutdown_function(function () {
    $e = error_get_last();
    if ($e && in_array($e['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true)) {
        Logger::error('Error fatal: ' . $e['message'] . ' en ' . $e['file'] . ':' . $e['line']);
        if (!headers_sent()) {
            http_response_code(500);
            require APP_PATH . '/Views/errors/500.php';
        }
    }
});

// 4. Sesión segura: cookie HttpOnly, Secure (cuando hay HTTPS) y SameSite
$esHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'secure'   => $esHttps,
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

// 5. Cabeceras de seguridad básicas
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');

// 6. Enrutador: elige controlador y acción según la URL
new App();
