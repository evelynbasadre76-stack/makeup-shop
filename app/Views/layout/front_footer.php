<?php $base = ADMINLTE_LOCAL ? BASE_URL . 'assets/adminlte/' : null; ?>
  </div>
  <footer class="main-footer text-center"><strong><?= APP_NAME ?></strong> &copy; <?= date('Y') ?> &middot; Todos los derechos reservados</footer>
</div>
<?php if ($base): ?>
  <script src="<?= $base ?>plugins/jquery/jquery.min.js"></script>
  <script src="<?= $base ?>plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="<?= $base ?>dist/js/adminlte.min.js"></script>
<?php else: ?>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<?php endif; ?>
</body>
</html>
