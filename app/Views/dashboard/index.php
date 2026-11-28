<?php require APP_PATH . '/Views/layout/header.php'; ?>

<div class="row">
  <div class="col-lg-3 col-6"><div class="small-box bg-info">
    <div class="inner"><h3><?= $totalProductos ?></h3><p>Productos</p></div>
    <div class="icon"><i class="fas fa-box"></i></div>
    <a href="<?= BASE_URL ?>producto" class="small-box-footer">Ver productos <i class="fas fa-arrow-circle-right"></i></a>
  </div></div>

  <div class="col-lg-3 col-6"><div class="small-box bg-success">
    <div class="inner"><h3>S/ <?= number_format($totalHoy, 2) ?></h3><p>Ventas de hoy (<?= $ventasHoy ?>)</p></div>
    <div class="icon"><i class="fas fa-shopping-cart"></i></div>
    <a href="<?= BASE_URL ?>venta" class="small-box-footer">Ver ventas <i class="fas fa-arrow-circle-right"></i></a>
  </div></div>

  <div class="col-lg-3 col-6"><div class="small-box bg-warning">
    <div class="inner"><h3><?= $pedidosPendientes ?></h3><p>Pedidos pendientes</p></div>
    <div class="icon"><i class="fas fa-clipboard-list"></i></div>
    <a href="<?= BASE_URL ?>pedido?estado=pendiente" class="small-box-footer">Ver pedidos <i class="fas fa-arrow-circle-right"></i></a>
  </div></div>

  <div class="col-lg-3 col-6"><div class="small-box bg-danger">
    <div class="inner"><h3><?= $bajoStock ?></h3><p>Stock bajo (&lt; 10)</p></div>
    <div class="icon"><i class="fas fa-exclamation-triangle"></i></div>
    <a href="<?= BASE_URL ?>producto" class="small-box-footer">Revisar <i class="fas fa-arrow-circle-right"></i></a>
  </div></div>
</div>

<div class="row">
  <div class="col-md-4"><div class="info-box">
    <span class="info-box-icon bg-pink"><i class="fas fa-users"></i></span>
    <div class="info-box-content"><span class="info-box-text">Clientes registrados</span><span class="info-box-number"><?= $totalClientes ?></span></div>
  </div></div>
  <div class="col-md-4"><div class="info-box">
    <span class="info-box-icon bg-pink"><i class="fas fa-trophy"></i></span>
    <div class="info-box-content"><span class="info-box-text">Producto más vendido</span>
      <span class="info-box-number" style="font-size:1rem"><?= $estrella ? htmlspecialchars($estrella['nombre']) . ' (' . (int) $estrella['unidades'] . ' u.)' : '—' ?></span></div>
  </div></div>
  <div class="col-md-4"><div class="info-box">
    <span class="info-box-icon bg-pink"><i class="fas fa-crown"></i></span>
    <div class="info-box-content"><span class="info-box-text">Cliente que más compró</span>
      <span class="info-box-number" style="font-size:1rem"><?= $mejorCliente ? htmlspecialchars($mejorCliente['nombre']) . ' (S/ ' . number_format($mejorCliente['gastado'], 2) . ')' : '—' ?></span></div>
  </div></div>
</div>

<div class="row">
  <div class="col-md-7">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Últimas ventas</h3>
        <div class="card-tools"><span class="badge badge-success">Total vendido: S/ <?= number_format($totalVendido, 2) ?></span></div>
      </div>
      <div class="card-body p-0">
        <table class="table table-striped mb-0">
          <thead><tr><th>N°</th><th>Fecha</th><th>Cliente</th><th>Pago</th><th class="text-right">Total</th></tr></thead>
          <tbody>
          <?php if (!$recientes): ?>
            <tr><td colspan="5" class="text-center text-muted">Todavía no hay ventas registradas.</td></tr>
          <?php endif; ?>
          <?php foreach ($recientes as $v): ?>
            <tr <?= $v['estado'] === 'anulada' ? 'class="text-muted"' : '' ?>>
              <td><a href="<?= BASE_URL ?>venta/ver/<?= (int) $v['id'] ?>"><?= str_pad((int) $v['id'], 5, '0', STR_PAD_LEFT) ?></a></td>
              <td><?= date('d/m/Y H:i', strtotime($v['fecha'])) ?></td>
              <td><?= htmlspecialchars($v['cliente']) ?></td>
              <td><?= htmlspecialchars($v['metodo']) ?></td>
              <td class="text-right">S/ <?= number_format($v['total'], 2) ?><?= $v['estado'] === 'anulada' ? ' <span class="badge badge-danger">anulada</span>' : '' ?></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="col-md-5">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Pedidos pendientes</h3></div>
      <div class="card-body p-0">
        <table class="table table-striped mb-0">
          <tbody>
          <?php if (!$listaPedidos): ?>
            <tr><td class="text-center text-muted">No hay pedidos pendientes.</td></tr>
          <?php endif; ?>
          <?php foreach ($listaPedidos as $p): ?>
            <tr>
              <td><a href="<?= BASE_URL ?>pedido/ver/<?= (int) $p['id'] ?>">PED-<?= str_pad((int) $p['id'], 5, '0', STR_PAD_LEFT) ?></a>
                  <br><small class="text-muted"><?= htmlspecialchars($p['cliente']) ?></small></td>
              <td class="text-right">S/ <?= number_format($p['total'], 2) ?></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="card">
      <div class="card-header"><h3 class="card-title">Productos con poco stock</h3></div>
      <div class="card-body p-0">
        <table class="table table-striped mb-0">
          <tbody>
          <?php if (!$listaBajoStock): ?>
            <tr><td class="text-center text-muted">Todo en orden.</td></tr>
          <?php endif; ?>
          <?php foreach ($listaBajoStock as $p): ?>
            <tr>
              <td><?= htmlspecialchars($p['nombre']) ?> <small class="text-muted"><?= htmlspecialchars($p['marca']) ?></small></td>
              <td class="text-right"><span class="badge badge-danger"><?= (int) $p['stock'] ?></span></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php require APP_PATH . '/Views/layout/footer.php'; ?>
