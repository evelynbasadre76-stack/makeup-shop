<?php
class BitacoraController extends Controller {
    public function index() {
        $this->requireRole('admin');
        $this->view('bitacora/index', [
            'titulo'    => 'Bitácora del sistema',
            'menu'      => 'bitacora',
            'registros' => $this->model('Bitacora')->recientes(200),
        ]);
    }
}
