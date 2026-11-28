<?php require APP_PATH . '/Views/layout/header.php'; ?>

<form method="get" action="<?= BASE_URL ?>reporte/kardex" class="card no-print">
  <div class="card-body">
    <div class="form-row align-items-end">
      <div class="col-md-6">
        <label for="producto">Producto</label>
        <select id="producto" name="producto" class="form-control">
          <option value="0">Todos los productos</option>
          <?php foreach ($productos as $p): ?>
            <option value="<?= (int) $p['id'] ?>" <?= (int) $productoId === (int) $p['id'] ? 'selected' : '' ?>><?= htmlspecialchars($p['nombre']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-6">
        <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Filtrar</button>
        <button type="button" class="btn btn-secondary" onclick="window.print()"><i class="fas fa-print"></i> Imprimir</button>
      </div>
    </div>
  </div>
</form>

<div class="card">
  <div class="card-header"><h3 class="card-title">Últimos 300 movimientos de inventario</h3></div>
  <div class="card-body table-responsive p-0">
    <table class="table table-sm table-striped mb-0">
      <thead><tr><th>Fecha</th><th>Producto</th><th>Tipo</th><th class="text-right">Cant.</th><th>Motivo</th><th>Usuario</th><th class="text-right">Stock resultante</th></tr></thead>
      <tbody>
      <?php if (!$movimientos): ?><tr><td colspan="7" class="text-center text-muted">Sin movimientos.</td></tr><?php endif; ?>
      <?php foreach ($movimientos as $m): ?>
        <tr>
          <td><?= date('d/m/Y H:i', strtotime($m['fecha'])) ?></td>
          <td><?= htmlspecialchars($m['producto']) ?></td>
          <td><?= $m['tipo'] === 'entrada' ? '<span class="badge badge-success">Entrada</span>' : '<span class="badge badge-danger">Salida</span>' ?></td>
          <td class="text-right"><?= (int) $m['cantidad'] ?></td>
          <td><?= htmlspecialchars($m['motivo']) ?></td>
          <td><?= htmlspecialchars($m['usuario']) ?></td>
          <td class="text-right"><?= $m['stock_resultante'] === null ? '—' : (int) $m['stock_resultante'] ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require APP_PATH . '/Views/layout/footer.php'; ?>
