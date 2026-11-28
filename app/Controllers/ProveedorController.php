<?php
class ProveedorController extends Controller {

    public function index() {
        $this->requireLogin();
        $modelo = $this->model('Proveedor');
        $q      = $this->terminoBusqueda();
        $pag    = Paginator::make($modelo->contar($q), 10);
        $this->view('proveedores/index', [
            'titulo'      => 'Proveedores',
            'menu'        => 'proveedores',
            'proveedores' => $modelo->buscar($q, $pag['porPagina'], $pag['offset']),
            'q'      => $q,
            'pag'      => $pag,
            'rutaListado' => 'proveedor',
            'paramsUrl'   => ['q' => $q],
            'csrf'        => $this->csrfToken(),
        ]);
    }

    public function crear() {
        $this->requireLogin();
        $this->formulario(['id' => null, 'nombre' => '', 'ruc' => '', 'telefono' => '', 'email' => '',
                           'direccion' => '', 'estado' => 1], [], 'Nuevo proveedor');
    }

    public function guardar() {
        $this->requireLogin();
        $this->requirePost('proveedor');

        list($datos, $errores) = $this->leerFormulario();
        if ($errores) {
            $datos['id'] = null;
            $this->formulario($datos, $errores, 'Nuevo proveedor');
            return;
        }
        $this->model('Proveedor')->create($datos);
        $this->log('proveedor_crear', $datos['nombre']);
        $this->flash('success', 'Proveedor registrado correctamente.');
        $this->redirect('proveedor');
    }

    public function editar($id = 0) {
        $this->requireLogin();
        $prov = $this->model('Proveedor')->find((int) $id);
        if (!$prov) {
            $this->flash('danger', 'El proveedor no existe.');
            $this->redirect('proveedor');
        }
        $this->formulario($prov, [], 'Editar proveedor');
    }

    public function actualizar($id = 0) {
        $this->requireLogin();
        $this->requirePost('proveedor');

        $id = (int) $id;
        $modelo = $this->model('Proveedor');
        if (!$modelo->find($id)) {
            $this->flash('danger', 'El proveedor no existe.');
            $this->redirect('proveedor');
        }
        list($datos, $errores) = $this->leerFormulario();
        if ($errores) {
            $datos['id'] = $id;
            $this->formulario($datos, $errores, 'Editar proveedor');
            return;
        }
        $modelo->update($id, $datos);
        $this->log('proveedor_editar', $datos['nombre']);
        $this->flash('success', 'Proveedor actualizado correctamente.');
        $this->redirect('proveedor');
    }

    public function eliminar($id = 0) {
        $this->requireRole('admin');
        $this->requirePost('proveedor');

        $id = (int) $id;
        $modelo = $this->model('Proveedor');
        if (!$modelo->find($id)) {
            $this->flash('danger', 'El proveedor no existe.');
        } elseif ($modelo->enUso($id)) {
            $this->flash('warning', 'No se puede eliminar: tiene productos asociados. Puedes desactivarlo.');
        } else {
            $modelo->delete($id);
            $this->log('proveedor_eliminar', 'ID ' . $id);
            $this->flash('success', 'Proveedor eliminado.');
        }
        $this->redirect('proveedor');
    }

    private function formulario($prov, $errores, $titulo) {
        $this->view('proveedores/form', [
            'titulo'  => $titulo,
            'menu'    => 'proveedores',
            'pr'      => $prov,
            'errores' => $errores,
            'csrf'    => $this->csrfToken(),
        ]);
    }

    private function leerFormulario() {
        $d = [
            'nombre'    => trim($_POST['nombre'] ?? ''),
            'ruc'       => trim($_POST['ruc'] ?? ''),
            'telefono'  => trim($_POST['telefono'] ?? ''),
            'email'     => trim($_POST['email'] ?? ''),
            'direccion' => trim($_POST['direccion'] ?? ''),
            'estado'    => isset($_POST['estado']) ? 1 : 0,
        ];
        $errores = [];
        if ($d['nombre'] === '') {
            $errores[] = 'El nombre es obligatorio.';
        }
        if ($d['ruc'] !== '' && !preg_match('/^\d{11}$/', $d['ruc'])) {
            $errores[] = 'El RUC debe tener 11 dígitos.';
        }
        if ($d['telefono'] !== '' && !preg_match('/^[0-9+\- ]{6,20}$/', $d['telefono'])) {
            $errores[] = 'El teléfono solo puede tener números, espacios, + y -.';
        }
        if ($d['email'] !== '' && !filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
            $errores[] = 'El correo no tiene un formato válido.';
        }
        return [$d, $errores];
    }
}
