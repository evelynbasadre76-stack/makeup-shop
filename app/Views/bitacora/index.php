<?php require APP_PATH . '/Views/layout/header.php'; ?>

<div class="card">
  <div class="card-header"><h3 class="card-title">Últimas 200 acciones registradas</h3></div>
  <div class="card-body table-responsive p-0">
    <table class="table table-sm table-striped mb-0">
      <thead><tr><th>Fecha</th><th>Usuario</th><th>Acción</th><th>Detalle</th><th>IP</th></tr></thead>
      <tbody>
      <?php foreach ($registros as $r): ?>
        <tr>
          <td><?= date('d/m/Y H:i:s', strtotime($r['fecha'])) ?></td>
          <td><?= htmlspecialchars($r['usuario']) ?></td>
          <td><span class="badge badge-info"><?= htmlspecialchars($r['accion']) ?></span></td>
          <td><?= htmlspecialchars($r['detalle']) ?></td>
          <td><?= htmlspecialchars($r['ip']) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require APP_PATH . '/Views/layout/footer.php'; ?>
