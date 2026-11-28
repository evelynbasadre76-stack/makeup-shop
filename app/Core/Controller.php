<?php
class Controller {
    // Crea un modelo por su nombre (la clase la carga el Autoloader)
    protected function model($nombre) {
        return new $nombre();
    }

    protected function view($vista, $datos = []) {
        extract($datos);
        require APP_PATH . "/Views/$vista.php";
    }

    protected function redirect($ruta) {
        header('Location: ' . BASE_URL . ltrim($ruta, '/'));
        exit;
    }

    // Protege las páginas del panel: si no hay sesión, manda al login
    protected function requireLogin() {
        if (empty($_SESSION['user'])) {
            $this->redirect('auth/login');
        }
    }

    protected function requireRole($rol) {
        $this->requireLogin();
        if ($_SESSION['user']['rol'] !== $rol) {
            $this->prohibido();
        }
    }

    // Página 403: el usuario no tiene permiso para esta acción
    protected function prohibido() {
        Logger::warning('Acceso denegado (403) usuario=' . ($this->usuarioId() ?? 'anonimo'));
        http_response_code(403);
        require APP_PATH . '/Views/errors/403.php';
        exit;
    }

    protected function esAdmin() {
        return ($_SESSION['user']['rol'] ?? '') === 'admin';
    }

    protected function usuarioId() {
        return $_SESSION['user']['id'] ?? null;
    }

    // Token anti-CSRF que se pone en cada formulario
    protected function csrfToken() {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(16));
        }
        return $_SESSION['csrf'];
    }

    // Exige POST con token válido. Si falla, vuelve a $destino
    protected function requirePost($destino = 'dashboard') {
        $ok = $_SERVER['REQUEST_METHOD'] === 'POST'
              && hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '');
        if (!$ok) {
            Logger::warning('Solicitud rechazada (metodo o token CSRF invalido) usuario=' . ($this->usuarioId() ?? 'anonimo'));
            $this->flash('danger', 'Solicitud no válida. Intenta de nuevo.');
            $this->redirect($destino);
        }
    }

    // Mensaje que se muestra una sola vez en la siguiente página
    protected function flash($tipo, $mensaje) {
        $_SESSION['flash'] = ['tipo' => $tipo, 'msg' => $mensaje];
    }

    // Guarda la acción en la tabla bitácora (nunca debe romper el sistema)
    protected function log($accion, $detalle = '') {
        try {
            (new Bitacora())->registrar($this->usuarioId(), $accion, $detalle);
        } catch (Exception $e) {
            // se ignora a propósito
        }
    }

    // Texto de búsqueda del listado (?q=...), recortado y siempre como texto
    protected function terminoBusqueda() {
        $q = $_GET['q'] ?? '';
        return is_string($q) ? trim(mb_substr($q, 0, 60)) : '';
    }

    // Lee una fecha Y-m-d de la URL; si no es válida usa el valor por defecto
    protected function fechaGet($nombre, $defecto) {
        $f = $_GET[$nombre] ?? '';
        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $f, $m) && checkdate((int) $m[2], (int) $m[3], (int) $m[1])) {
            return $f;
        }
        return $defecto;
    }
}
