<?php require APP_PATH . '/Views/layout/front_header.php'; ?>

<section class="content pt-4">
  <div class="container">
    <div class="card card-primary card-outline">
      <div class="card-body text-center">
        <i class="fas fa-check-circle text-success" style="font-size:4rem"></i>
        <h2 class="mt-3">¡Gracias por tu pedido, <?= htmlspecialchars($pedido['cliente']) ?>!</h2>
        <p class="lead mb-1">Tu número de pedido es <b>PED-<?= str_pad((int) $pedido['id'], 5, '0', STR_PAD_LEFT) ?></b></p>
        <?php if ($pedido['pago_estado'] === 'por_verificar'): ?>
          <p class="text-muted">Recibimos tu pago con Yape (operación <b><?= htmlspecialchars($pedido['pago_referencia']) ?></b>). Lo estamos verificando y te contactaremos al <b><?= htmlspecialchars($pedido['telefono']) ?></b>.</p>
        <?php elseif ($pedido['pago_estado'] === 'verificado'): ?>
          <p class="text-success"><i class="fas fa-check"></i> Pago con Yape verificado.</p>
        <?php elseif ($pedido['pago_estado'] === 'pendiente' || $pedido['pago_estado'] === 'rechazado'): ?>
          <p class="text-muted">Tu pedido está reservado, pero falta tu pago con Yape.</p>
          <a href="<?= BASE_URL ?>tienda/pago/<?= (int) $pedido['id'] ?>" class="btn btn-lg btn-pink bg-pink text-white"><i class="fas fa-mobile-alt"></i> Pagar con Yape</a>
        <?php else: ?>
          <p class="text-muted">Te contactaremos al <b><?= htmlspecialchars($pedido['telefono']) ?></b> para coordinar la entrega y el pago.</p>
        <?php endif; ?>
      </div>
    </div>

    <div class="card">
      <div class="card-header"><h3 class="card-title">Detalle de tu pedido</h3></div>
      <div class="card-body">
        <p class="mb-1"><b>Dirección de entrega:</b> <?= htmlspecialchars($pedido['direccion_entrega']) ?></p>
        <p class="mb-3"><b>Método de pago:</b> <?= htmlspecialchars($pedido['metodo']) ?>
          <small class="text-muted">&mdash; <?= htmlspecialchars($pedido['metodo_desc']) ?></small></p>
        <table class="table table-bordered mb-0">
          <thead><tr><th>Producto</th><th class="text-right">Precio</th><th class="text-center">Cantidad</th><th class="text-right">Subtotal</th></tr></thead>
          <tbody>
          <?php foreach ($detalle as $d): ?>
            <tr>
              <td><?= htmlspecialchars($d['nombre']) ?></td>
              <td class="text-right">S/ <?= number_format($d['precio_unitario'], 2) ?></td>
              <td class="text-center"><?= (int) $d['cantidad'] ?></td>
              <td class="text-right">S/ <?= number_format($d['subtotal'], 2) ?></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
          <tfoot><tr><th colspan="3" class="text-right">TOTAL</th><th class="text-right">S/ <?= number_format($pedido['total'], 2) ?></th></tr></tfoot>
        </table>
      </div>
      <div class="card-footer">
        <a href="<?= BASE_URL ?>" class="btn btn-primary"><i class="fas fa-arrow-left"></i> Volver a la tienda</a>
        <button type="button" class="btn btn-secondary float-right" onclick="window.print()"><i class="fas fa-print"></i> Imprimir</button>
      </div>
    </div>
  </div>
</section>

<?php require APP_PATH . '/Views/layout/front_footer.php'; ?>
