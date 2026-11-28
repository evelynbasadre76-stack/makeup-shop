<?php require APP_PATH . '/Views/layout/header.php'; ?>
<?php $maximo = $productos ? max(array_column($productos, 'unidades')) : 1; ?>

<form method="get" action="<?= BASE_URL ?>reporte/productos" class="card no-print">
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

<div class="card">
  <div class="card-header">
    <h3 class="card-title">Top 10 de productos más vendidos
      (<?= date('d/m/Y', strtotime($desde)) ?> al <?= date('d/m/Y', strtotime($hasta)) ?>)</h3>
  </div>
  <div class="card-body table-responsive p-0">
    <table class="table table-hover mb-0">
      <thead><tr><th style="width:50px">#</th><th>Producto</th><th>Categoría</th><th style="width:28%">Unidades vendidas</th><th class="text-right">Ingresos</th></tr></thead>
      <tbody>
      <?php if (!$productos): ?><tr><td colspan="5" class="text-center text-muted">No hay ventas en este rango de fechas.</td></tr><?php endif; ?>
      <?php foreach ($productos as $i => $p): ?>
        <tr>
          <td><?= $i === 0 ? '<i class="fas fa-trophy text-warning"></i>' : $i + 1 ?></td>
          <td><b><?= htmlspecialchars($p['nombre']) ?></b><br><small class="text-muted"><?= htmlspecialchars($p['marca']) ?></small></td>
          <td><?= htmlspecialchars($p['categoria']) ?></td>
          <td>
            <div class="progress progress-sm mb-1"><div class="progress-bar bg-pink" style="width: <?= round($p['unidades'] / $maximo * 100) ?>%"></div></div>
            <b><?= (int) $p['unidades'] ?></b> unidades
          </td>
          <td class="text-right">S/ <?= number_format($p['ingresos'], 2) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require APP_PATH . '/Views/layout/footer.php'; ?>
