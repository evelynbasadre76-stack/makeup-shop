<?php require APP_PATH . '/Views/layout/header.php'; ?>

<form method="get" action="<?= BASE_URL ?>reporte/clientes" class="card no-print">
  <div class="card-body">
    <div class="form-row align-items-end">
      <div class="col-md-3"><label>Desde</label><input type="date" name="desde" class="form-control" value="<?= htmlspecialchars($desde) ?>"></div>
      <div class="col-md-3"><label>Hasta</label><input type="date" name="hasta" class="form-control" value="<?= htmlspecialchars($hasta) ?>"></div>
      <div class="col-md-6">
        <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Ver reporte</button>
        <button type="button" class="btn btn-secondary" onclick="window.print()"><i class="fas fa-print"></i> Imprimir</button>
      </div>
    </div>
  </div>
</form>

<?php if ($clientes): $top = $clientes[0]; ?>
  <div class="callout callout-danger" style="border-left-color:#d63384">
    <h5><i class="fas fa-crown text-warning"></i> Cliente que más compró</h5>
    <p class="mb-0"><b><?= htmlspecialchars($top['nombre']) ?></b> realizó <b><?= (int) $top['compras'] ?></b> compras
       por un total de <b>S/ <?= number_format($top['gastado'], 2) ?></b>
       entre el <?= date('d/m/Y', strtotime($desde)) ?> y el <?= date('d/m/Y', strtotime($hasta)) ?>.</p>
  </div>
<?php endif; ?>

<div class="card">
  <div class="card-header"><h3 class="card-title">Ranking de clientes por monto comprado</h3></div>
  <div class="card-body table-responsive p-0">
    <table class="table table-hover mb-0">
      <thead><tr><th style="width:50px">#</th><th>Cliente</th><th>Documento</th><th>Teléfono</th><th class="text-center">Compras</th><th class="text-right">Total gastado</th><th>Última compra</th></tr></thead>
      <tbody>
      <?php if (!$clientes): ?><tr><td colspan="7" class="text-center text-muted">No hay compras de clientes registrados en este rango.</td></tr><?php endif; ?>
      <?php foreach ($clientes as $i => $c): ?>
        <tr>
          <td><?= $i === 0 ? '<i class="fas fa-crown text-warning"></i>' : $i + 1 ?></td>
          <td><b><?= htmlspecialchars($c['nombre']) ?></b></td>
          <td><?= htmlspecialchars($c['documento']) ?></td>
          <td><?= htmlspecialchars($c['telefono']) ?></td>
          <td class="text-center"><span class="badge badge-info"><?= (int) $c['compras'] ?></span></td>
          <td class="text-right"><b>S/ <?= number_format($c['gastado'], 2) ?></b></td>
          <td><?= date('d/m/Y', strtotime($c['ultima'])) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <div class="card-footer small text-muted">Las ventas al "Público general" (sin cliente registrado) no entran en este ranking.</div>
</div>

<?php require APP_PATH . '/Views/layout/footer.php'; ?>
