<?php
// Tienda pública: catálogo de productos
class HomeController extends Controller {
    public function index() {
        $this->view('home/index', [
            'titulo'    => 'Catálogo',
            'productos' => $this->model('Producto')->catalogo(),
            'csrf'      => $this->csrfToken(),
        ]);
    }
}
