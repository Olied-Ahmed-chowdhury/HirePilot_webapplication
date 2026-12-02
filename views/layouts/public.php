<?php
/**
 * HirePilot AI — Public Editorial Layout
 * Author: Olied Ahmed Chowdhury (ID: 242-134-017, Batch: 7th)
 */

declare(strict_types=1);

use HirePilot\Core\Flash;

$pageTitle ??= 'About & Author';
?>
<?php require VIEWS_PATH . '/layouts/header.php'; ?>

<div class="hp-public-shell">
  <header class="hp-minimal-topbar">
    <div class="hp-topbar-inner">
      <a href="<?= BASE_URL ?>/auth/login" class="hp-wordmark">
        <span class="hp-wordmark-mark"><i class="bi bi-send-fill"></i></span>
        <span>HirePilot AI</span>
      </a>
      <div class="d-flex align-items-center gap-3">
        <a href="<?= BASE_URL ?>/about" class="hp-topbar-link active">About &amp; Author</a>
        <a href="<?= BASE_URL ?>/auth/login" class="btn btn-primary btn-sm">Sign In</a>
      </div>
    </div>
  </header>

  <main class="hp-public-main">
    <?php if (Flash::has()): ?>
      <div class="mb-4"><?= Flash::render() ?></div>
    <?php endif; ?>
    <?= $content ?? '' ?>
  </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>window.BASE_URL = <?= json_encode(BASE_URL) ?>;</script>
<script src="<?= BASE_URL ?>/assets/js/app.js"></script>
</body>
</html>
