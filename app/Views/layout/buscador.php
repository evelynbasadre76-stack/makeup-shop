<?php /* Formulario de búsqueda de los listados. Variables: $q, $rutaListado (y $estado si existe) */ ?>
<form method="get" action="<?= BASE_URL . htmlspecialchars($rutaListado) ?>" class="d-inline-block mr-2 no-print">
  <?php if (!empty($estado)): ?>
    <input type="hidden" name="estado" value="<?= htmlspecialchars($estado) ?>">
  <?php endif; ?>
  <div class="input-group input-group-sm">
    <input type="search" name="q" class="form-control" style="width:170px" placeholder="Buscar..." maxlength="60"
           value="<?= htmlspecialchars($q) ?>">
    <div class="input-group-append">
      <button type="submit" class="btn btn-default" title="Buscar"><i class="fas fa-search"></i></button>
      <?php if ($q !== ''): ?>
        <a href="<?= BASE_URL . htmlspecialchars($rutaListado) ?><?= !empty($estado) ? '?estado=' . urlencode($estado) : '' ?>"
           class="btn btn-default" title="Limpiar búsqueda"><i class="fas fa-times"></i></a>
      <?php endif; ?>
    </div>
  </div>
</form>
