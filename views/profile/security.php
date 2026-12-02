<?php
/**
 * HirePilot AI — Security Settings View
 * Author: Olied Ahmed Chowdhury (ID: 242-134-017, Batch: 7th)
 */

declare(strict_types=1);

use HirePilot\Core\Csrf;
?>
<div class="page-header">
  <div>
    <h1 class="page-title">Settings &amp; Security</h1>
    <p class="page-subtitle">Manage your account password and session security</p>
  </div>
  <a href="<?= BASE_URL ?>/profile" class="btn btn-outline-secondary btn-sm">
    <i class="bi bi-arrow-left me-1"></i>Back to Profile
  </a>
</div>

<div class="row justify-content-center">
  <div class="col-lg-7">
    <div class="hp-card">
      <div class="hp-card-header">
        <h2 class="hp-card-title">Change Password</h2>
      </div>
      <div class="hp-card-body p-4">
        <form action="<?= BASE_URL ?>/profile/change-password" method="POST" id="security-form">
          <?= Csrf::field() ?>

          <div class="mb-3">
            <label for="current_password" class="form-label">Current Password *</label>
            <div class="hp-password-field">
              <input type="password" id="current_password" name="current_password" class="form-control" placeholder="Enter current password" required>
              <button type="button" class="hp-pw-toggle" data-toggle-pw="current_password" aria-label="Show password">
                <i class="bi bi-eye"></i>
              </button>
            </div>
          </div>

          <div class="mb-3">
            <label for="new_password" class="form-label">New Password *</label>
            <div class="hp-password-field">
              <input type="password" id="new_password" name="new_password" class="form-control" placeholder="Min. 8 chars, 1 uppercase, 1 number" minlength="8" required>
              <button type="button" class="hp-pw-toggle" data-toggle-pw="new_password" aria-label="Show password">
                <i class="bi bi-eye"></i>
              </button>
            </div>
          </div>

          <div class="mb-4">
            <label for="confirm_password" class="form-label">Confirm New Password *</label>
            <div class="hp-password-field">
              <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="Re-enter new password" required>
              <button type="button" class="hp-pw-toggle" data-toggle-pw="confirm_password" aria-label="Show password">
                <i class="bi bi-eye"></i>
              </button>
            </div>
          </div>

          <div class="d-flex justify-content-end gap-2">
            <a href="<?= BASE_URL ?>/profile" class="btn btn-outline-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">
              <i class="bi bi-shield-check me-1"></i>Update Password
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
document.querySelectorAll('[data-toggle-pw]').forEach(btn => {
  btn.addEventListener('click', () => {
    const target = document.getElementById(btn.getAttribute('data-toggle-pw'));
    if (!target) return;
    const isHidden = target.type === 'password';
    target.type = isHidden ? 'text' : 'password';
    btn.innerHTML = isHidden ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
  });
});
</script>
