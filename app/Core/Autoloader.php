<?php
/**
 * Autoloader propio (alternativa documentada a Composer/PSR-4).
 *
 * Carga automáticamente cada clase cuando se usa por primera vez, buscando
 * un archivo con el MISMO NOMBRE que la clase en estas carpetas:
 *
 *   app/Core/         -> App, Controller, Model, Database, Logger, ...
 *   app/Models/       -> Producto, Cliente, Venta, ...
 *   app/Controllers/  -> ProductoController, VentaController, ...
 *
 * Por eso en el resto del código no hay ningún require manual de clases.
 */
class Autoloader {
    public static function register() {
        spl_autoload_register(function ($clase) {
            // Solo letras, números y guion bajo: evita rutas maliciosas
            if (!preg_match('/^[A-Za-z0-9_]+$/', $clase)) {
                return;
            }
            foreach (['Core', 'Models', 'Controllers'] as $carpeta) {
                $archivo = APP_PATH . '/' . $carpeta . '/' . $clase . '.php';
                if (is_file($archivo)) {
                    require $archivo;
                    return;
                }
            }
        });
    }
}
