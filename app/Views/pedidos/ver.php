<?php require APP_PATH . '/Views/layout/header.php'; ?>
<?php
$etiquetas = ['pendiente' => 'warning', 'confirmado' => 'info', 'entregado' => 'success', 'cancelado' => 'danger'];
$pagoTxt = ['pendiente' => ['Esperando pago', 'secondary'], 'por_verificar' => ['Por verificar', 'warning'],
            'verificado' => ['Pago verificado', 'success'], 'rechazado' => ['Pago rechazado', 'danger']];
$esYape = $pedido['pago_estado'] !== 'no_aplica';
$pagoPorRevisar = in_array($pedido['pago_estado'], ['pendiente', 'por_verificar', 'rechazado'], true);
?>

<div class="row">
  <div class="col-md-5">
    <div class="card card-primary card-outline">
      <div class="card-header">
        <h3 class="card-title">Datos del pedido</h3>
        <div class="card-tools"><span class="badge badge-<?= $etiquetas[$pedido['estado']] ?>"><?= ucfirst($pedido['estado']) ?></span></div>
      </div>
      <div class="card-body">
        <p class="mb-1"><b>Fecha:</b> <?= date('d/m/Y H:i', strtotime($pedido['fecha'])) ?></p>
        <p class="mb-1"><b>Cliente:</b> <?= htmlspecialchars($pedido['cliente']) ?></p>
        <p class="mb-1"><b>Documento:</b> <?= htmlspecialchars($pedido['documento'] ?: '—') ?></p>
        <p class="mb-1"><b>Teléfono:</b> <?= htmlspecialchars($pedido['telefono']) ?></p>
        <p class="mb-1"><b>Correo:</b> <?= htmlspecialchars($pedido['email'] ?: '—') ?></p>
        <p class="mb-1"><b>Dirección de entrega:</b> <?= htmlspecialchars($pedido['direccion_entrega']) ?></p>
        <p class="mb-1"><b>Método de pago:</b> <?= htmlspecialchars($pedido['metodo']) ?>
          <?php if ($esYape): ?><span class="badge badge-<?= $pagoTxt[$pedido['pago_estado']][1] ?>"><?= $pagoTxt[$pedido['pago_estado']][0] ?></span><?php endif; ?></p>
        <?php if ($esYape && $pedido['pago_referencia']): ?>
          <p class="mb-1"><b>N° de operación Yape:</b> <?= htmlspecialchars($pedido['pago_referencia']) ?></p>
        <?php endif; ?>
        <?php if ($esYape && $pedido['pago_comprobante']): ?>
          <p class="mb-1"><b>Comprobante:</b><br>
            <a href="<?= BASE_URL ?>assets/img/comprobantes/<?= htmlspecialchars($pedido['pago_comprobante']) ?>" target="_blank">
              <img src="<?= BASE_URL ?>assets/img/comprobantes/<?= htmlspecialchars($pedido['pago_comprobante']) ?>" alt="Comprobante Yape" class="img-thumbnail" style="max-height:220px"></a></p>
        <?php endif; ?>
        <?php if ($pedido['notas']): ?><p class="mb-1"><b>Notas:</b> <?= htmlspecialchars($pedido['notas']) ?></p><?php endif; ?>
        <?php if ($pedido['venta_id']): ?>
          <p class="mb-0"><b>Venta generada:</b>
            <a href="<?= BASE_URL ?>venta/ver/<?= (int) $pedido['venta_id'] ?>">N° <?= str_pad((int) $pedido['venta_id'], 5, '0', STR_PAD_LEFT) ?></a></p>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="col-md-7">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Productos del pedido</h3></div>
      <div class="card-body p-0">
        <table class="table mb-0">
          <thead><tr><th>Producto</th><th class="text-right">Precio</th><th class="text-center">Cant.</th><th class="text-right">Subtotal</th></tr></thead>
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
      <div class="card-footer no-print">
        <a href="<?= BASE_URL ?>pedido" class="btn btn-default"><i class="fas fa-arrow-left"></i> Volver</a>

        <?php if ($pedido['estado'] === 'pendiente' && $esYape && $pagoPorRevisar): ?>
          <div class="alert alert-warning mt-3 mb-2">
            Revisa en tu app de Yape que llegaron <b>S/ <?= number_format($pedido['total'], 2) ?></b>
            <?= $pedido['pago_referencia'] ? '(operación ' . htmlspecialchars($pedido['pago_referencia']) . ')' : '' ?> antes de verificar.
          </div>
          <form action="<?= BASE_URL ?>pedido/verificarpago/<?= (int) $pedido['id'] ?>" method="post" class="d-inline"
                onsubmit="return confirm('¿Ya viste el pago en tu app de Yape?');">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
            <button type="submit" class="btn btn-success"><i class="fas fa-mobile-alt"></i> Verificar pago Yape</button>
          </form>
          <?php if ($pedido['pago_estado'] !== 'rechazado'): ?>
          <form action="<?= BASE_URL ?>pedido/rechazarpago/<?= (int) $pedido['id'] ?>" method="post" class="d-inline"
                onsubmit="return confirm('¿Rechazar el pago? El cliente podrá volver a enviarlo.');">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
            <button type="submit" class="btn btn-outline-warning"><i class="fas fa-ban"></i> Rechazar pago</button>
          </form>
          <?php endif; ?>
          <form action="<?= BASE_URL ?>pedido/cancelar/<?= (int) $pedido['id'] ?>" method="post" class="d-inline"
                onsubmit="return confirm('¿Cancelar este pedido?');">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
            <button type="submit" class="btn btn-outline-danger"><i class="fas fa-times"></i> Cancelar pedido</button>
          </form>
        <?php elseif ($pedido['estado'] === 'pendiente'): ?>
          <form action="<?= BASE_URL ?>pedido/confirmar/<?= (int) $pedido['id'] ?>" method="post" class="d-inline"
                onsubmit="return confirm('¿Confirmar el pedido? Se creará la venta y se descontará el stock.');">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
            <button type="submit" class="btn btn-success"><i class="fas fa-check"></i> Confirmar (crear venta)</button>
          </form>
          <form action="<?= BASE_URL ?>pedido/cancelar/<?= (int) $pedido['id'] ?>" method="post" class="d-inline"
                onsubmit="return confirm('¿Cancelar este pedido?');">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
            <button type="submit" class="btn btn-outline-danger"><i class="fas fa-times"></i> Cancelar pedido</button>
          </form>
        <?php elseif ($pedido['estado'] === 'confirmado'): ?>
          <form action="<?= BASE_URL ?>pedido/entregar/<?= (int) $pedido['id'] ?>" method="post" class="d-inline">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
            <button type="submit" class="btn btn-primary"><i class="fas fa-truck"></i> Marcar como entregado</button>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php require APP_PATH . '/Views/layout/footer.php'; ?>
