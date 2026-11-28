<?php
$base = ADMINLTE_LOCAL ? BASE_URL . 'assets/adminlte/' : null;
$enCarrito = array_sum($_SESSION['carrito'] ?? []);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($titulo ?? APP_NAME) ?> | <?= APP_NAME ?></title>
  <?php if ($base): ?>
    <link rel="stylesheet" href="<?= $base ?>plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="<?= $base ?>dist/css/adminlte.min.css">
  <?php else: ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
  <?php endif; ?>
  <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/tema-rosa.css?v=<?= filemtime(PUBLIC_PATH . '/assets/css/tema-rosa.css') ?>">
  <style>
    .hero { background: linear-gradient(135deg, #d63384, #fd7e14); color: #fff; padding: 3.5rem 0; }
    .producto-img { height: 160px; display: flex; align-items: center; justify-content: center;
                    background: #f8e8f0; color: #d63384; font-size: 3rem; }
  </style>
</head>
<body class="layout-top-nav">
<div class="wrapper">
  <nav class="main-header navbar navbar-expand-md navbar-light navbar-white">
    <div class="container">
      <a href="<?= BASE_URL ?>" class="navbar-brand"><i class="fas fa-spa text-pink"></i> <b><?= APP_NAME ?></b></a>
      <ul class="navbar-nav ml-auto">
        <li class="nav-item"><a href="<?= BASE_URL ?>" class="nav-link">Catálogo</a></li>
        <li class="nav-item">
          <a href="<?= BASE_URL ?>tienda/carrito" class="nav-link">
            <i class="fas fa-shopping-cart"></i> Carrito
            <?php if ($enCarrito > 0): ?><span class="badge badge-pink bg-pink text-white"><?= (int) $enCarrito ?></span><?php endif; ?>
          </a>
        </li>
        <li class="nav-item"><a href="<?= BASE_URL ?>auth/login" class="nav-link"><i class="fas fa-user-lock"></i> Panel administrador</a></li>
      </ul>
    </div>
  </nav>
  <div class="content-wrapper">
    <?php if (!empty($_SESSION['flash'])): $f = $_SESSION['flash']; unset($_SESSION['flash']); ?>
      <div class="container pt-3">
        <div class="alert alert-<?= htmlspecialchars($f['tipo']) ?> alert-dismissible mb-0">
          <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
          <?= htmlspecialchars($f['msg']) ?>
        </div>
      </div>
    <?php endif; ?>
