<?php require APP_PATH . '/Views/layout/header.php'; ?>
<?php
$esEdicion = !empty($pr['id']);
$accion = $esEdicion ? 'proveedor/actualizar/' . (int) $pr['id'] : 'proveedor/guardar';
?>

<?php if (!empty($errores)): ?>
  <div class="alert alert-danger"><ul class="mb-0">
    <?php foreach ($errores as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
  </ul></div>
<?php endif; ?>

<div class="card card-primary">
  <form action="<?= BASE_URL . $accion ?>" method="post">
    <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
    <div class="card-body">
      <div class="row">
        <div class="col-md-8 form-group">
          <label for="nombre">Nombre o razón social *</label>
          <input type="text" id="nombre" name="nombre" class="form-control" maxlength="120" required value="<?= htmlspecialchars($pr['nombre']) ?>">
        </div>
        <div class="col-md-4 form-group">
          <label for="ruc">RUC</label>
          <input type="text" id="ruc" name="ruc" class="form-control" maxlength="11" value="<?= htmlspecialchars($pr['ruc']) ?>">
        </div>
      </div>
      <div class="row">
        <div class="col-md-4 form-group">
          <label for="telefono">Teléfono</label>
          <input type="text" id="telefono" name="telefono" class="form-control" maxlength="20" value="<?= htmlspecialchars($pr['telefono']) ?>">
        </div>
        <div class="col-md-8 form-group">
          <label for="email">Correo electrónico</label>
          <input type="email" id="email" name="email" class="form-control" maxlength="100" value="<?= htmlspecialchars($pr['email']) ?>">
        </div>
      </div>
      <div class="form-group">
        <label for="direccion">Dirección</label>
        <input type="text" id="direccion" name="direccion" class="form-control" maxlength="200" value="<?= htmlspecialchars($pr['direccion']) ?>">
      </div>
      <div class="form-check">
        <input type="checkbox" class="form-check-input" id="estado" name="estado" <?= !empty($pr['estado']) ? 'checked' : '' ?>>
        <label class="form-check-label" for="estado">Proveedor activo</label>
      </div>
    </div>
    <div class="card-footer">
      <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Guardar</button>
      <a href="<?= BASE_URL ?>proveedor" class="btn btn-default">Cancelar</a>
    </div>
  </form>
</div>

<?php require APP_PATH . '/Views/layout/footer.php'; ?>
