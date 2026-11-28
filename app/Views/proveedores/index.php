<?php require APP_PATH . '/Views/layout/header.php'; ?>
<?php $esAdmin = ($_SESSION['user']['rol'] ?? '') === 'admin'; ?>

<div class="card">
  <div class="card-header">
    <h3 class="card-title">Lista de proveedores</h3>
    <div class="card-tools">
      <?php require APP_PATH . '/Views/layout/buscador.php'; ?>
      <a href="<?= BASE_URL ?>proveedor/crear" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Nuevo proveedor</a>
    </div>
  </div>
  <div class="card-body table-responsive p-0">
    <table class="table table-hover table-bordered mb-0">
      <thead><tr><th>#</th><th>Proveedor</th><th>RUC</th><th>Teléfono</th><th>Correo</th><th>Productos</th><th>Estado</th><th style="width:110px">Acciones</th></tr></thead>
      <tbody>
      <?php if (!$proveedores): ?>
        <tr><td colspan="8" class="text-center text-muted">Aún no hay proveedores.</td></tr>
      <?php endif; ?>
      <?php foreach ($proveedores as $p): ?>
        <tr>
          <td><?= (int) $p['id'] ?></td>
          <td><?= htmlspecialchars($p['nombre']) ?><br><small class="text-muted"><?= htmlspecialchars($p['direccion']) ?></small></td>
          <td><?= htmlspecialchars($p['ruc']) ?></td>
          <td><?= htmlspecialchars($p['telefono']) ?></td>
          <td><?= htmlspecialchars($p['email']) ?></td>
          <td><span class="badge badge-info"><?= (int) $p['total_productos'] ?></span></td>
          <td><?= $p['estado'] ? '<span class="badge badge-success">Activo</span>' : '<span class="badge badge-secondary">Inactivo</span>' ?></td>
          <td>
            <a href="<?= BASE_URL ?>proveedor/editar/<?= (int) $p['id'] ?>" class="btn btn-sm btn-info" title="Editar"><i class="fas fa-edit"></i></a>
            <?php if ($esAdmin): ?>
            <form action="<?= BASE_URL ?>proveedor/eliminar/<?= (int) $p['id'] ?>" method="post" class="d-inline"
                  onsubmit="return confirm('¿Seguro que quieres eliminar este proveedor?');">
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
