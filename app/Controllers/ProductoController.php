<?php
class ProductoController extends Controller {

    private function carpetaImagenes() {
        return PUBLIC_PATH . '/assets/img/productos/';
    }

    public function index() {
        $this->requireLogin();
        $modelo = $this->model('Producto');
        $q      = $this->terminoBusqueda();
        $pag    = Paginator::make($modelo->contar($q), 10);
        $this->view('productos/index', [
            'titulo'    => 'Productos',
            'menu'      => 'productos',
            'productos' => $modelo->buscar($q, $pag['porPagina'], $pag['offset']),
            'q'         => $q,
            'pag'         => $pag,
            'rutaListado' => 'producto',
            'paramsUrl'   => ['q' => $q],
            'csrf'      => $this->csrfToken(),
        ]);
    }

    public function crear() {
        $this->requireLogin();
        $vacio = ['id' => null, 'nombre' => '', 'marca' => '', 'categoria_id' => '', 'proveedor_id' => '',
                  'descripcion' => '', 'precio' => '', 'stock' => 0, 'estado' => 1, 'imagen' => null];
        $this->formulario($vacio, [], 'Nuevo producto');
    }

    public function guardar() {
        $this->requireLogin();
        $this->requirePost('producto');

        list($datos, $errores) = $this->leerFormulario();
        $imagen = null;
        if (!$errores) {
            list($imagen, $errImagen) = $this->subirImagen();
            if ($errImagen) { $errores[] = $errImagen; }
        }
        if ($errores) {
            $datos['id'] = null;
            $datos['imagen'] = null;
            $this->formulario($datos, $errores, 'Nuevo producto');
            return;
        }

        $datos['imagen'] = $imagen;
        $this->model('Producto')->create($datos, $this->usuarioId());
        $this->log('producto_crear', $datos['nombre']);
        $this->flash('success', 'Producto creado correctamente.');
        $this->redirect('producto');
    }

    public function editar($id = 0) {
        $this->requireLogin();
        $producto = $this->model('Producto')->find((int) $id);
        if (!$producto) {
            $this->flash('danger', 'El producto no existe.');
            $this->redirect('producto');
        }
        $this->formulario($producto, [], 'Editar producto');
    }

    public function actualizar($id = 0) {
        $this->requireLogin();
        $this->requirePost('producto');

        $id = (int) $id;
        $modelo = $this->model('Producto');
        $actual = $modelo->find($id);
        if (!$actual) {
            $this->flash('danger', 'El producto no existe.');
            $this->redirect('producto');
        }

        list($datos, $errores) = $this->leerFormulario();
        $imagenNueva = null;
        if (!$errores) {
            list($imagenNueva, $errImagen) = $this->subirImagen();
            if ($errImagen) { $errores[] = $errImagen; }
        }
        if ($errores) {
            $datos['id'] = $id;
            $datos['imagen'] = $actual['imagen'];
            $this->formulario($datos, $errores, 'Editar producto');
            return;
        }

        if ($imagenNueva) {
            $this->borrarArchivo($actual['imagen']);
            $datos['imagen'] = $imagenNueva;
        } else {
            $datos['imagen'] = $actual['imagen'];
        }

        $modelo->update($id, $datos, $this->usuarioId());
        $this->log('producto_editar', $datos['nombre']);
        $this->flash('success', 'Producto actualizado correctamente.');
        $this->redirect('producto');
    }

    public function eliminar($id = 0) {
        $this->requireRole('admin');
        $this->requirePost('producto');

        $id = (int) $id;
        $modelo = $this->model('Producto');
        $producto = $modelo->find($id);
        if (!$producto) {
            $this->flash('danger', 'El producto no existe.');
            $this->redirect('producto');
        }

        try {
            $modelo->delete($id);
            $this->borrarArchivo($producto['imagen']);
            $this->log('producto_eliminar', $producto['nombre']);
            $this->flash('success', 'Producto eliminado.');
        } catch (PDOException $e) {
            // Tiene ventas o pedidos registrados: no se puede borrar, se desactiva
            $modelo->desactivar($id);
            $this->log('producto_desactivar', $producto['nombre']);
            $this->flash('warning', 'El producto tiene ventas o pedidos registrados, así que se desactivó en lugar de eliminarse.');
        }
        $this->redirect('producto');
    }

    // Pantalla para mover el stock (reposición, merma, ajuste)
    public function stock($id = 0) {
        $this->requireLogin();
        $producto = $this->model('Producto')->find((int) $id);
        if (!$producto) {
            $this->flash('danger', 'El producto no existe.');
            $this->redirect('producto');
        }
        $this->view('productos/stock', [
            'titulo'    => 'Movimiento de stock',
            'menu'      => 'productos',
            'p'         => $producto,
            'movimientos' => $this->model('Reporte')->kardex((int) $id, 15),
            'csrf'      => $this->csrfToken(),
            'errores'   => [],
        ]);
    }

