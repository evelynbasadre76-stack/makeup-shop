<?php
/**
 * Lee el archivo .env (credenciales y configuración fuera del código).
 * El .env real NO se sube al repositorio: solo .env.example.
 */
class Env {
    private static $datos = [];

    public static function load($archivo) {
        if (!is_file($archivo) || !is_readable($archivo)) {
            return;
        }
        foreach (file($archivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $linea) {
            $linea = trim($linea);
            if ($linea === '' || $linea[0] === '#' || strpos($linea, '=') === false) {
                continue;
            }
            list($clave, $valor) = explode('=', $linea, 2);
            $valor = trim($valor);
            // Quita comillas simples o dobles alrededor del valor
            if (strlen($valor) >= 2 && ($valor[0] === '"' || $valor[0] === "'") && substr($valor, -1) === $valor[0]) {
                $valor = substr($valor, 1, -1);
            }
            self::$datos[trim($clave)] = $valor;
        }
    }

    public static function get($clave, $defecto = null) {
        return array_key_exists($clave, self::$datos) ? self::$datos[$clave] : $defecto;
    }
}
