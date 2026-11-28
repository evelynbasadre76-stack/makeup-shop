<?php
/**
 * Registro de errores y eventos de la aplicación en storage/logs/app-AAAA-MM-DD.log
 * (un archivo por día). Los logs del servidor web quedan en /var/log/apache2/.
 */
class Logger {
    public static function error($mensaje) { self::escribir('ERROR', $mensaje); }
    public static function warning($mensaje) { self::escribir('WARNING', $mensaje); }
    public static function info($mensaje) { self::escribir('INFO', $mensaje); }

    private static function escribir($nivel, $mensaje) {
        $carpeta = ROOT . '/storage/logs';
        if (!is_dir($carpeta)) {
            @mkdir($carpeta, 0775, true);
        }
        $linea = sprintf("[%s] %s ip=%s uri=%s %s\n",
            date('Y-m-d H:i:s'),
            $nivel,
            $_SERVER['REMOTE_ADDR'] ?? '-',
            $_SERVER['REQUEST_URI'] ?? '-',
            str_replace(["\r", "\n"], ' ', (string) $mensaje)
        );
        @file_put_contents($carpeta . '/app-' . date('Y-m-d') . '.log', $linea, FILE_APPEND | LOCK_EX);
    }
}
