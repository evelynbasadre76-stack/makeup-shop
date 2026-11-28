<?php require APP_PATH . '/Views/layout/header.php'; ?>
<?php
$esEdicion = !empty($c['id']);
$accion = $esEdicion ? 'categoria/actualizar/' . (int) $c['id'] : 'categoria/guardar';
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
      <div class="form-group">
        <label for="nombre">Nombre de la categoría *</label>
        <input type="text" id="nombre" name="nombre" class="form-control" maxlength="80"
               value="<?= htmlspecialchars($c['nombre']) ?>" required>
      </div>
      <div class="form-check">
        <input type="checkbox" class="form-check-input" id="estado" name="estado" <?= !empty($c['estado']) ? 'checked' : '' ?>>
        <label class="form-check-label" for="estado">Categoría activa</label>
      </div>
    </div>
    <div class="card-footer">
      <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Guardar</button>
      <a href="<?= BASE_URL ?>categoria" class="btn btn-default">Cancelar</a>
    </div>
  </form>
</div>

<?php require APP_PATH . '/Views/layout/footer.php'; ?>
