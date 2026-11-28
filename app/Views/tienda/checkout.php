<?php require APP_PATH . '/Views/layout/front_header.php'; ?>

<section class="content pt-4">
  <div class="container">
    <h2 class="mb-3"><i class="fas fa-clipboard-check text-pink"></i> Finalizar pedido</h2>

    <?php if (!empty($errores)): ?>
      <div class="alert alert-danger"><ul class="mb-0">
        <?php foreach ($errores as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
      </ul></div>
    <?php endif; ?>

    <div class="row">
      <div class="col-lg-7">
        <form action="<?= BASE_URL ?>tienda/confirmar" method="post">
          <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
          <div class="card card-primary card-outline">
            <div class="card-header"><h3 class="card-title">Tus datos</h3></div>
            <div class="card-body">
              <div class="form-group">
                <label for="nombre">Nombre completo *</label>
                <input type="text" id="nombre" name="nombre" class="form-control" maxlength="120" required
                       value="<?= htmlspecialchars($d['nombre']) ?>">
              </div>
              <div class="row">
                <div class="col-md-6 form-group">
                  <label for="documento">DNI o RUC (opcional)</label>
                  <input type="text" id="documento" name="documento" class="form-control" maxlength="11"
                         value="<?= htmlspecialchars($d['documento']) ?>">
                </div>
                <div class="col-md-6 form-group">
                  <label for="telefono">Teléfono / WhatsApp *</label>
                  <input type="text" id="telefono" name="telefono" class="form-control" maxlength="15" required
                         value="<?= htmlspecialchars($d['telefono']) ?>">
                </div>
              </div>
              <div class="form-group">
                <label for="email">Correo (opcional)</label>
                <input type="email" id="email" name="email" class="form-control" maxlength="100"
                       value="<?= htmlspecialchars($d['email']) ?>">
              </div>
              <div class="form-group">
                <label for="direccion">Dirección de entrega *</label>
                <input type="text" id="direccion" name="direccion" class="form-control" maxlength="200" required
                       value="<?= htmlspecialchars($d['direccion']) ?>">
              </div>
              <div class="form-group">
                <label for="notas">Notas del pedido (opcional)</label>
                <textarea id="notas" name="notas" class="form-control" rows="2" maxlength="255"><?= htmlspecialchars($d['notas']) ?></textarea>
              </div>
            </div>
          </div>

          <div class="card card-primary card-outline">
            <div class="card-header"><h3 class="card-title">Método de pago *</h3></div>
            <div class="card-body">
              <?php foreach ($metodos as $m): ?>
                <div class="custom-control custom-radio mb-2">
                  <input type="radio" class="custom-control-input" id="metodo<?= (int) $m['id'] ?>" name="metodo_pago_id"
                         value="<?= (int) $m['id'] ?>" <?= (int) $d['metodo_pago_id'] === (int) $m['id'] ? 'checked' : '' ?> required>
                  <label class="custom-control-label" for="metodo<?= (int) $m['id'] ?>">
                    <b><?= htmlspecialchars($m['nombre']) ?></b>
                    <small class="text-muted d-block"><?= htmlspecialchars($m['descripcion']) ?></small>
                  </label>
                </div>
              <?php endforeach; ?>
            </div>
            <div class="card-footer">
              <a href="<?= BASE_URL ?>tienda/carrito" class="btn btn-default"><i class="fas fa-arrow-left"></i> Volver al carrito</a>
              <button type="submit" class="btn btn-primary float-right"><i class="fas fa-check"></i> Confirmar pedido</button>
            </div>
          </div>
        </form>
      </div>

      <div class="col-lg-5">
        <div class="card">
          <div class="card-header"><h3 class="card-title">Resumen del pedido</h3></div>
          <div class="card-body p-0">
            <table class="table mb-0">
              <?php foreach ($lineas as $l): ?>
                <tr>
                  <td><?= htmlspecialchars($l['producto']['nombre']) ?> <small class="text-muted">x<?= (int) $l['cantidad'] ?></small></td>
                  <td class="text-right">S/ <?= number_format($l['subtotal'], 2) ?></td>
                </tr>
              <?php endforeach; ?>
              <tr><th>Total</th><th class="text-right">S/ <?= number_format($total, 2) ?></th></tr>
            </table>
          </div>
          <div class="card-footer small text-muted">No se cobra nada en esta página. Si eliges Yape, en el siguiente paso verás el monto, el número y el QR para pagar.</div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require APP_PATH . '/Views/layout/front_footer.php'; ?>
