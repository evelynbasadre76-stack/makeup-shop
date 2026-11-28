<?php $base = ADMINLTE_LOCAL ? BASE_URL . 'assets/adminlte/' : null; ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Iniciar sesión | <?= APP_NAME ?></title>
  <?php if ($base): ?>
    <link rel="stylesheet" href="<?= $base ?>plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="<?= $base ?>dist/css/adminlte.min.css">
  <?php else: ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
  <?php endif; ?>
  <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/tema-rosa.css?v=<?= filemtime(PUBLIC_PATH . '/assets/css/tema-rosa.css') ?>">
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <div class="card card-outline card-primary">
    <div class="card-header text-center"><a href="<?= BASE_URL ?>" class="h1"><i class="fas fa-spa"></i> <b><?= APP_NAME ?></b></a></div>
    <div class="card-body">
      <p class="login-box-msg">Inicia sesión para entrar al panel</p>

      <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form action="<?= BASE_URL ?>auth/entrar" method="post">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
        <div class="input-group mb-3">
          <input type="email" name="email" class="form-control" placeholder="Correo" required autofocus>
          <div class="input-group-append"><div class="input-group-text"><span class="fas fa-envelope"></span></div></div>
        </div>
        <div class="input-group mb-3">
          <input type="password" name="password" class="form-control" placeholder="Contraseña" required>
          <div class="input-group-append"><div class="input-group-text"><span class="fas fa-lock"></span></div></div>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Ingresar</button>
      </form>
    </div>
  </div>
</div>
</body>
</html>
