<?php
/**
 * HirePilot AI — Two-Pane AI Application Drafting Studio
 * Author: Olied Ahmed Chowdhury (ID: 242-134-017, Batch: 7th)
 */

declare(strict_types=1);

use HirePilot\Core\Csrf;
?>
<div class="page-header">
  <div>
    <h1 class="page-title">AI Drafting Studio</h1>
    <p class="page-subtitle">Generate tailored cover letters or direct outreach emails from your resume and job details</p>
  </div>
  <a href="<?= BASE_URL ?>/emails" class="btn btn-outline-secondary btn-sm">
    <i class="bi bi-arrow-left me-1"></i>All Drafts
  </a>
</div>

<div class="row g-4">
  <!-- Left Pane: Configuration -->
  <div class="col-lg-5">
    <div class="hp-card p-4 h-100">
      <h2 class="hp-card-title mb-1">Draft Configuration</h2>
      <p class="text-muted small mb-4">Select the target role, resume context, and tone.</p>

      <form action="<?= BASE_URL ?>/emails/generate" method="POST" id="ai-draft-form">
        <?= Csrf::field() ?>

        <div class="mb-3">
          <label for="job_id" class="form-label">Target Job *</label>
          <select name="job_id" id="job_id" class="form-select" required>
            <option value="">-- Select Job Listing --</option>
            <?php foreach ($jobs as $j): ?>
              <option value="<?= $j['id'] ?>" <?= ($selectedJob && $selectedJob['id'] === $j['id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($j['title']) ?> &mdash; <?= htmlspecialchars($j['company']) ?> (<?= htmlspecialchars($j['location'] ?: 'Remote') ?>)
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="mb-3">
          <label for="resume_id" class="form-label">Resume Context</label>
          <?php if (empty($resumes)): ?>
            <div class="alert alert-light border small text-muted mb-0">
              No resume uploaded yet. Your profile skills will be used.
              <a href="<?= BASE_URL ?>/resume#upload" class="fw-semibold ms-1">Upload resume</a>
            </div>
          <?php else: ?>
            <select name="resume_id" id="resume_id" class="form-select">
              <?php foreach ($resumes as $r): ?>
                <option value="<?= $r['id'] ?>" <?= $r['is_primary'] ? 'selected' : '' ?>>
                  <?= htmlspecialchars($r['label']) ?> (<?= htmlspecialchars($r['original_name']) ?>)
                </option>
              <?php endforeach; ?>
            </select>
          <?php endif; ?>
        </div>

        <div class="row g-3 mb-4">
          <div class="col-sm-6">
            <label for="draft_type" class="form-label">Format *</label>
            <select name="draft_type" id="draft_type" class="form-select" required>
              <option value="cover_letter" selected>Cover Letter</option>
              <option value="application_email">Direct Email</option>
            </select>
          </div>

          <div class="col-sm-6">
            <label for="tone" class="form-label">Tone</label>
            <select name="tone" id="tone" class="form-select">
              <option value="professional" selected>Professional</option>
              <option value="concise">Concise</option>
              <option value="technical">Technical</option>
              <option value="enthusiastic">Enthusiastic</option>
            </select>
          </div>
        </div>

        <button type="submit" class="btn btn-primary w-100" id="generate-submit-btn">
          <i class="bi bi-pencil-square me-1"></i> Generate Draft
        </button>
      </form>
    </div>
  </div>

  <!-- Right Pane: Live Editor & Approval Preview -->
  <div class="col-lg-7">
    <div class="hp-card p-4 h-100 d-flex flex-column">
      <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
        <div>
          <h2 class="hp-card-title mb-0">Draft Editor &amp; Preview</h2>
          <div class="small text-muted" id="studio-model-note">Generated copy requires your approval before sending</div>
        </div>
        <span class="status-pill pill-saved" id="studio-status-pill">Ready</span>
      </div>

      <div id="studio-empty-state" class="hp-studio-preview d-flex flex-column align-items-center justify-content-center text-center flex-fill">
        <div class="empty-icon"><i class="bi bi-file-earmark-text"></i></div>
        <div class="empty-title">Draft output appears here</div>
        <div class="empty-desc">Choose a job on the left and click Generate Draft to compose, edit, and approve your message without leaving this workspace.</div>
      </div>

      <form id="studio-review-form" method="POST" class="d-none flex-column flex-fill">
        <?= Csrf::field() ?>
        <div class="mb-3">
          <label class="form-label">Subject Line</label>
          <input type="text" name="subject" id="studio-subject" class="form-control fw-semibold" required>
        </div>

        <div class="mb-3 flex-fill d-flex flex-column">
          <label class="form-label d-flex justify-content-between">
            <span>Body (Editable)</span>
            <button type="button" class="hp-link-btn small" onclick="toggleStudioPreview()">Toggle Preview</button>
          </label>
          <textarea name="body" id="studio-body" class="form-control mono-num flex-fill" rows="11" style="line-height: 1.6;" required></textarea>
          <div id="studio-preview-pane" class="hp-studio-preview d-none small" style="white-space: pre-line; line-height: 1.65;"></div>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-2 border-top">
          <button type="button" class="btn btn-outline-secondary btn-sm" onclick="copyStudioBody()">
            <i class="bi bi-clipboard me-1"></i>Copy Text
          </button>
          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-outline-primary btn-sm">Save Edits</button>
            <a href="#" id="studio-approve-link" class="btn btn-primary btn-sm">
              Approve &amp; Send <i class="bi bi-arrow-right ms-1"></i>
            </a>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const form       = document.getElementById('ai-draft-form');
  const submitBtn  = document.getElementById('generate-submit-btn');
  const emptyBox   = document.getElementById('studio-empty-state');
  const reviewForm = document.getElementById('studio-review-form');
  const subjectEl  = document.getElementById('studio-subject');
  const bodyEl     = document.getElementById('studio-body');
  const previewEl  = document.getElementById('studio-preview-pane');
  const pillEl     = document.getElementById('studio-status-pill');
  const noteEl     = document.getElementById('studio-model-note');
  const approveEl  = document.getElementById('studio-approve-link');

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    if (!form.checkValidity()) {
      form.reportValidity();
      return;
    }

    btnLoading(submitBtn, true);
    pillEl.className = 'status-pill pill-under_review';
    pillEl.textContent = 'Generating...';

    try {
      const fd   = new FormData(form);
      const data = await Http.post(form.action, fd);
      if (data.success) {
        emptyBox.classList.add('d-none');
        reviewForm.classList.remove('d-none');
        reviewForm.classList.add('d-flex');
        reviewForm.action = `${window.BASE_URL}/emails/${data.draft_id}/update`;

        subjectEl.value   = data.subject || '';
        bodyEl.value      = data.body || '';
        previewEl.textContent = data.body || '';
        approveEl.href    = data.redirect || `${window.BASE_URL}/emails/${data.draft_id}`;

        pillEl.className   = 'status-pill pill-applied';
        pillEl.textContent = 'Draft Ready';
        noteEl.textContent = `Generated using ${data.model || 'AI'} · Saved to Application Drafts`;
        Toast.success('Draft generated. Review and approve when ready.');
      }
    } catch (err) {
      pillEl.className   = 'status-pill pill-rejected';
      pillEl.textContent = 'Error';
      Toast.error(err.message || 'Could not generate draft.');
    } finally {
      btnLoading(submitBtn, false);
    }
  });
});

function toggleStudioPreview() {
  const bodyEl    = document.getElementById('studio-body');
  const previewEl = document.getElementById('studio-preview-pane');
  previewEl.textContent = bodyEl.value;
  bodyEl.classList.toggle('d-none');
  previewEl.classList.toggle('d-none');
}

function copyStudioBody() {
  const text = document.getElementById('studio-body').value;
  navigator.clipboard.writeText(text);
  Toast.success('Draft copied to clipboard.');
}
</script>