    public function ajustar($id = 0) {
        $this->requireLogin();
        $id = (int) $id;
        $this->requirePost('producto/stock/' . $id);

        $modelo = $this->model('Producto');
        $producto = $modelo->find($id);
        if (!$producto) {
            $this->flash('danger', 'El producto no existe.');
            $this->redirect('producto');
        }

        $tipo     = ($_POST['tipo'] ?? '') === 'salida' ? 'salida' : 'entrada';
        $cantidad = filter_var($_POST['cantidad'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $motivo   = trim($_POST['motivo'] ?? '');

        $errores = [];
        if ($cantidad === false) { $errores[] = 'La cantidad debe ser un número entero mayor a 0.'; }
        if ($motivo === '')      { $errores[] = 'Escribe el motivo del movimiento (por ejemplo: compra a proveedor).'; }

        if (!$errores) {
            try {
                $nuevo = $modelo->moverStock($id, $tipo, $cantidad, $motivo, $this->usuarioId());
                $this->log('stock_' . $tipo, $producto['nombre'] . ' x' . $cantidad . ' (' . $motivo . ')');
                $this->flash('success', 'Movimiento registrado. Stock actual de "' . $producto['nombre'] . '": ' . $nuevo . '.');
                $this->redirect('producto');
            } catch (PDOException $e) {
                $errores[] = 'No se pudo registrar el movimiento por un error de base de datos.';
            } catch (Exception $e) {
                $errores[] = $e->getMessage();
            }
        }

        $this->view('productos/stock', [
            'titulo'      => 'Movimiento de stock',
            'menu'        => 'productos',
            'p'           => $producto,
            'movimientos' => $this->model('Reporte')->kardex($id, 15),
            'csrf'        => $this->csrfToken(),
            'errores'     => $errores,
        ]);
    }

    // ---------- ayudas privadas ----------

    private function formulario($producto, $errores, $titulo) {
        $this->view('productos/form', [
            'titulo'      => $titulo,
            'menu'        => 'productos',
            'p'           => $producto,
            'errores'     => $errores,
            'categorias'  => $this->model('Categoria')->activas(),
            'proveedores' => $this->model('Proveedor')->activos(),
            'csrf'        => $this->csrfToken(),
        ]);
    }

    private function leerFormulario() {
        $d = [
            'nombre'       => trim($_POST['nombre'] ?? ''),
            'marca'        => trim($_POST['marca'] ?? ''),
            'categoria_id' => (int) ($_POST['categoria_id'] ?? 0),
            'proveedor_id' => (int) ($_POST['proveedor_id'] ?? 0),
            'descripcion'  => trim($_POST['descripcion'] ?? ''),
            'precio'       => trim($_POST['precio'] ?? ''),
            'stock'        => trim($_POST['stock'] ?? ''),
            'estado'       => isset($_POST['estado']) ? 1 : 0,
        ];

        $errores = [];
        if ($d['nombre'] === '') {
            $errores[] = 'El nombre es obligatorio.';
        }
        if ($d['categoria_id'] <= 0) {
            $errores[] = 'Elige una categoría.';
        }
        if ($d['proveedor_id'] > 0 && !$this->model('Proveedor')->find($d['proveedor_id'])) {
            $errores[] = 'El proveedor elegido no existe.';
        }
        if (!is_numeric($d['precio']) || $d['precio'] < 0) {
            $errores[] = 'El precio debe ser un número mayor o igual a 0.';
        }
        if (filter_var($d['stock'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]) === false) {
            $errores[] = 'El stock debe ser un número entero mayor o igual a 0.';
        }
        return [$d, $errores];
    }

    private function subirImagen() {
        if (empty($_FILES['imagen']) || $_FILES['imagen']['error'] === UPLOAD_ERR_NO_FILE) {
            return [null, null];
        }
        $f = $_FILES['imagen'];
        if ($f['error'] !== UPLOAD_ERR_OK) {
            return [null, 'No se pudo subir la imagen.'];
        }
        if ($f['size'] > 2 * 1024 * 1024) {
            return [null, 'La imagen no debe pesar más de 2 MB.'];
        }

        $info = @getimagesize($f['tmp_name']);
        $permitidos = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png',
                       IMAGETYPE_GIF => 'gif', IMAGETYPE_WEBP => 'webp'];
        if (!$info || !isset($permitidos[$info[2]])) {
            return [null, 'Solo se permiten imágenes JPG, PNG, GIF o WEBP.'];
        }

        $carpeta = $this->carpetaImagenes();
        if (!is_dir($carpeta)) {
            mkdir($carpeta, 0755, true);
        }
        $nombre = bin2hex(random_bytes(8)) . '.' . $permitidos[$info[2]];
        if (!move_uploaded_file($f['tmp_name'], $carpeta . $nombre)) {
            return [null, 'No se pudo guardar la imagen en el servidor.'];
        }
        return [$nombre, null];
    }

    private function borrarArchivo($nombre) {
        if ($nombre) {
            $ruta = $this->carpetaImagenes() . basename($nombre);
            if (is_file($ruta)) { unlink($ruta); }
        }
    }
}
