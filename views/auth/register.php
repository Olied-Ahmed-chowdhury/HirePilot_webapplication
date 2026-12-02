<?php
/**
 * HirePilot AI — Registration View
 * Author: Olied Ahmed Chowdhury (ID: 242-134-017, Batch: 7th)
 */

declare(strict_types=1);

use HirePilot\Core\Csrf;
?>
<div class="text-center mb-3">
  <span class="hp-auth-welcome-pill">Get started</span>
  <h1 class="hp-auth-title">Create your account</h1>
  <p class="hp-auth-subtitle mb-0">Start organizing job matches, AI drafts, and applications</p>
</div>

<form action="<?= BASE_URL ?>/auth/register" method="POST" id="register-form" class="needs-validation mt-4" novalidate>
  <?= Csrf::field() ?>

  <div class="mb-3">
    <label for="name" class="form-label">Full Name</label>
    <div class="input-group-icon">
      <i class="bi bi-person"></i>
      <input type="text" class="form-control" id="name" name="name"
             placeholder="Olied Ahmed Chowdhury" required autofocus>
      <div class="invalid-feedback">Please enter your full name.</div>
    </div>
  </div>

  <div class="mb-3">
    <label for="email" class="form-label">Email Address</label>
    <div class="input-group-icon">
      <i class="bi bi-envelope"></i>
      <input type="email" class="form-control" id="email" name="email"
             placeholder="name@example.com" required autocomplete="email">
      <div class="invalid-feedback">Please enter a valid email address.</div>
    </div>
  </div>

  <div class="mb-3">
    <label for="password" class="form-label">Password</label>
    <div class="hp-password-field input-group-icon">
      <i class="bi bi-lock"></i>
      <input type="password" class="form-control" id="password" name="password"
             placeholder="Min 8 chars, 1 uppercase, 1 number" minlength="8" required autocomplete="new-password">
      <button type="button" class="hp-pw-toggle" data-toggle-pw="password" aria-label="Show password">
        <i class="bi bi-eye"></i>
      </button>
      <div class="invalid-feedback">Use at least 8 characters including 1 uppercase letter and 1 number.</div>
    </div>
  </div>

  <div class="mb-3">
    <label for="password_confirm" class="form-label">Confirm Password</label>
    <div class="hp-password-field input-group-icon">
      <i class="bi bi-shield-check"></i>
      <input type="password" class="form-control" id="password_confirm" name="password_confirm"
             placeholder="Re-enter your password" required autocomplete="new-password">
      <button type="button" class="hp-pw-toggle" data-toggle-pw="password_confirm" aria-label="Show confirm password">
        <i class="bi bi-eye"></i>
      </button>
      <div class="invalid-feedback">Passwords must match.</div>
    </div>
  </div>

  <button type="submit" class="btn btn-primary w-100 py-2 mt-2 mb-3 fw-semibold" id="register-btn">
    Create Account <i class="bi bi-arrow-right ms-1"></i>
  </button>
</form>

<p class="hp-auth-switch mb-0">
  Already have an account?
  <a href="<?= BASE_URL ?>/auth/login">Sign in</a>
</p>

<script>
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('[data-toggle-pw]').forEach(btn => {
    btn.addEventListener('click', () => {
      const target = document.getElementById(btn.getAttribute('data-toggle-pw'));
      if (!target) return;
      const isHidden = target.type === 'password';
      target.type = isHidden ? 'text' : 'password';
      btn.innerHTML = isHidden ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
    });
  });

  const form = document.getElementById('register-form');
  const pw   = document.getElementById('password');
  const pwc  = document.getElementById('password_confirm');

  function syncConfirmValidity() {
    if (pwc.value && pw.value !== pwc.value) {
      pwc.setCustomValidity('Passwords do not match');
    } else {
      pwc.setCustomValidity('');
    }
  }
  pw.addEventListener('input', syncConfirmValidity);
  pwc.addEventListener('input', syncConfirmValidity);

  form.addEventListener('submit', (e) => {
    syncConfirmValidity();
    if (!form.checkValidity()) {
      e.preventDefault();
      e.stopPropagation();
    } else {
      btnLoading(document.getElementById('register-btn'), true);
    }
    form.classList.add('was-validated');
  });
});
</script>
