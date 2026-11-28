<?php require APP_PATH . '/Views/layout/header.php'; ?>
<?php $esAdmin = ($_SESSION['user']['rol'] ?? '') === 'admin'; ?>

<div class="card">
  <div class="card-header">
    <h3 class="card-title">Lista de productos</h3>
    <div class="card-tools">
      <?php require APP_PATH . '/Views/layout/buscador.php'; ?>
      <a href="<?= BASE_URL ?>producto/crear" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Nuevo producto</a>
    </div>
  </div>
  <div class="card-body table-responsive p-0">
    <table class="table table-hover table-bordered mb-0">
      <thead>
        <tr><th>#</th><th style="width:70px">Foto</th><th>Producto</th><th>Categoría</th><th>Proveedor</th>
            <th>Precio</th><th>Stock</th><th>Estado</th><th style="width:150px">Acciones</th></tr>
      </thead>
      <tbody>
      <?php if (!$productos): ?>
        <tr><td colspan="9" class="text-center text-muted">Aún no hay productos.</td></tr>
      <?php endif; ?>
      <?php foreach ($productos as $p): ?>
        <tr>
          <td><?= (int) $p['id'] ?></td>
          <td class="text-center">
            <?php if ($p['imagen']): ?>
              <img src="<?= BASE_URL ?>assets/img/productos/<?= htmlspecialchars($p['imagen']) ?>" alt="" style="height:45px;width:45px;object-fit:cover;border-radius:6px">
            <?php else: ?>
              <i class="fas fa-spa text-muted"></i>
            <?php endif; ?>
          </td>
          <td><?= htmlspecialchars($p['nombre']) ?><br><small class="text-muted"><?= htmlspecialchars($p['marca']) ?></small></td>
          <td><?= htmlspecialchars($p['categoria']) ?></td>
          <td><?= htmlspecialchars($p['proveedor'] ?? '—') ?></td>
          <td>S/ <?= number_format($p['precio'], 2) ?></td>
          <td><?= (int) $p['stock'] < 10 ? '<span class="badge badge-danger">' . (int) $p['stock'] . '</span>' : (int) $p['stock'] ?></td>
          <td><?= $p['estado'] ? '<span class="badge badge-success">Activo</span>' : '<span class="badge badge-secondary">Inactivo</span>' ?></td>
          <td>
            <a href="<?= BASE_URL ?>producto/stock/<?= (int) $p['id'] ?>" class="btn btn-sm btn-success" title="Mover stock"><i class="fas fa-boxes"></i></a>
            <a href="<?= BASE_URL ?>producto/editar/<?= (int) $p['id'] ?>" class="btn btn-sm btn-info" title="Editar"><i class="fas fa-edit"></i></a>
            <?php if ($esAdmin): ?>
            <form action="<?= BASE_URL ?>producto/eliminar/<?= (int) $p['id'] ?>" method="post" class="d-inline"
                  onsubmit="return confirm('¿Seguro que quieres eliminar este producto?');">
              <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
              <button type="submit" class="btn btn-sm btn-danger" title="Eliminar"><i class="fas fa-trash"></i></button>
            </form>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php require APP_PATH . '/Views/layout/paginacion.php'; ?>
</div>

<?php require APP_PATH . '/Views/layout/footer.php'; ?>
