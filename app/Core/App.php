<?php
/**
 * Router (enrutador).
 * URL limpia  ->  Controlador::acción(parámetros)
 *
 *   /producto/editar/5   ->  ProductoController::editar(5)
 *   /productos           ->  ProductoController::index()
 *
 * Los controladores permitidos están definidos en routes/web.php.
 * Lo que no está en esa lista responde 404.
 */
class App {
    public function __construct() {
        $rutas = require ROOT . '/routes/web.php';

        $ruta = isset($_GET['url']) && is_string($_GET['url']) ? $_GET['url'] : '';
        $url  = explode('/', trim($ruta, '/'));

        $segmento = strtolower($url[0] ?? '');
        if ($segmento === '') {
            $segmento = 'home';                // página pública por defecto
        }
        if (!isset($rutas[$segmento])) {
            $this->noEncontrado();
        }

        $clase       = $rutas[$segmento];
        $controlador = new $clase();           // la clase se carga con el Autoloader
        $metodo      = preg_replace('/[^a-zA-Z0-9_]/', '', $url[1] ?? 'index');

        if ($metodo === '' || $metodo[0] === '_' || !is_callable([$controlador, $metodo])) {
            $this->noEncontrado();
        }
        call_user_func_array([$controlador, $metodo], array_slice($url, 2));
    }

    private function noEncontrado() {
        http_response_code(404);
        require APP_PATH . '/Views/errors/404.php';
        exit;
    }
}
