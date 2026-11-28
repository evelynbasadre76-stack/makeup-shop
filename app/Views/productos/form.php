<?php require APP_PATH . '/Views/layout/header.php'; ?>
<?php
$esEdicion = !empty($p['id']);
$accion = $esEdicion ? 'producto/actualizar/' . (int) $p['id'] : 'producto/guardar';
?>

<?php if (!empty($errores)): ?>
  <div class="alert alert-danger">
    <ul class="mb-0">
      <?php foreach ($errores as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<div class="card card-primary">
  <form action="<?= BASE_URL . $accion ?>" method="post" enctype="multipart/form-data">
    <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
    <div class="card-body">
      <div class="row">
        <div class="col-md-6 form-group">
          <label for="nombre">Nombre del producto *</label>
          <input type="text" id="nombre" name="nombre" class="form-control" maxlength="120"
                 value="<?= htmlspecialchars($p['nombre']) ?>" required>
        </div>
        <div class="col-md-3 form-group">
          <label for="marca">Marca</label>
          <input type="text" id="marca" name="marca" class="form-control" maxlength="80"
                 value="<?= htmlspecialchars($p['marca']) ?>">
        </div>
        <div class="col-md-3 form-group">
          <label for="categoria_id">Categoría *</label>
          <select id="categoria_id" name="categoria_id" class="form-control" required>
            <option value="">-- Elige --</option>
            <?php foreach ($categorias as $c): ?>
              <option value="<?= (int) $c['id'] ?>" <?= (int) $p['categoria_id'] === (int) $c['id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($c['nombre']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="row">
        <div class="col-md-6 form-group">
          <label for="proveedor_id">Proveedor</label>
          <select id="proveedor_id" name="proveedor_id" class="form-control">
            <option value="">-- Sin proveedor --</option>
            <?php foreach ($proveedores as $pr): ?>
              <option value="<?= (int) $pr['id'] ?>" <?= (int) ($p['proveedor_id'] ?? 0) === (int) $pr['id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($pr['nombre']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="row">
        <div class="col-md-3 form-group">
          <label for="precio">Precio (S/) *</label>
          <input type="number" id="precio" name="precio" class="form-control" step="0.01" min="0"
                 value="<?= htmlspecialchars((string) $p['precio']) ?>" required>
        </div>
        <div class="col-md-3 form-group">
          <label for="stock">Stock *</label>
          <input type="number" id="stock" name="stock" class="form-control" step="1" min="0"
                 value="<?= htmlspecialchars((string) $p['stock']) ?>" required>
        </div>
        <div class="col-md-6 form-group">
          <label for="imagen">Foto del producto (JPG, PNG, WEBP; máx. 2 MB)</label>
          <input type="file" id="imagen" name="imagen" class="form-control-file" accept="image/*">
          <?php if ($esEdicion && $p['imagen']): ?>
            <div class="mt-2">
              <img src="<?= BASE_URL ?>assets/img/productos/<?= htmlspecialchars($p['imagen']) ?>" alt="" style="height:80px;border-radius:6px">
              <small class="text-muted d-block">Foto actual. Sube otra solo si quieres cambiarla.</small>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <div class="form-group">
        <label for="descripcion">Descripción</label>
        <textarea id="descripcion" name="descripcion" class="form-control" rows="3"><?= htmlspecialchars($p['descripcion'] ?? '') ?></textarea>
      </div>

      <div class="form-check">
        <input type="checkbox" class="form-check-input" id="estado" name="estado" <?= !empty($p['estado']) ? 'checked' : '' ?>>
        <label class="form-check-label" for="estado">Producto activo (visible en la tienda)</label>
      </div>
    </div>
    <div class="card-footer">
      <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Guardar</button>
      <a href="<?= BASE_URL ?>producto" class="btn btn-default">Cancelar</a>
    </div>
  </form>
</div>

<?php require APP_PATH . '/Views/layout/footer.php'; ?>
