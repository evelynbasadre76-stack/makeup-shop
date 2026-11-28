<?php require APP_PATH . '/Views/layout/header.php'; ?>

<div class="card">
  <div class="card-header">
    <h3 class="card-title">Usuarios del sistema</h3>
    <div class="card-tools">
      <a href="<?= BASE_URL ?>usuario/crear" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Nuevo usuario</a>
    </div>
  </div>
  <div class="card-body table-responsive p-0">
    <table class="table table-hover table-bordered mb-0">
      <thead><tr><th>#</th><th>Nombre</th><th>Correo</th><th>Rol</th><th>Estado</th><th>Creado</th><th style="width:80px">Editar</th></tr></thead>
      <tbody>
      <?php foreach ($usuarios as $u): ?>
        <tr>
          <td><?= (int) $u['id'] ?></td>
          <td><?= htmlspecialchars($u['nombre']) ?></td>
          <td><?= htmlspecialchars($u['email']) ?></td>
          <td><?= $u['rol'] === 'admin' ? '<span class="badge badge-primary">Administrador</span>' : '<span class="badge badge-secondary">Vendedor</span>' ?></td>
          <td><?= $u['estado'] ? '<span class="badge badge-success">Activo</span>' : '<span class="badge badge-secondary">Inactivo</span>' ?></td>
          <td><?= $u['creado_en'] ? date('d/m/Y', strtotime($u['creado_en'])) : '' ?></td>
          <td><a href="<?= BASE_URL ?>usuario/editar/<?= (int) $u['id'] ?>" class="btn btn-sm btn-info"><i class="fas fa-edit"></i></a></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require APP_PATH . '/Views/layout/footer.php'; ?>
