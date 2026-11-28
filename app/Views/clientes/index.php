<?php require APP_PATH . '/Views/layout/header.php'; ?>
<?php $esAdmin = ($_SESSION['user']['rol'] ?? '') === 'admin'; ?>

<div class="card">
  <div class="card-header">
    <h3 class="card-title">Lista de clientes</h3>
    <div class="card-tools">
      <?php require APP_PATH . '/Views/layout/buscador.php'; ?>
      <a href="<?= BASE_URL ?>cliente/crear" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Nuevo cliente</a>
    </div>
  </div>
  <div class="card-body table-responsive p-0">
    <table class="table table-hover table-bordered mb-0">
      <thead><tr><th>#</th><th>Nombre</th><th>Documento</th><th>Teléfono</th><th>Correo</th><th>Dirección</th><th>Compras</th><th style="width:110px">Acciones</th></tr></thead>
      <tbody>
      <?php if (!$clientes): ?>
        <tr><td colspan="8" class="text-center text-muted">Aún no hay clientes.</td></tr>
      <?php endif; ?>
      <?php foreach ($clientes as $c): ?>
        <tr>
          <td><?= (int) $c['id'] ?></td>
          <td><?= htmlspecialchars($c['nombre']) ?></td>
          <td><?= htmlspecialchars($c['documento']) ?></td>
          <td><?= htmlspecialchars($c['telefono']) ?></td>
          <td><?= htmlspecialchars($c['email']) ?></td>
          <td><?= htmlspecialchars($c['direccion'] ?? '') ?></td>
          <td><span class="badge badge-info"><?= (int) $c['total_ventas'] ?></span></td>
          <td>
            <a href="<?= BASE_URL ?>cliente/editar/<?= (int) $c['id'] ?>" class="btn btn-sm btn-info" title="Editar"><i class="fas fa-edit"></i></a>
            <?php if ($esAdmin): ?>
            <form action="<?= BASE_URL ?>cliente/eliminar/<?= (int) $c['id'] ?>" method="post" class="d-inline"
                  onsubmit="return confirm('¿Seguro que quieres eliminar este cliente?');">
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
