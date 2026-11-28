<?php
class ClienteController extends Controller {

    public function index() {
        $this->requireLogin();
        $modelo = $this->model('Cliente');
        $q      = $this->terminoBusqueda();
        $pag    = Paginator::make($modelo->contar($q), 10);
        $this->view('clientes/index', [
            'titulo'   => 'Clientes',
            'menu'     => 'clientes',
            'clientes' => $modelo->buscar($q, $pag['porPagina'], $pag['offset']),
            'q'           => $q,
            'pag'           => $pag,
            'rutaListado' => 'cliente',
            'paramsUrl'   => ['q' => $q],
            'csrf'     => $this->csrfToken(),
        ]);
    }

    public function crear() {
        $this->requireLogin();
        $this->formulario(['id' => null, 'nombre' => '', 'documento' => '', 'telefono' => '', 'email' => '', 'direccion' => ''],
                          [], 'Nuevo cliente');
    }

    public function guardar() {
        $this->requireLogin();
        $this->requirePost();

        list($datos, $errores) = $this->leerFormulario();
        if ($errores) {
            $datos['id'] = null;
            $this->formulario($datos, $errores, 'Nuevo cliente');
            return;
        }
        $this->model('Cliente')->create($datos);
        $this->log('cliente_crear', $datos['nombre']);
        $this->flash('success', 'Cliente registrado correctamente.');
        $this->redirect('cliente');
    }

    public function editar($id = 0) {
        $this->requireLogin();
        $cliente = $this->model('Cliente')->find((int) $id);
        if (!$cliente) {
            $this->flash('danger', 'El cliente no existe.');
            $this->redirect('cliente');
        }
        $this->formulario($cliente, [], 'Editar cliente');
    }

    public function actualizar($id = 0) {
        $this->requireLogin();
        $this->requirePost();

        $id = (int) $id;
        $modelo = $this->model('Cliente');
        if (!$modelo->find($id)) {
            $this->flash('danger', 'El cliente no existe.');
            $this->redirect('cliente');
        }

        list($datos, $errores) = $this->leerFormulario();
        if ($errores) {
            $datos['id'] = $id;
            $this->formulario($datos, $errores, 'Editar cliente');
            return;
        }
        $modelo->update($id, $datos);
        $this->flash('success', 'Cliente actualizado correctamente.');
        $this->redirect('cliente');
    }

    public function eliminar($id = 0) {
        $this->requireRole('admin');
        $this->requirePost();

        $id = (int) $id;
        $modelo = $this->model('Cliente');
        if (!$modelo->find($id)) {
            $this->flash('danger', 'El cliente no existe.');
        } elseif ($modelo->enUso($id)) {
            $this->flash('warning', 'No se puede eliminar: el cliente tiene ventas registradas.');
        } else {
            $modelo->delete($id);
            $this->flash('success', 'Cliente eliminado.');
        }
        $this->redirect('cliente');
    }

    private function formulario($cliente, $errores, $titulo) {
        $this->view('clientes/form', [
            'titulo'  => $titulo,
            'menu'    => 'clientes',
            'c'       => $cliente,
            'errores' => $errores,
            'csrf'    => $this->csrfToken(),
        ]);
    }

    private function leerFormulario() {
        $d = [
            'nombre'    => trim($_POST['nombre'] ?? ''),
            'documento' => trim($_POST['documento'] ?? ''),
            'telefono'  => trim($_POST['telefono'] ?? ''),
            'email'     => trim($_POST['email'] ?? ''),
            'direccion' => trim($_POST['direccion'] ?? ''),
        ];

        $errores = [];
        if ($d['nombre'] === '') {
            $errores[] = 'El nombre es obligatorio.';
        }
        if ($d['documento'] !== '' && !preg_match('/^(\d{8}|\d{11})$/', $d['documento'])) {
            $errores[] = 'El documento debe tener 8 dígitos (DNI) u 11 dígitos (RUC).';
        }
        if ($d['telefono'] !== '' && !preg_match('/^[0-9+\- ]{6,15}$/', $d['telefono'])) {
            $errores[] = 'El teléfono solo puede tener números, espacios, + y - (6 a 15 caracteres).';
        }
        if ($d['email'] !== '' && !filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
            $errores[] = 'El correo no tiene un formato válido.';
        }
        return [$d, $errores];
    }
}
