<?php require APP_PATH . '/Views/layout/header.php'; ?>
<?php
$esEdicion = !empty($c['id']);
$accion = $esEdicion ? 'cliente/actualizar/' . (int) $c['id'] : 'cliente/guardar';
?>

<?php if (!empty($errores)): ?>
  <div class="alert alert-danger">
    <ul class="mb-0">
      <?php foreach ($errores as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<div class="card card-primary">
  <form action="<?= BASE_URL . $accion ?>" method="post">
    <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
    <div class="card-body">
      <div class="row">
        <div class="col-md-6 form-group">
          <label for="nombre">Nombre completo *</label>
          <input type="text" id="nombre" name="nombre" class="form-control" maxlength="120"
                 value="<?= htmlspecialchars($c['nombre']) ?>" required>
        </div>
        <div class="col-md-6 form-group">
          <label for="documento">Documento (DNI o RUC)</label>
          <input type="text" id="documento" name="documento" class="form-control" maxlength="11"
                 value="<?= htmlspecialchars($c['documento']) ?>">
        </div>
      </div>
      <div class="row">
        <div class="col-md-6 form-group">
          <label for="telefono">Teléfono</label>
          <input type="text" id="telefono" name="telefono" class="form-control" maxlength="15"
                 value="<?= htmlspecialchars($c['telefono']) ?>">
        </div>
        <div class="col-md-6 form-group">
          <label for="email">Correo electrónico</label>
          <input type="email" id="email" name="email" class="form-control" maxlength="100"
                 value="<?= htmlspecialchars($c['email']) ?>">
        </div>
      </div>
      <div class="form-group">
        <label for="direccion">Dirección</label>
        <input type="text" id="direccion" name="direccion" class="form-control" maxlength="200"
               value="<?= htmlspecialchars($c['direccion'] ?? '') ?>">
      </div>
    </div>
    <div class="card-footer">
      <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Guardar</button>
      <a href="<?= BASE_URL ?>cliente" class="btn btn-default">Cancelar</a>
    </div>
  </form>
</div>

<?php require APP_PATH . '/Views/layout/footer.php'; ?>
