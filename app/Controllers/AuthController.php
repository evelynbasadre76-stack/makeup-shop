<?php
class AuthController extends Controller {

    public function login() {
        if (!empty($_SESSION['user'])) {
            $this->redirect('dashboard');
        }
        $this->csrfToken();
        $this->view('auth/login', ['error' => $_SESSION['error'] ?? null]);
        unset($_SESSION['error']);
    }

    public function entrar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('auth/login');
        }
        if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
            $_SESSION['error'] = 'Sesión expirada, intenta de nuevo.';
            $this->redirect('auth/login');
        }

        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $usuario  = $this->model('Usuario')->findByEmail($email);

        if ($usuario && password_verify($password, $usuario['password'])) {
            $carrito = $_SESSION['carrito'] ?? [];      // no perder el carrito al iniciar sesión
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id'     => $usuario['id'],
                'nombre' => $usuario['nombre'],
                'rol'    => $usuario['rol'],
            ];
            $_SESSION['carrito'] = $carrito;
            $this->log('login', 'Inicio de sesión: ' . $usuario['email']);
            $this->redirect('dashboard');
        }

        $this->log('login_fallido', 'Intento con el correo: ' . substr($email, 0, 100));
        $_SESSION['error'] = 'Correo o contraseña incorrectos.';
        $this->redirect('auth/login');
    }

    public function logout() {
        $this->log('logout', 'Cierre de sesión');
        $_SESSION = [];
        session_destroy();
        header('Location: ' . BASE_URL . 'auth/login');
        exit;
    }
}
