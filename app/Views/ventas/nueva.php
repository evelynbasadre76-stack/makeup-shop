<?php require APP_PATH . '/Views/layout/header.php'; ?>
<?php
$lista = array_map(function ($p) {
    return ['id' => (int) $p['id'], 'nombre' => $p['nombre'],
            'precio' => (float) $p['precio'], 'stock' => (int) $p['stock']];
}, $productos);
?>

<form id="formVenta" action="<?= BASE_URL ?>venta/guardar" method="post">
  <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">

  <div class="card card-primary">
    <div class="card-header"><h3 class="card-title">Datos de la venta</h3></div>
    <div class="card-body">
      <div class="row">
        <div class="col-md-5 form-group">
          <label for="cliente_id">Cliente</label>
          <select id="cliente_id" name="cliente_id" class="form-control">
            <option value="">Público general</option>
            <?php foreach ($clientes as $c): ?>
              <option value="<?= (int) $c['id'] ?>">
                <?= htmlspecialchars($c['nombre']) ?><?= $c['documento'] ? ' (' . htmlspecialchars($c['documento']) . ')' : '' ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-4 form-group">
          <label for="metodo_pago_id">Método de pago *</label>
          <select id="metodo_pago_id" name="metodo_pago_id" class="form-control" required>
            <option value="">-- Elige --</option>
            <?php foreach ($metodos as $m): ?>
              <option value="<?= (int) $m['id'] ?>"><?= htmlspecialchars($m['nombre']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="row align-items-end">
        <div class="col-md-6 form-group">
          <label for="selProducto">Producto</label>
          <select id="selProducto" class="form-control">
            <option value="">-- Elige un producto --</option>
            <?php foreach ($lista as $p): ?>
              <option value="<?= $p['id'] ?>">
                <?= htmlspecialchars($p['nombre']) ?> — S/ <?= number_format($p['precio'], 2) ?> (stock: <?= $p['stock'] ?>)
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-2 form-group">
          <label for="cantProducto">Cantidad</label>
          <input type="number" id="cantProducto" class="form-control" value="1" min="1">
        </div>
        <div class="col-md-2 form-group">
          <button type="button" id="btnAgregar" class="btn btn-success btn-block"><i class="fas fa-plus"></i> Agregar</button>
        </div>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-header"><h3 class="card-title">Productos de la venta</h3></div>
    <div class="card-body table-responsive p-0">
      <table class="table table-bordered mb-0">
        <thead>
          <tr><th>Producto</th><th class="text-right" style="width:120px">Precio</th>
              <th style="width:130px">Cantidad</th><th class="text-right" style="width:130px">Subtotal</th><th style="width:60px"></th></tr>
        </thead>
        <tbody id="items"></tbody>
        <tfoot>
          <tr><th colspan="3" class="text-right">TOTAL</th><th class="text-right" id="total">S/ 0.00</th><th></th></tr>
        </tfoot>
      </table>
      <div id="vacio" class="text-muted text-center p-3">Aún no agregaste productos.</div>
    </div>
    <div class="card-footer">
      <div id="inputs"></div>
      <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Registrar venta</button>
      <a href="<?= BASE_URL ?>venta" class="btn btn-default">Cancelar</a>
    </div>
  </div>
</form>

<script>
(function () {
  var productos = <?= json_encode($lista, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
  var carrito = [];

  var sel     = document.getElementById('selProducto');
  var cant    = document.getElementById('cantProducto');
  var cuerpo  = document.getElementById('items');
  var totalEl = document.getElementById('total');
  var inputs  = document.getElementById('inputs');
  var vacio   = document.getElementById('vacio');

  function buscar(lista, id) {
    for (var i = 0; i < lista.length; i++) {
      if (lista[i].id === id) { return lista[i]; }
    }
    return null;
  }

  document.getElementById('btnAgregar').addEventListener('click', function () {
    var id = parseInt(sel.value, 10);
    var n  = parseInt(cant.value, 10);
    if (!id)          { alert('Elige un producto.'); return; }
    if (!n || n < 1)  { alert('La cantidad debe ser al menos 1.'); return; }

    var p = buscar(productos, id);
    var existente = buscar(carrito, id);
    var nueva = (existente ? existente.cantidad : 0) + n;
    if (nueva > p.stock) { alert('Stock insuficiente. Disponible: ' + p.stock); return; }

    if (existente) {
      existente.cantidad = nueva;
    } else {
      carrito.push({ id: p.id, nombre: p.nombre, precio: p.precio, stock: p.stock, cantidad: n });
    }
    sel.value = '';
    cant.value = 1;
    pintar();
  });

  function celda(texto, clase) {
    var td = document.createElement('td');
    td.textContent = texto;
    if (clase) { td.className = clase; }
    return td;
  }

  function pintar() {
    cuerpo.innerHTML = '';
    inputs.innerHTML = '';
    var total = 0;

    carrito.forEach(function (it, idx) {
      var subtotal = it.precio * it.cantidad;
      total += subtotal;

      var tr = document.createElement('tr');
      tr.appendChild(celda(it.nombre));
      tr.appendChild(celda('S/ ' + it.precio.toFixed(2), 'text-right'));

      var tdCant = document.createElement('td');
      var inp = document.createElement('input');
      inp.type = 'number'; inp.min = 1; inp.max = it.stock; inp.value = it.cantidad;
      inp.className = 'form-control form-control-sm';
      inp.addEventListener('change', function () {
        var v = parseInt(inp.value, 10);
        if (!v || v < 1) { v = 1; }
        if (v > it.stock) { alert('Stock máximo: ' + it.stock); v = it.stock; }
        it.cantidad = v;
        pintar();
      });
      tdCant.appendChild(inp);
      tr.appendChild(tdCant);

      tr.appendChild(celda('S/ ' + subtotal.toFixed(2), 'text-right'));

      var tdQuitar = document.createElement('td');
      var btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'btn btn-sm btn-danger';
      btn.innerHTML = '<i class="fas fa-times"></i>';
      btn.addEventListener('click', function () { carrito.splice(idx, 1); pintar(); });
      tdQuitar.appendChild(btn);
      tr.appendChild(tdQuitar);
      cuerpo.appendChild(tr);

      // Campos ocultos que viajan al servidor
      var h1 = document.createElement('input');
      h1.type = 'hidden'; h1.name = 'producto_id[]'; h1.value = it.id;
      var h2 = document.createElement('input');
      h2.type = 'hidden'; h2.name = 'cantidad[]'; h2.value = it.cantidad;
      inputs.appendChild(h1);
      inputs.appendChild(h2);
    });

    totalEl.textContent = 'S/ ' + total.toFixed(2);
    vacio.style.display = carrito.length ? 'none' : '';
  }

  document.getElementById('formVenta').addEventListener('submit', function (e) {
    if (carrito.length === 0) {
      e.preventDefault();
      alert('Agrega al menos un producto a la venta.');
    }
  });
})();
</script>

<?php require APP_PATH . '/Views/layout/footer.php'; ?>
