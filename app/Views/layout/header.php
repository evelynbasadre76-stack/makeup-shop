<?php
$base = ADMINLTE_LOCAL ? BASE_URL . 'assets/adminlte/' : null;
$menu = $menu ?? '';
$esAdmin = ($_SESSION['user']['rol'] ?? '') === 'admin';

// Dibuja una opción del menú lateral y marca la activa
$item = function ($url, $icono, $texto, $clave) use ($menu) {
    $activo = $menu === $clave ? 'active' : '';
    echo '<li class="nav-item"><a href="' . BASE_URL . $url . '" class="nav-link ' . $activo . '">'
       . '<i class="nav-icon fas ' . $icono . '"></i><p>' . $texto . '</p></a></li>';
};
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
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

  <!-- Barra superior -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light no-print">
    <ul class="navbar-nav">
      <li class="nav-item"><a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a></li>
      <li class="nav-item d-none d-sm-inline-block"><a href="<?= BASE_URL ?>" class="nav-link" target="_blank">Ver tienda</a></li>
    </ul>
    <ul class="navbar-nav ml-auto">
      <li class="nav-item"><span class="nav-link"><i class="far fa-user"></i>
        <?= htmlspecialchars($_SESSION['user']['nombre'] ?? '') ?>
        <small>(<?= htmlspecialchars($_SESSION['user']['rol'] ?? '') ?>)</small></span></li>
      <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>auth/logout"><i class="fas fa-sign-out-alt"></i> Salir</a></li>
    </ul>
  </nav>

  <!-- Menú lateral -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4 no-print">
    <a href="<?= BASE_URL ?>dashboard" class="brand-link">
      <i class="fas fa-spa brand-image" style="margin-left:.8rem;opacity:.8"></i>
      <span class="brand-text font-weight-light"><?= APP_NAME ?></span>
    </a>
    <div class="sidebar">
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
          <?php $item('dashboard', 'fa-tachometer-alt', 'Dashboard', 'dashboard'); ?>

          <li class="nav-header">VENTAS</li>
          <?php $item('venta/nueva', 'fa-cart-plus', 'Nueva venta', 'venta_nueva'); ?>
          <?php $item('venta', 'fa-receipt', 'Historial de ventas', 'ventas'); ?>
          <?php $item('pedido', 'fa-clipboard-list', 'Pedidos online', 'pedidos'); ?>

          <li class="nav-header">INVENTARIO</li>
          <?php $item('producto', 'fa-box', 'Productos', 'productos'); ?>
          <?php $item('categoria', 'fa-tags', 'Categorías', 'categorias'); ?>
          <?php $item('proveedor', 'fa-truck', 'Proveedores', 'proveedores'); ?>

          <li class="nav-header">CLIENTES</li>
          <?php $item('cliente', 'fa-users', 'Clientes', 'clientes'); ?>

          <?php if ($esAdmin): ?>
          <li class="nav-header">REPORTES</li>
          <?php $item('reporte/ventas', 'fa-chart-line', 'Reporte de ventas', 'rep_ventas'); ?>
          <?php $item('reporte/productos', 'fa-trophy', 'Productos más vendidos', 'rep_productos'); ?>
          <?php $item('reporte/clientes', 'fa-crown', 'Mejores clientes', 'rep_clientes'); ?>
          <?php $item('reporte/kardex', 'fa-exchange-alt', 'Kardex de stock', 'kardex'); ?>

          <li class="nav-header">ADMINISTRACIÓN</li>
          <?php $item('usuario', 'fa-user-cog', 'Usuarios', 'usuarios'); ?>
          <?php $item('metodopago', 'fa-credit-card', 'Métodos de pago', 'metodos'); ?>
          <?php $item('bitacora', 'fa-history', 'Bitácora', 'bitacora'); ?>
          <?php endif; ?>
        </ul>
      </nav>
    </div>
  </aside>

  <!-- Contenido -->
  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid"><h1><?= htmlspecialchars($titulo ?? '') ?></h1></div>
    </section>
    <section class="content"><div class="container-fluid">
    <?php if (!empty($_SESSION['flash'])): $f = $_SESSION['flash']; unset($_SESSION['flash']); ?>
      <div class="alert alert-<?= htmlspecialchars($f['tipo']) ?> alert-dismissible no-print">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
        <?= htmlspecialchars($f['msg']) ?>
      </div>
    <?php endif; ?>
