<?php
/**
 * HirePilot AI — Executive Split-Screen Auth Layout (Matching Reference Design)
 * Author: Olied Ahmed Chowdhury (ID: 242-134-017, Batch: 7th)
 */

declare(strict_types=1);

use HirePilot\Core\Flash;
use HirePilot\Helpers\BrandLogo;

$pageTitle ??= 'Sign In';
$isRegister = str_contains($_SERVER['REQUEST_URI'] ?? '', '/register');
?>
<?php require VIEWS_PATH . '/layouts/header.php'; ?>

<div class="hp-auth-split">
  <!-- Left Executive Showcase Panel -->
  <aside class="hp-auth-left">
    <div>
      <div class="d-flex align-items-center gap-2 mb-5">
        <?= BrandLogo::appMark(34) ?>
        <span class="fs-5 fw-bold text-white" style="font-family:'Plus Jakarta Sans',sans-serif;">HirePilot AI</span>
        <span class="hp-version-badge mono-num">v1.3</span>
      </div>

      <h1 class="hp-auth-hero-title">
        Your AI-powered pilot for career discovery &amp; application management.
      </h1>
      <p class="hp-auth-hero-desc mb-0">
        Discover skill-matched openings, generate AI application outreach with human approval, and organize your tracking pipeline in one unified workspace.
      </p>
    </div>

    <div class="pt-3 border-top border-secondary border-opacity-25 d-flex justify-content-between align-items-center" style="font-size:0.78rem;color:#94A3B8;">
      <span>&copy; <?= date('Y') ?> HirePilot AI</span>
      <a href="<?= BASE_URL ?>/about" class="text-decoration-none" style="color:#CBD5E1;">About &amp; Author</a>
    </div>
  </aside>

  <!-- Right Authentication Panel -->
  <main class="hp-auth-right">
    <div class="hp-auth-right-top">
      <div class="d-flex align-items-center gap-2">
        <span class="d-lg-none d-inline-flex align-items-center gap-2 fw-bold text-dark">
          <?= BrandLogo::appMark(28) ?>
          <span>HirePilot AI</span>
        </span>
        <a href="<?= BASE_URL ?>/about" class="hp-topbar-link">
          <i class="bi bi-info-circle me-1"></i>About &amp; Author
        </a>
      </div>

      <div class="small text-muted">
        <?php if ($isRegister): ?>
          Already have an account? <a href="<?= BASE_URL ?>/auth/login" class="fw-semibold">Sign in</a>
        <?php else: ?>
          Don't have an account? <a href="<?= BASE_URL ?>/auth/register" class="fw-semibold">Create account</a>
        <?php endif; ?>
      </div>
    </div>

    <div class="hp-auth-right-body">
      <div class="hp-auth-card">
        <?php if (Flash::has()): ?>
          <div class="mb-3"><?= Flash::render() ?></div>
        <?php endif; ?>

        <?= $content ?? '' ?>
      </div>
    </div>
  </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>window.BASE_URL = <?= json_encode(BASE_URL) ?>;</script>
<script src="<?= BASE_URL ?>/assets/js/app.js?v=2.1"></script>
</body>
</html>
