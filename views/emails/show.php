<?php
/**
 * HirePilot AI — Draft Review, Edit, Approval & Send View
 * Author: Olied Ahmed Chowdhury (ID: 242-134-017, Batch: 7th)
 */

declare(strict_types=1);

use HirePilot\Core\Csrf;
?>
<div class="page-header">
  <div>
    <a href="<?= BASE_URL ?>/emails" class="small text-muted d-inline-block mb-1"><i class="bi bi-arrow-left me-1"></i>Back to Application Drafts</a>
    <h1 class="page-title"><?= $draft['draft_type'] === 'cover_letter' ? 'Cover Letter Review' : 'Application Email Review' ?></h1>
  </div>
  <div>
    <?php if ($draft['status'] === 'sent'): ?>
      <span class="status-pill pill-offer_received">Sent Successfully</span>
    <?php elseif ($draft['status'] === 'approved'): ?>
      <span class="status-pill pill-active">Approved</span>
    <?php else: ?>
      <span class="status-pill pill-under_review">Pending Approval</span>
    <?php endif; ?>
  </div>
</div>

<div class="row g-4">
  <div class="col-lg-8">
    <div class="hp-card p-4">
      <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
        <h2 class="hp-card-title mb-0">Draft Editor</h2>
        <span class="hp-skill-chip mono-num"><?= htmlspecialchars(explode(' ', $draft['ai_model_used'] ?? 'ai-draft')[0]) ?></span>
      </div>

      <form action="<?= BASE_URL ?>/emails/<?= $draft['id'] ?>/update" method="POST">
        <?= Csrf::field() ?>

        <div class="mb-3">
          <label class="form-label">Subject Line</label>
          <input type="text" name="subject" class="form-control fw-semibold" value="<?= htmlspecialchars($draft['subject'] ?? '') ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Recipient Email</label>
          <input type="email" name="recipient_email" class="form-control" placeholder="hiring@company.com" value="<?= htmlspecialchars($draft['recipient_email'] ?? '') ?>">
        </div>

        <div class="mb-4">
          <label class="form-label">Message Body</label>
          <textarea name="body" class="form-control mono-num" rows="14" style="line-height: 1.65;" required><?= htmlspecialchars($draft['body']) ?></textarea>
        </div>

        <div class="d-flex justify-content-between align-items-center">
          <button type="button" class="btn btn-outline-secondary btn-sm" onclick="navigator.clipboard.writeText(document.querySelector('[name=body]').value); Toast.success('Copied to clipboard.');">
            <i class="bi bi-clipboard me-1"></i>Copy Text
          </button>
          <button type="submit" class="btn btn-primary btn-sm">
            <i class="bi bi-save me-1"></i>Save Changes
          </button>
        </div>
      </form>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="hp-card p-4 mb-4">
      <h2 class="hp-card-title mb-3">Approval &amp; Transmission</h2>

      <?php if ($draft['status'] === 'draft'): ?>
        <p class="small text-muted mb-3">
          Review and edit the generated copy on the left. Explicit approval is required before transmission.
        </p>
        <form action="<?= BASE_URL ?>/emails/<?= $draft['id'] ?>/approve" method="POST" class="mb-3">
          <?= Csrf::field() ?>
          <button type="submit" class="btn btn-primary w-100">
            <i class="bi bi-check2-circle me-1"></i>Approve Draft
          </button>
        </form>
      <?php else: ?>
        <div class="alert alert-success small mb-3">
          <i class="bi bi-check-circle-fill me-1"></i>Approved and ready to transmit.
        </div>
      <?php endif; ?>

      <form action="<?= BASE_URL ?>/emails/<?= $draft['id'] ?>/send" method="POST">
        <?= Csrf::field() ?>
        <div class="mb-3">
          <label class="form-label">Target Recipient Email *</label>
          <input type="email" name="recipient_email" class="form-control form-control-sm"
                 value="<?= htmlspecialchars($draft['recipient_email'] ?? '') ?>" placeholder="hr@company.com" required>
        </div>

        <button type="submit" class="btn btn-outline-primary w-100 <?= $draft['status'] === 'draft' ? 'disabled' : '' ?>" <?= $draft['status'] === 'draft' ? 'disabled' : '' ?>>
          <i class="bi bi-send me-1"></i><?= $draft['status'] === 'sent' ? 'Resend Application' : 'Send Application' ?>
        </button>
        <div class="form-text small mt-2">
          Safe log mode writes outgoing payloads to <code>storage/logs/mail.log</code> when SMTP is not configured.
        </div>
      </form>
    </div>

    <div class="hp-card p-4">
      <h2 class="hp-card-title mb-3">Opportunity Reference</h2>
      <div class="fw-semibold text-dark"><?= htmlspecialchars($draft['job_title'] ?: 'Custom Opportunity') ?></div>
      <div class="small text-muted mb-3"><?= htmlspecialchars($draft['job_company'] ?: 'Direct Outreach') ?></div>

      <?php if (!empty($draft['resume_label'])): ?>
        <div class="small text-muted border-top pt-2">
          Resume: <strong class="text-dark"><?= htmlspecialchars($draft['resume_label']) ?></strong>
        </div>
      <?php endif; ?>

      <?php if (!empty($draft['sent_at'])): ?>
        <div class="small text-muted border-top pt-2 mt-2">
          Sent at: <span class="mono-num text-dark"><?= date('M d, Y H:i', strtotime($draft['sent_at'])) ?></span>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
