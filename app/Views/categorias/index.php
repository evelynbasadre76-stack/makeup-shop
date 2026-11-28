<?php require APP_PATH . '/Views/layout/header.php'; ?>
<?php $esAdmin = ($_SESSION['user']['rol'] ?? '') === 'admin'; ?>

<div class="card">
  <div class="card-header">
    <h3 class="card-title">Lista de categorías</h3>
    <div class="card-tools">
      <?php require APP_PATH . '/Views/layout/buscador.php'; ?>
      <a href="<?= BASE_URL ?>categoria/crear" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Nueva categoría</a>
    </div>
  </div>
  <div class="card-body table-responsive p-0">
    <table class="table table-hover table-bordered mb-0">
      <thead><tr><th>#</th><th>Nombre</th><th>Productos</th><th>Estado</th><th style="width:110px">Acciones</th></tr></thead>
      <tbody>
      <?php foreach ($categorias as $c): ?>
        <tr>
          <td><?= (int) $c['id'] ?></td>
          <td><?= htmlspecialchars($c['nombre']) ?></td>
          <td><?= (int) $c['total_productos'] ?></td>
          <td><?= $c['estado'] ? '<span class="badge badge-success">Activa</span>' : '<span class="badge badge-secondary">Inactiva</span>' ?></td>
          <td>
            <a href="<?= BASE_URL ?>categoria/editar/<?= (int) $c['id'] ?>" class="btn btn-sm btn-info" title="Editar"><i class="fas fa-edit"></i></a>
            <?php if ($esAdmin): ?>
            <form action="<?= BASE_URL ?>categoria/eliminar/<?= (int) $c['id'] ?>" method="post" class="d-inline"
                  onsubmit="return confirm('¿Seguro que quieres eliminar esta categoría?');">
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
