<?php require APP_PATH . '/Views/layout/front_header.php'; ?>

<div class="hero text-center">
  <div class="container">
    <h1 class="display-4"><i class="fas fa-spa"></i> <?= APP_NAME ?></h1>
    <p class="lead mb-0">Labiales, bases, sombras y cuidado de la piel. Encuentra tu look ideal.</p>
  </div>
</div>

<section class="content pt-4">
  <div class="container">
    <h3 class="mb-3">Nuestros productos</h3>
    <div class="row">
      <?php if (!$productos): ?>
        <div class="col-12"><div class="alert alert-info">Aún no hay productos disponibles.</div></div>
      <?php endif; ?>

      <?php foreach ($productos as $p): ?>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3 d-flex">
          <div class="card w-100">
            <?php if ($p['imagen']): ?>
              <img src="<?= BASE_URL ?>assets/img/productos/<?= htmlspecialchars($p['imagen']) ?>" alt="<?= htmlspecialchars($p['nombre']) ?>" class="card-img-top" style="height:160px;object-fit:cover">
            <?php else: ?>
              <div class="producto-img"><i class="fas fa-spa"></i></div>
            <?php endif; ?>
            <div class="card-body">
              <span class="badge badge-pink bg-pink text-white mb-2"><?= htmlspecialchars($p['categoria']) ?></span>
              <h5 class="card-title mb-1"><?= htmlspecialchars($p['nombre']) ?></h5>
              <p class="text-muted mb-1"><?= htmlspecialchars($p['marca']) ?></p>
              <?php if ($p['descripcion']): ?>
                <p class="small text-muted mb-2"><?= htmlspecialchars($p['descripcion']) ?></p>
              <?php endif; ?>
              <h4 class="text-success mb-0">S/ <?= number_format($p['precio'], 2) ?></h4>
            </div>
            <div class="card-footer">
              <small class="text-muted d-block mb-2">
                <?= (int) $p['stock'] <= 5 ? '<span class="text-danger">¡Últimas ' . (int) $p['stock'] . ' unidades!</span>' : 'Stock: ' . (int) $p['stock'] ?>
              </small>
              <form action="<?= BASE_URL ?>tienda/agregar" method="post">
                <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
                <input type="hidden" name="producto_id" value="<?= (int) $p['id'] ?>">
                <input type="hidden" name="cantidad" value="1">
                <button type="submit" class="btn btn-primary btn-block btn-sm"><i class="fas fa-cart-plus"></i> Agregar al carrito</button>
              </form>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require APP_PATH . '/Views/layout/front_footer.php'; ?>
