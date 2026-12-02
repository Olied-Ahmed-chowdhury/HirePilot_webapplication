<?php
/**
 * HirePilot AI — Layout: Footer, Modals & HirePilot Guide Drawer
 * Author: Olied Ahmed Chowdhury (ID: 242-134-017, Batch: 7th)
 */

declare(strict_types=1);

use HirePilot\Core\Auth;
?>
    </div>
  </main>
</div>

<div class="modal fade" id="confirm-modal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content">
      <div class="modal-body text-center p-4">
        <div class="fs-3 text-warning mb-2"><i class="bi bi-exclamation-triangle"></i></div>
        <div class="fw-semibold mb-1">Confirm Action</div>
        <div class="text-muted confirm-msg mb-3 small"></div>
        <div class="d-flex gap-2 justify-content-center">
          <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-danger btn-sm btn-confirm">Confirm</button>
        </div>
      </div>
    </div>
  </div>
</div>

<?php if (Auth::check()): ?>
<button type="button" class="hp-guide-trigger" id="hp-guide-trigger" data-open-guide aria-label="Open HirePilot Guide">
  <i class="bi bi-question-circle"></i>
  <span>HirePilot Guide</span>
</button>

<div class="hp-guide-backdrop" id="hp-guide-backdrop"></div>

<aside class="hp-guide-drawer" id="hp-guide-drawer" role="dialog" aria-modal="true" aria-label="HirePilot Guide Assistant">
  <div class="hp-guide-header">
    <div>
      <div class="fw-bold small text-dark">HirePilot Guide</div>
      <div class="text-muted" style="font-size: 0.74rem;">Context-aware workspace assistant</div>
    </div>
    <button type="button" class="btn-close btn-sm" id="hp-guide-close" aria-label="Close drawer"></button>
  </div>

  <div class="hp-guide-messages" id="hp-guide-messages">
    <div class="hp-guide-bubble bot">
      <div>Ask where any feature lives or how matching, resume uploads, AI drafts, and pipeline tracking work.</div>
      <div class="hp-guide-actions">
        <a class="hp-guide-deeplink" href="<?= BASE_URL ?>/jobs"><i class="bi bi-briefcase"></i><span>Job Discovery</span></a>
        <a class="hp-guide-deeplink" href="<?= BASE_URL ?>/emails/create"><i class="bi bi-pencil-square"></i><span>Draft Cover Letter</span></a>
      </div>
    </div>
  </div>

  <div class="hp-guide-chips">
    <button type="button" class="hp-guide-chip" data-prompt="How do I draft an AI cover letter?">How do I draft an AI cover letter?</button>
    <button type="button" class="hp-guide-chip" data-prompt="Where do I upload my resume?">Where do I upload my resume?</button>
    <button type="button" class="hp-guide-chip" data-prompt="How is match score calculated?">How is match score calculated?</button>
    <button type="button" class="hp-guide-chip" data-prompt="How do I track an application?">How do I track an application?</button>
  </div>

  <form class="hp-guide-form" id="hp-guide-form">
    <input type="text" class="form-control form-control-sm" id="hp-guide-input" placeholder="Ask about any feature..." autocomplete="off" required>
    <button type="submit" class="btn btn-primary btn-sm" id="hp-guide-send" aria-label="Send message">
      <i class="bi bi-send-fill"></i>
    </button>
  </form>
</aside>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
window.BASE_URL = <?= json_encode(BASE_URL) ?>;
document.addEventListener('keydown', function (e) {
  if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') {
    const search = document.getElementById('global-search');
    if (search) {
      e.preventDefault();
      search.focus();
      search.select();
    }
  }
});
</script>
<script src="<?= BASE_URL ?>/assets/js/app.js?v=2.1"></script>
<?php if (Auth::check()): ?>
<script src="<?= BASE_URL ?>/assets/js/assistant.js?v=2.1"></script>
<?php endif; ?>
<?= $extraScripts ?? '' ?>
</body>
</html>
