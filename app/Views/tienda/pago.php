<?php require APP_PATH . '/Views/layout/front_header.php'; ?>
<?php
$codigo = 'PED-' . str_pad((int) $pedido['id'], 5, '0', STR_PAD_LEFT);
$enRevision = $pedido['pago_estado'] === 'por_verificar';
?>

<section class="content pt-4">
  <div class="container">
    <h2 class="mb-3"><i class="fas fa-mobile-alt text-pink"></i> Paga con Yape</h2>

    <?php if (!empty($errores)): ?>
      <div class="alert alert-danger"><ul class="mb-0">
        <?php foreach ($errores as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
      </ul></div>
    <?php endif; ?>

    <?php if ($pedido['pago_estado'] === 'rechazado'): ?>
      <div class="alert alert-warning">No pudimos validar tu pago anterior. Revisa el número de operación y vuelve a enviarlo.</div>
    <?php elseif ($enRevision): ?>
      <div class="alert alert-info">Ya enviaste tu pago (operación <b><?= htmlspecialchars($pedido['pago_referencia']) ?></b>) y lo estamos verificando. Puedes corregirlo aquí abajo si te equivocaste.</div>
    <?php endif; ?>

    <div class="row">
      <div class="col-lg-5">
        <div class="card card-primary card-outline">
          <div class="card-header"><h3 class="card-title">1. Yapea el monto exacto</h3></div>
          <div class="card-body text-center">
            <p class="mb-0 text-muted">Pedido <b><?= $codigo ?></b></p>
            <h1 class="text-pink my-2">S/ <?= number_format($pedido['total'], 2) ?></h1>
            <?php if (YAPE_QR): ?>
              <img src="<?= BASE_URL . YAPE_QR ?>" alt="QR de Yape" class="img-fluid mb-2" style="max-width:220px">
              <p class="text-muted mb-1">Escanea el QR desde Yape, o yapea al número:</p>
            <?php else: ?>
              <p class="text-muted mb-1">Abre Yape y yapea al número:</p>
            <?php endif; ?>
            <h3 class="mb-0"><i class="fas fa-phone-alt"></i> <?= htmlspecialchars(YAPE_NUMERO) ?></h3>
            <p class="text-muted"><?= htmlspecialchars(YAPE_TITULAR) ?></p>
            <small class="text-muted">En el mensaje de Yape escribe <b><?= $codigo ?></b> para identificar tu pago.</small>
          </div>
        </div>
      </div>

      <div class="col-lg-7">
        <form action="<?= BASE_URL ?>tienda/enviarpago/<?= (int) $pedido['id'] ?>" method="post" enctype="multipart/form-data">
          <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
          <div class="card card-primary card-outline">
            <div class="card-header"><h3 class="card-title">2. Avísanos que ya pagaste</h3></div>
            <div class="card-body">
              <div class="form-group">
                <label for="referencia">Número de operación de Yape *</label>
                <input type="text" id="referencia" name="referencia" class="form-control" inputmode="numeric"
                       maxlength="20" required placeholder="Ej: 12345678"
                       value="<?= htmlspecialchars($_POST['referencia'] ?? ($pedido['pago_referencia'] ?? '')) ?>">
                <small class="text-muted">Aparece en el comprobante de Yape, después de pagar.</small>
              </div>
              <div class="form-group">
                <label for="comprobante">Captura del comprobante (opcional, recomendado)</label>
                <input type="file" id="comprobante" name="comprobante" class="form-control-file" accept="image/jpeg,image/png,image/webp">
                <small class="text-muted">JPG, PNG o WEBP, máximo 3 MB.</small>
              </div>
            </div>
            <div class="card-footer">
              <a href="<?= BASE_URL ?>tienda/gracias/<?= (int) $pedido['id'] ?>" class="btn btn-default">Pagaré después</a>
              <button type="submit" class="btn btn-primary float-right"><i class="fas fa-paper-plane"></i> Ya pagué, enviar</button>
            </div>
          </div>
        </form>
        <p class="small text-muted">Tu pedido se confirma cuando verificamos el pago en nuestra app de Yape. Este sitio no cobra automáticamente.</p>
      </div>
    </div>
  </div>
</section>

<?php require APP_PATH . '/Views/layout/front_footer.php'; ?>
