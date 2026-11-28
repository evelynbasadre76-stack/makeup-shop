<?php require APP_PATH . '/Views/layout/header.php'; ?>

<?php if (!empty($errores)): ?>
  <div class="alert alert-danger"><ul class="mb-0">
    <?php foreach ($errores as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
  </ul></div>
<?php endif; ?>

<div class="row">
  <div class="col-md-5">
    <div class="card card-primary">
      <div class="card-header"><h3 class="card-title"><?= htmlspecialchars($p['nombre']) ?></h3></div>
      <form action="<?= BASE_URL ?>producto/ajustar/<?= (int) $p['id'] ?>" method="post">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
        <div class="card-body">
          <p>Stock actual: <span class="badge badge-info" style="font-size:1rem"><?= (int) $p['stock'] ?></span></p>
          <div class="form-group">
            <label for="tipo">Tipo de movimiento</label>
            <select id="tipo" name="tipo" class="form-control">
              <option value="entrada">Entrada (compra a proveedor, reposición)</option>
              <option value="salida">Salida (merma, producto dañado, ajuste)</option>
            </select>
          </div>
          <div class="form-group">
            <label for="cantidad">Cantidad</label>
            <input type="number" id="cantidad" name="cantidad" class="form-control" min="1" step="1" required>
          </div>
          <div class="form-group">
            <label for="motivo">Motivo</label>
            <input type="text" id="motivo" name="motivo" class="form-control" maxlength="150" required
                   placeholder="Ej.: Compra a Importaciones Glamour">
          </div>
        </div>
        <div class="card-footer">
          <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Registrar movimiento</button>
          <a href="<?= BASE_URL ?>producto" class="btn btn-default">Volver</a>
        </div>
      </form>
    </div>
  </div>

  <div class="col-md-7">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Últimos movimientos de este producto</h3></div>
      <div class="card-body p-0">
        <table class="table table-sm table-striped mb-0">
          <thead><tr><th>Fecha</th><th>Tipo</th><th class="text-right">Cant.</th><th>Motivo</th><th class="text-right">Stock</th></tr></thead>
          <tbody>
          <?php if (!$movimientos): ?>
            <tr><td colspan="5" class="text-center text-muted">Sin movimientos todavía.</td></tr>
          <?php endif; ?>
          <?php foreach ($movimientos as $m): ?>
            <tr>
              <td><?= date('d/m/Y H:i', strtotime($m['fecha'])) ?></td>
              <td><?= $m['tipo'] === 'entrada' ? '<span class="badge badge-success">Entrada</span>' : '<span class="badge badge-danger">Salida</span>' ?></td>
              <td class="text-right"><?= (int) $m['cantidad'] ?></td>
              <td><?= htmlspecialchars($m['motivo']) ?></td>
              <td class="text-right"><?= $m['stock_resultante'] === null ? '—' : (int) $m['stock_resultante'] ?></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php require APP_PATH . '/Views/layout/footer.php'; ?>
