<?php require APP_PATH . '/Views/layout/header.php'; ?>

<div class="card">
  <div class="card-body">
    <div class="row mb-3">
      <div class="col-md-3"><b>Fecha:</b> <?= date('d/m/Y H:i', strtotime($venta['fecha'])) ?></div>
      <div class="col-md-3"><b>Cliente:</b> <?= htmlspecialchars($venta['cliente']) ?></div>
      <div class="col-md-3"><b>Vendedor:</b> <?= htmlspecialchars($venta['vendedor']) ?></div>
      <div class="col-md-3"><b>Método de pago:</b> <?= htmlspecialchars($venta['metodo']) ?></div>
    </div>
    <p>
      <b>Estado:</b>
      <?= $venta['estado'] === 'completada' ? '<span class="badge badge-success">Completada</span>' : '<span class="badge badge-danger">Anulada</span>' ?>
      <?php if ($venta['pedido_id']): ?>
        &nbsp;&middot;&nbsp; Viene del pedido
        <a href="<?= BASE_URL ?>pedido/ver/<?= (int) $venta['pedido_id'] ?>">PED-<?= str_pad((int) $venta['pedido_id'], 5, '0', STR_PAD_LEFT) ?></a>
      <?php endif; ?>
    </p>

    <table class="table table-bordered">
      <thead><tr><th>Producto</th><th class="text-right">Precio</th><th class="text-center">Cantidad</th><th class="text-right">Subtotal</th></tr></thead>
      <tbody>
      <?php foreach ($detalle as $d): ?>
        <tr>
          <td><?= htmlspecialchars($d['nombre']) ?></td>
          <td class="text-right">S/ <?= number_format($d['precio_unitario'], 2) ?></td>
          <td class="text-center"><?= (int) $d['cantidad'] ?></td>
          <td class="text-right">S/ <?= number_format($d['subtotal'], 2) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
      <tfoot>
        <tr><th colspan="3" class="text-right">TOTAL</th><th class="text-right">S/ <?= number_format($venta['total'], 2) ?></th></tr>
      </tfoot>
    </table>
  </div>
  <div class="card-footer no-print">
    <a href="<?= BASE_URL ?>venta" class="btn btn-default"><i class="fas fa-arrow-left"></i> Volver</a>
    <a href="<?= BASE_URL ?>venta/nueva" class="btn btn-primary"><i class="fas fa-cart-plus"></i> Nueva venta</a>
    <button type="button" class="btn btn-secondary" onclick="window.print()"><i class="fas fa-print"></i> Imprimir</button>
    <?php if (($_SESSION['user']['rol'] ?? '') === 'admin' && $venta['estado'] === 'completada'): ?>
      <form action="<?= BASE_URL ?>venta/anular/<?= (int) $venta['id'] ?>" method="post" class="d-inline float-right"
            onsubmit="return confirm('¿Anular esta venta? El stock volverá al inventario.');">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
        <button type="submit" class="btn btn-danger"><i class="fas fa-ban"></i> Anular venta</button>
      </form>
    <?php endif; ?>
  </div>
</div>

<?php require APP_PATH . '/Views/layout/footer.php'; ?>
