<?php require APP_PATH . '/Views/layout/header.php'; ?>

<div class="card">
  <div class="card-header">
    <h3 class="card-title">Ventas registradas</h3>
    <div class="card-tools">
      <?php require APP_PATH . '/Views/layout/buscador.php'; ?>
      <a href="<?= BASE_URL ?>venta/nueva" class="btn btn-primary btn-sm"><i class="fas fa-cart-plus"></i> Nueva venta</a>
    </div>
  </div>
  <div class="card-body table-responsive p-0">
    <table class="table table-hover table-bordered mb-0">
      <thead><tr><th>N°</th><th>Fecha</th><th>Cliente</th><th>Vendedor</th><th>Método de pago</th><th class="text-right">Total</th><th>Estado</th><th style="width:70px">Ver</th></tr></thead>
      <tbody>
      <?php if (!$ventas): ?>
        <tr><td colspan="8" class="text-center text-muted">Aún no hay ventas. Registra la primera con "Nueva venta".</td></tr>
      <?php endif; ?>
      <?php foreach ($ventas as $v): ?>
        <tr <?= $v['estado'] === 'anulada' ? 'class="text-muted"' : '' ?>>
          <td><?= str_pad((int) $v['id'], 5, '0', STR_PAD_LEFT) ?></td>
          <td><?= date('d/m/Y H:i', strtotime($v['fecha'])) ?></td>
          <td><?= htmlspecialchars($v['cliente']) ?></td>
          <td><?= htmlspecialchars($v['vendedor']) ?></td>
          <td><?= htmlspecialchars($v['metodo']) ?></td>
          <td class="text-right"><b>S/ <?= number_format($v['total'], 2) ?></b></td>
          <td><?= $v['estado'] === 'completada' ? '<span class="badge badge-success">Completada</span>' : '<span class="badge badge-danger">Anulada</span>' ?></td>
          <td><a href="<?= BASE_URL ?>venta/ver/<?= (int) $v['id'] ?>" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php require APP_PATH . '/Views/layout/paginacion.php'; ?>
</div>

<?php require APP_PATH . '/Views/layout/footer.php'; ?>
