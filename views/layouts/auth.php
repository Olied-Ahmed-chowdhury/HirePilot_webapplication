<?php
/**
 * HirePilot AI — Clean Single-Column Auth Layout (Zero Clutter)
 * Author: Olied Ahmed Chowdhury (ID: 242-134-017, Batch: 7th)
 */

declare(strict_types=1);

use HirePilot\Core\Flash;

$pageTitle ??= 'Sign In';
?>
<?php require VIEWS_PATH . '/layouts/header.php'; ?>

<div class="hp-auth-shell">
  <header class="hp-minimal-topbar">
    <div class="hp-topbar-inner">
      <a href="<?= BASE_URL ?>/auth/login" class="hp-wordmark">
        <span class="hp-wordmark-mark"><i class="bi bi-send-fill"></i></span>
        <span>HirePilot AI</span>
      </a>
      <a href="<?= BASE_URL ?>/about" class="hp-topbar-link">About &amp; Author</a>
    </div>
  </header>

  <main class="hp-auth-main">
    <div class="hp-auth-card">
      <?php if (Flash::has()): ?>
        <div class="mb-3"><?= Flash::render() ?></div>
      <?php endif; ?>

      <?= $content ?? '' ?>
    </div>
  </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>window.BASE_URL = <?= json_encode(BASE_URL) ?>;</script>
<script src="<?= BASE_URL ?>/assets/js/app.js"></script>
</body>
</html>
