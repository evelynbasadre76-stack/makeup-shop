<?php $inicio = defined('BASE_URL') ? BASE_URL : '/'; $nombre = defined('APP_NAME') ? APP_NAME : 'Makeup Shop'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>500 | <?= htmlspecialchars($nombre) ?></title>
  <style>
    body { margin:0; min-height:100vh; display:flex; align-items:center; justify-content:center;
           background:#fff0f6; font-family:system-ui,-apple-system,"Segoe UI",Roboto,sans-serif; color:#444; }
    .caja { text-align:center; padding:2rem; max-width:480px; }
    .codigo { font-size:5rem; font-weight:700; color:#d63384; line-height:1; margin:0; }
    h1 { font-size:1.4rem; margin:.5rem 0 1rem; }
    p { margin:0 0 1.5rem; color:#666; }
    a { display:inline-block; background:#d63384; color:#fff; text-decoration:none; padding:.6rem 1.2rem; border-radius:6px; }
  </style>
</head>
<body>
  <div class="caja">
    <p class="codigo">500</p>
    <h1>Algo salió mal</h1>
    <p>Ocurrió un error en el servidor. Ya fue registrado; intenta de nuevo en unos minutos.</p>
    <a href="<?= htmlspecialchars($inicio) ?>">Volver al inicio</a>
  </div>
</body>
</html>
