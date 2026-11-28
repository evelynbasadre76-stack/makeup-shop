<?php
class UsuarioController extends Controller {

    public function index() {
        $this->requireRole('admin');
        $this->view('usuarios/index', [
            'titulo'   => 'Usuarios del sistema',
            'menu'     => 'usuarios',
            'usuarios' => $this->model('Usuario')->all(),
        ]);
    }

    public function crear() {
        $this->requireRole('admin');
        $this->formulario(['id' => null, 'nombre' => '', 'email' => '', 'rol' => 'vendedor', 'estado' => 1], [], 'Nuevo usuario');
    }

    public function guardar() {
        $this->requireRole('admin');
        $this->requirePost('usuario');

        list($datos, $errores) = $this->leerFormulario(0, true);
        if ($errores) {
            $datos['id'] = null;
            $this->formulario($datos, $errores, 'Nuevo usuario');
            return;
        }
        $this->model('Usuario')->create($datos);
        $this->log('usuario_crear', $datos['email'] . ' (' . $datos['rol'] . ')');
        $this->flash('success', 'Usuario creado correctamente.');
        $this->redirect('usuario');
    }

    public function editar($id = 0) {
        $this->requireRole('admin');
        $u = $this->model('Usuario')->find((int) $id);
        if (!$u) {
            $this->flash('danger', 'El usuario no existe.');
            $this->redirect('usuario');
        }
        $this->formulario($u, [], 'Editar usuario');
    }

    public function actualizar($id = 0) {
        $this->requireRole('admin');
        $this->requirePost('usuario');

        $id = (int) $id;
        $modelo = $this->model('Usuario');
        if (!$modelo->find($id)) {
            $this->flash('danger', 'El usuario no existe.');
            $this->redirect('usuario');
        }

        list($datos, $errores) = $this->leerFormulario($id, false);
        // Un administrador no puede quitarse a sí mismo el acceso
        if ($id === (int) $this->usuarioId()) {
            $datos['rol'] = 'admin';
            $datos['estado'] = 1;
        }
        if ($errores) {
            $datos['id'] = $id;
            $this->formulario($datos, $errores, 'Editar usuario');
            return;
        }
        $modelo->update($id, $datos);
        $this->log('usuario_editar', $datos['email']);
        $this->flash('success', 'Usuario actualizado correctamente.');
        $this->redirect('usuario');
    }

    private function formulario($u, $errores, $titulo) {
        $this->view('usuarios/form', [
            'titulo'  => $titulo,
            'menu'    => 'usuarios',
            'u'       => $u,
            'errores' => $errores,
            'csrf'    => $this->csrfToken(),
        ]);
    }

    private function leerFormulario($id, $passwordObligatoria) {
        $d = [
            'nombre'   => trim($_POST['nombre'] ?? ''),
            'email'    => trim($_POST['email'] ?? ''),
            'rol'      => ($_POST['rol'] ?? '') === 'admin' ? 'admin' : 'vendedor',
            'estado'   => isset($_POST['estado']) ? 1 : 0,
            'password' => $_POST['password'] ?? '',
        ];

        $errores = [];
        if ($d['nombre'] === '') {
            $errores[] = 'El nombre es obligatorio.';
        }
        if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
            $errores[] = 'Escribe un correo válido.';
        } elseif ($this->model('Usuario')->emailExiste($d['email'], $id)) {
            $errores[] = 'Ya existe un usuario con ese correo.';
        }
        if ($passwordObligatoria && $d['password'] === '') {
            $errores[] = 'La contraseña es obligatoria.';
        }
        if ($d['password'] !== '' && strlen($d['password']) < 8) {
            $errores[] = 'La contraseña debe tener al menos 8 caracteres.';
        }
        return [$d, $errores];
    }
}
