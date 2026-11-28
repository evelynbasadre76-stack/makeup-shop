<?php require APP_PATH . '/Views/layout/header.php'; ?>

<div class="card">
  <div class="card-header">
    <h3 class="card-title">Métodos de pago</h3>
    <div class="card-tools">
      <a href="<?= BASE_URL ?>metodopago/crear" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Nuevo método</a>
    </div>
  </div>
  <div class="card-body table-responsive p-0">
    <table class="table table-hover table-bordered mb-0">
      <thead><tr><th>#</th><th>Método</th><th>Descripción</th><th>Ventas</th><th>Estado</th><th style="width:80px">Editar</th></tr></thead>
      <tbody>
      <?php foreach ($metodos as $m): ?>
        <tr>
          <td><?= (int) $m['id'] ?></td>
          <td><b><?= htmlspecialchars($m['nombre']) ?></b></td>
          <td><?= htmlspecialchars($m['descripcion']) ?></td>
          <td><span class="badge badge-info"><?= (int) $m['total_ventas'] ?></span></td>
          <td><?= $m['estado'] ? '<span class="badge badge-success">Activo</span>' : '<span class="badge badge-secondary">Inactivo</span>' ?></td>
          <td><a href="<?= BASE_URL ?>metodopago/editar/<?= (int) $m['id'] ?>" class="btn btn-sm btn-info"><i class="fas fa-edit"></i></a></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <div class="card-footer small text-muted">Los métodos inactivos no aparecen al vender ni en la tienda. No se eliminan para conservar el historial de ventas.</div>
</div>

<?php require APP_PATH . '/Views/layout/footer.php'; ?>
