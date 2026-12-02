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
      <p class="hp-auth-hero-desc">
        Discover skill-matched openings, generate AI application outreach with human approval, and organize your tracking pipeline in one unified workspace.
      </p>

      <div class="hp-auth-preview">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <span class="small fw-semibold text-white">Workspace Preview</span>
          <span class="badge bg-primary bg-opacity-25 text-white border border-primary border-opacity-25" style="font-size:0.7rem;">Live Engine</span>
        </div>

        <div class="row g-2">
          <div class="col-7">
            <div class="hp-auth-preview-tile h-100">
              <div class="small fw-semibold text-white mb-1">Full-Stack Engineer</div>
              <div class="mono-num mb-2" style="font-size:0.75rem;color:#93C5FD;">Match Score: 92%</div>
              <div class="d-flex flex-wrap gap-1 mb-2">
                <span class="badge bg-white bg-opacity-10 text-light fw-normal" style="font-size:0.68rem;">PHP OOP</span>
                <span class="badge bg-white bg-opacity-10 text-light fw-normal" style="font-size:0.68rem;">MySQL</span>
              </div>
              <span class="badge bg-success bg-opacity-25 text-white fw-normal" style="font-size:0.68rem;">AI Draft Ready</span>
            </div>
          </div>
          <div class="col-5 d-flex flex-column gap-2">
            <div class="hp-auth-preview-tile">
              <div style="font-size:0.7rem;color:#94A3B8;">Live Job Sync</div>
              <div class="mono-num fw-bold text-white">ATS + LinkedIn</div>
            </div>
            <div class="hp-auth-preview-tile">
              <div style="font-size:0.7rem;color:#94A3B8;">Approval Gate</div>
              <div class="mono-num fw-bold text-white">Human Review</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="pt-3 border-top border-secondary border-opacity-25" style="font-size:0.76rem;color:#94A3B8;">
      <div class="fw-semibold text-light">Final Project Submission &bull; Olied Ahmed Chowdhury &bull; 7th Batch</div>
      <div>ID: 242-134-017 &bull; Department of Software Engineering &bull; Metropolitan University</div>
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
