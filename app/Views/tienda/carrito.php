<?php require APP_PATH . '/Views/layout/front_header.php'; ?>

<section class="content pt-4">
  <div class="container">
    <h2 class="mb-3"><i class="fas fa-shopping-cart text-pink"></i> Mi carrito</h2>

    <?php if (!$lineas): ?>
      <div class="alert alert-info">Tu carrito está vacío.</div>
      <a href="<?= BASE_URL ?>" class="btn btn-primary"><i class="fas fa-arrow-left"></i> Ver productos</a>
    <?php else: ?>
      <form action="<?= BASE_URL ?>tienda/actualizar" method="post">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
        <div class="card">
          <div class="card-body table-responsive p-0">
            <table class="table mb-0">
              <thead><tr><th>Producto</th><th class="text-right">Precio</th><th style="width:120px">Cantidad</th>
                         <th class="text-right">Subtotal</th><th style="width:60px"></th></tr></thead>
              <tbody>
              <?php foreach ($lineas as $l): $p = $l['producto']; ?>
                <tr>
                  <td><b><?= htmlspecialchars($p['nombre']) ?></b><br><small class="text-muted"><?= htmlspecialchars($p['marca']) ?></small></td>
                  <td class="text-right">S/ <?= number_format($p['precio'], 2) ?></td>
                  <td><input type="number" name="cantidad[<?= (int) $p['id'] ?>]" value="<?= (int) $l['cantidad'] ?>"
                             min="0" max="<?= (int) $p['stock'] ?>" class="form-control form-control-sm"></td>
                  <td class="text-right">S/ <?= number_format($l['subtotal'], 2) ?></td>
                  <td><button type="submit" formaction="<?= BASE_URL ?>tienda/quitar/<?= (int) $p['id'] ?>"
                              class="btn btn-sm btn-danger" title="Quitar"><i class="fas fa-times"></i></button></td>
                </tr>
              <?php endforeach; ?>
              </tbody>
              <tfoot>
                <tr><th colspan="3" class="text-right">TOTAL</th><th class="text-right">S/ <?= number_format($total, 2) ?></th><th></th></tr>
              </tfoot>
            </table>
          </div>
          <div class="card-footer">
            <a href="<?= BASE_URL ?>" class="btn btn-default"><i class="fas fa-arrow-left"></i> Seguir comprando</a>
            <button type="submit" class="btn btn-secondary"><i class="fas fa-sync"></i> Actualizar cantidades</button>
            <button type="submit" formaction="<?= BASE_URL ?>tienda/vaciar" class="btn btn-outline-danger"
                    onclick="return confirm('¿Vaciar todo el carrito?');"><i class="fas fa-trash"></i> Vaciar</button>
            <a href="<?= BASE_URL ?>tienda/checkout" class="btn btn-primary float-right">Finalizar pedido <i class="fas fa-arrow-right"></i></a>
          </div>
        </div>
      </form>
    <?php endif; ?>
  </div>
</section>

<?php require APP_PATH . '/Views/layout/front_footer.php'; ?>
