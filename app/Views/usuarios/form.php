<?php require APP_PATH . '/Views/layout/header.php'; ?>
<?php
$esEdicion = !empty($u['id']);
$accion = $esEdicion ? 'usuario/actualizar/' . (int) $u['id'] : 'usuario/guardar';
?>

<?php if (!empty($errores)): ?>
  <div class="alert alert-danger"><ul class="mb-0">
    <?php foreach ($errores as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
  </ul></div>
<?php endif; ?>

<div class="card card-primary">
  <form action="<?= BASE_URL . $accion ?>" method="post" autocomplete="off">
    <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
    <div class="card-body">
      <div class="row">
        <div class="col-md-6 form-group">
          <label for="nombre">Nombre *</label>
          <input type="text" id="nombre" name="nombre" class="form-control" maxlength="100" required value="<?= htmlspecialchars($u['nombre']) ?>">
        </div>
        <div class="col-md-6 form-group">
          <label for="email">Correo (para iniciar sesión) *</label>
          <input type="email" id="email" name="email" class="form-control" maxlength="100" required value="<?= htmlspecialchars($u['email']) ?>">
        </div>
      </div>
      <div class="row">
        <div class="col-md-6 form-group">
          <label for="password"><?= $esEdicion ? 'Nueva contraseña (déjala vacía para no cambiarla)' : 'Contraseña * (mínimo 8 caracteres)' ?></label>
          <input type="password" id="password" name="password" class="form-control" autocomplete="new-password" <?= $esEdicion ? '' : 'required' ?>>
        </div>
        <div class="col-md-6 form-group">
          <label for="rol">Rol</label>
          <select id="rol" name="rol" class="form-control">
            <option value="vendedor" <?= $u['rol'] === 'vendedor' ? 'selected' : '' ?>>Vendedor (vende, no elimina ni ve reportes)</option>
            <option value="admin" <?= $u['rol'] === 'admin' ? 'selected' : '' ?>>Administrador (acceso total)</option>
          </select>
        </div>
      </div>
      <div class="form-check">
        <input type="checkbox" class="form-check-input" id="estado" name="estado" <?= !empty($u['estado']) ? 'checked' : '' ?>>
        <label class="form-check-label" for="estado">Usuario activo (puede iniciar sesión)</label>
      </div>
    </div>
    <div class="card-footer">
      <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Guardar</button>
      <a href="<?= BASE_URL ?>usuario" class="btn btn-default">Cancelar</a>
    </div>
  </form>
</div>

<?php require APP_PATH . '/Views/layout/footer.php'; ?>
