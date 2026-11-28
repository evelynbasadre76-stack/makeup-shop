<?php
class MetodopagoController extends Controller {

    public function index() {
        $this->requireRole('admin');
        $this->view('metodos/index', [
            'titulo'  => 'Métodos de pago',
            'menu'    => 'metodos',
            'metodos' => $this->model('MetodoPago')->all(),
        ]);
    }

    public function crear() {
        $this->requireRole('admin');
        $this->formulario(['id' => null, 'nombre' => '', 'descripcion' => '', 'estado' => 1], [], 'Nuevo método de pago');
    }

    public function guardar() {
        $this->requireRole('admin');
        $this->requirePost('metodopago');

        list($datos, $errores) = $this->leerFormulario();
        if ($errores) {
            $datos['id'] = null;
            $this->formulario($datos, $errores, 'Nuevo método de pago');
            return;
        }
        $this->model('MetodoPago')->create($datos);
        $this->log('metodo_pago_crear', $datos['nombre']);
        $this->flash('success', 'Método de pago creado correctamente.');
        $this->redirect('metodopago');
    }

    public function editar($id = 0) {
        $this->requireRole('admin');
        $m = $this->model('MetodoPago')->find((int) $id);
        if (!$m) {
            $this->flash('danger', 'El método de pago no existe.');
            $this->redirect('metodopago');
        }
        $this->formulario($m, [], 'Editar método de pago');
    }

    public function actualizar($id = 0) {
        $this->requireRole('admin');
        $this->requirePost('metodopago');

        $id = (int) $id;
        $modelo = $this->model('MetodoPago');
        if (!$modelo->find($id)) {
            $this->flash('danger', 'El método de pago no existe.');
            $this->redirect('metodopago');
        }
        list($datos, $errores) = $this->leerFormulario();
        if ($errores) {
            $datos['id'] = $id;
            $this->formulario($datos, $errores, 'Editar método de pago');
            return;
        }
        $modelo->update($id, $datos);
        $this->log('metodo_pago_editar', $datos['nombre']);
        $this->flash('success', 'Método de pago actualizado correctamente.');
        $this->redirect('metodopago');
    }

    private function formulario($m, $errores, $titulo) {
        $this->view('metodos/form', [
            'titulo'  => $titulo,
            'menu'    => 'metodos',
            'm'       => $m,
            'errores' => $errores,
            'csrf'    => $this->csrfToken(),
        ]);
    }

    private function leerFormulario() {
        $d = [
            'nombre'      => trim($_POST['nombre'] ?? ''),
            'descripcion' => trim($_POST['descripcion'] ?? ''),
            'estado'      => isset($_POST['estado']) ? 1 : 0,
        ];
        $errores = [];
        if ($d['nombre'] === '') {
            $errores[] = 'El nombre es obligatorio.';
        }
        return [$d, $errores];
    }
}
