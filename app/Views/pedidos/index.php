<?php require APP_PATH . '/Views/layout/header.php'; ?>
<?php
$etiquetas = ['pendiente' => 'warning', 'confirmado' => 'info', 'entregado' => 'success', 'cancelado' => 'danger'];
$todos = array_sum($cuentas);
?>

<div class="mb-3 no-print">
  <a href="<?= BASE_URL ?>pedido" class="btn btn-sm <?= $estado === '' ? 'btn-primary' : 'btn-outline-secondary' ?>">Todos (<?= (int) $todos ?>)</a>
  <?php foreach ($etiquetas as $e => $color): ?>
    <a href="<?= BASE_URL ?>pedido?estado=<?= $e ?>" class="btn btn-sm <?= $estado === $e ? 'btn-primary' : 'btn-outline-secondary' ?>">
      <?= ucfirst($e) ?> (<?= (int) ($cuentas[$e] ?? 0) ?>)
    </a>
  <?php endforeach; ?>
</div>

<div class="card">
  <div class="card-header">
    <h3 class="card-title">Pedidos hechos desde la tienda online</h3>
    <div class="card-tools">
      <?php require APP_PATH . '/Views/layout/buscador.php'; ?>
    </div>
  </div>
  <div class="card-body table-responsive p-0">
    <table class="table table-hover table-bordered mb-0">
      <thead><tr><th>N° pedido</th><th>Fecha</th><th>Cliente</th><th>Teléfono</th><th>Método de pago</th><th class="text-right">Total</th><th>Estado</th><th style="width:70px">Ver</th></tr></thead>
      <tbody>
      <?php if (!$pedidos): ?>
        <tr><td colspan="8" class="text-center text-muted">No hay pedidos en esta lista.</td></tr>
      <?php endif; ?>
      <?php foreach ($pedidos as $p): ?>
        <tr>
          <td><b>PED-<?= str_pad((int) $p['id'], 5, '0', STR_PAD_LEFT) ?></b></td>
          <td><?= date('d/m/Y H:i', strtotime($p['fecha'])) ?></td>
          <td><?= htmlspecialchars($p['cliente']) ?></td>
          <td><?= htmlspecialchars($p['telefono']) ?></td>
          <td><?= htmlspecialchars($p['metodo']) ?>
            <?php if ($p['pago_estado'] === 'por_verificar'): ?><span class="badge badge-warning">Pago por verificar</span>
            <?php elseif ($p['pago_estado'] === 'verificado'): ?><span class="badge badge-success">Pagado</span>
            <?php elseif ($p['pago_estado'] === 'pendiente'): ?><span class="badge badge-secondary">Sin pagar</span>
            <?php elseif ($p['pago_estado'] === 'rechazado'): ?><span class="badge badge-danger">Pago rechazado</span><?php endif; ?></td>
          <td class="text-right">S/ <?= number_format($p['total'], 2) ?></td>
          <td><span class="badge badge-<?= $etiquetas[$p['estado']] ?>"><?= ucfirst($p['estado']) ?></span></td>
          <td><a href="<?= BASE_URL ?>pedido/ver/<?= (int) $p['id'] ?>" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php require APP_PATH . '/Views/layout/paginacion.php'; ?>
</div>

<?php require APP_PATH . '/Views/layout/footer.php'; ?>
