<?php
/* Paginación de los listados. Variables: $pag, $rutaListado, $paramsUrl */
if ($pag['total'] > 0):
    // Arma el enlace de una página conservando la búsqueda y los filtros
    $enlace = function ($n) use ($rutaListado, $paramsUrl) {
        $p = array_filter($paramsUrl, function ($v) { return $v !== '' && $v !== null; });
        if ($n > 1) { $p['pagina'] = $n; }
        return BASE_URL . $rutaListado . ($p ? '?' . http_build_query($p) : '');
    };
    $desde = $pag['offset'] + 1;
    $hasta = min($pag['offset'] + $pag['porPagina'], $pag['total']);
    $ini   = max(1, $pag['pagina'] - 2);
    $fin   = min($pag['paginas'], $pag['pagina'] + 2);
?>
<div class="card-footer clearfix no-print">
  <span class="text-muted float-left">Mostrando <?= (int) $desde ?>-<?= (int) $hasta ?> de <?= (int) $pag['total'] ?></span>
  <?php if ($pag['paginas'] > 1): ?>
  <ul class="pagination pagination-sm m-0 float-right">
    <li class="page-item <?= $pag['pagina'] <= 1 ? 'disabled' : '' ?>">
      <a class="page-link" href="<?= htmlspecialchars($enlace(max(1, $pag['pagina'] - 1))) ?>">&laquo;</a>
    </li>
    <?php for ($i = $ini; $i <= $fin; $i++): ?>
      <li class="page-item <?= $i === $pag['pagina'] ? 'active' : '' ?>">
        <a class="page-link" href="<?= htmlspecialchars($enlace($i)) ?>"><?= (int) $i ?></a>
      </li>
    <?php endfor; ?>
    <li class="page-item <?= $pag['pagina'] >= $pag['paginas'] ? 'disabled' : '' ?>">
      <a class="page-link" href="<?= htmlspecialchars($enlace(min($pag['paginas'], $pag['pagina'] + 1))) ?>">&raquo;</a>
    </li>
  </ul>
  <?php endif; ?>
</div>
<?php endif; ?>
