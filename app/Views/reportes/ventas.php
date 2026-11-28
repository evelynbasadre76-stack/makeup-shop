<?php require APP_PATH . '/Views/layout/header.php'; ?>

<form method="get" action="<?= BASE_URL ?>reporte/ventas" class="card no-print">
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

<p class="text-muted">Ventas completadas del <b><?= date('d/m/Y', strtotime($desde)) ?></b> al <b><?= date('d/m/Y', strtotime($hasta)) ?></b> (las anuladas no se cuentan).</p>

<div class="row">
  <div class="col-md-4"><div class="info-box">
    <span class="info-box-icon bg-success"><i class="fas fa-dollar-sign"></i></span>
    <div class="info-box-content"><span class="info-box-text">Total vendido</span><span class="info-box-number">S/ <?= number_format($resumen['total'], 2) ?></span></div>
  </div></div>
  <div class="col-md-4"><div class="info-box">
    <span class="info-box-icon bg-pink"><i class="fas fa-receipt"></i></span>
    <div class="info-box-content"><span class="info-box-text">N° de ventas</span><span class="info-box-number"><?= (int) $resumen['n'] ?></span></div>
  </div></div>
  <div class="col-md-4"><div class="info-box">
    <span class="info-box-icon bg-warning"><i class="fas fa-calculator"></i></span>
    <div class="info-box-content"><span class="info-box-text">Venta promedio</span><span class="info-box-number">S/ <?= number_format($resumen['promedio'], 2) ?></span></div>
  </div></div>
</div>

<div class="row">
  <div class="col-md-8">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Ventas por día</h3></div>
      <div class="card-body">
        <?php if (!$porDia): ?>
          <p class="text-center text-muted mb-0">No hay ventas en este rango de fechas.</p>
        <?php else: ?>
          <canvas id="grafico" height="110"></canvas>
          <table class="table table-sm table-striped mt-3 mb-0">
            <thead><tr><th>Día</th><th class="text-center">Ventas</th><th class="text-right">Total</th></tr></thead>
            <tbody>
            <?php foreach ($porDia as $d): ?>
              <tr><td><?= date('d/m/Y', strtotime($d['dia'])) ?></td><td class="text-center"><?= (int) $d['n'] ?></td><td class="text-right">S/ <?= number_format($d['total'], 2) ?></td></tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Por método de pago</h3></div>
      <div class="card-body p-0">
        <table class="table table-sm mb-0">
          <thead><tr><th>Método</th><th class="text-center">Ventas</th><th class="text-right">Total</th></tr></thead>
          <tbody>
          <?php if (!$porMetodo): ?><tr><td colspan="3" class="text-center text-muted">Sin datos.</td></tr><?php endif; ?>
          <?php foreach ($porMetodo as $m): ?>
            <tr><td><?= htmlspecialchars($m['nombre']) ?></td><td class="text-center"><?= (int) $m['n'] ?></td><td class="text-right">S/ <?= number_format($m['total'], 2) ?></td></tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header"><h3 class="card-title">Detalle de ventas</h3></div>
  <div class="card-body table-responsive p-0">
    <table class="table table-sm table-hover mb-0">
      <thead><tr><th>N°</th><th>Fecha</th><th>Cliente</th><th>Método de pago</th><th class="text-right">Total</th></tr></thead>
      <tbody>
      <?php if (!$listado): ?><tr><td colspan="5" class="text-center text-muted">No hay ventas en este rango.</td></tr><?php endif; ?>
      <?php foreach ($listado as $v): ?>
        <tr>
          <td><a href="<?= BASE_URL ?>venta/ver/<?= (int) $v['id'] ?>"><?= str_pad((int) $v['id'], 5, '0', STR_PAD_LEFT) ?></a></td>
          <td><?= date('d/m/Y H:i', strtotime($v['fecha'])) ?></td>
          <td><?= htmlspecialchars($v['cliente']) ?></td>
          <td><?= htmlspecialchars($v['metodo']) ?></td>
          <td class="text-right">S/ <?= number_format($v['total'], 2) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
      <?php if ($listado): ?>
      <tfoot><tr><th colspan="4" class="text-right">TOTAL</th><th class="text-right">S/ <?= number_format($resumen['total'], 2) ?></th></tr></tfoot>
      <?php endif; ?>
    </table>
  </div>
</div>

<?php if ($porDia): ?>
<!-- El gráfico necesita internet (Chart.js por CDN). Si no carga, las tablas se ven igual. -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
  var canvas = document.getElementById('grafico');
  if (typeof Chart === 'undefined') { canvas.style.display = 'none'; return; }
  var etiquetas = <?= json_encode(array_map(function ($d) { return date('d/m', strtotime($d['dia'])); }, $porDia)) ?>;
  var datos = <?= json_encode(array_map(function ($d) { return (float) $d['total']; }, $porDia)) ?>;
  new Chart(canvas, {
    type: 'bar',
    data: { labels: etiquetas, datasets: [{ label: 'Ventas (S/)', data: datos, backgroundColor: '#d63384', borderRadius: 4 }] },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
  });
})();
</script>
<?php endif; ?>

<?php require APP_PATH . '/Views/layout/footer.php'; ?>
