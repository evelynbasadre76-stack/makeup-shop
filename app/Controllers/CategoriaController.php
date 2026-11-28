<?php
class CategoriaController extends Controller {

    public function index() {
        $this->requireLogin();
        $modelo = $this->model('Categoria');
        $q      = $this->terminoBusqueda();
        $pag    = Paginator::make($modelo->contar($q), 10);
        $this->view('categorias/index', [
            'titulo'     => 'Categorías',
            'menu'       => 'categorias',
            'categorias' => $modelo->buscar($q, $pag['porPagina'], $pag['offset']),
            'q'        => $q,
            'pag'        => $pag,
            'rutaListado' => 'categoria',
            'paramsUrl'   => ['q' => $q],
            'csrf'       => $this->csrfToken(),
        ]);
    }

    public function crear() {
        $this->requireLogin();
        $this->formulario(['id' => null, 'nombre' => '', 'estado' => 1], [], 'Nueva categoría');
    }

    public function guardar() {
        $this->requireLogin();
        $this->requirePost();

        list($datos, $errores) = $this->leerFormulario();
        if ($errores) {
            $datos['id'] = null;
            $this->formulario($datos, $errores, 'Nueva categoría');
            return;
        }
        $this->model('Categoria')->create($datos);
        $this->flash('success', 'Categoría creada correctamente.');
        $this->redirect('categoria');
    }

    public function editar($id = 0) {
        $this->requireLogin();
        $cat = $this->model('Categoria')->find((int) $id);
        if (!$cat) {
            $this->flash('danger', 'La categoría no existe.');
            $this->redirect('categoria');
        }
        $this->formulario($cat, [], 'Editar categoría');
    }

    public function actualizar($id = 0) {
        $this->requireLogin();
        $this->requirePost();

        $id = (int) $id;
        $modelo = $this->model('Categoria');
        if (!$modelo->find($id)) {
            $this->flash('danger', 'La categoría no existe.');
            $this->redirect('categoria');
        }

        list($datos, $errores) = $this->leerFormulario();
        if ($errores) {
            $datos['id'] = $id;
            $this->formulario($datos, $errores, 'Editar categoría');
            return;
        }
        $modelo->update($id, $datos);
        $this->flash('success', 'Categoría actualizada correctamente.');
        $this->redirect('categoria');
    }

    public function eliminar($id = 0) {
        $this->requireRole('admin');
        $this->requirePost();

        $id = (int) $id;
        $modelo = $this->model('Categoria');
        if (!$modelo->find($id)) {
            $this->flash('danger', 'La categoría no existe.');
        } elseif ($modelo->enUso($id)) {
            $this->flash('warning', 'No se puede eliminar: tiene productos asociados.');
        } else {
            $modelo->delete($id);
            $this->flash('success', 'Categoría eliminada.');
        }
        $this->redirect('categoria');
    }

    private function formulario($cat, $errores, $titulo) {
        $this->view('categorias/form', [
            'titulo'  => $titulo,
            'menu'    => 'categorias',
            'c'       => $cat,
            'errores' => $errores,
            'csrf'    => $this->csrfToken(),
        ]);
    }

    private function leerFormulario() {
        $d = [
            'nombre' => trim($_POST['nombre'] ?? ''),
            'estado' => isset($_POST['estado']) ? 1 : 0,
        ];
        $errores = [];
        if ($d['nombre'] === '') {
            $errores[] = 'El nombre es obligatorio.';
        }
        return [$d, $errores];
    }
}
