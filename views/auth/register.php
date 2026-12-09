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

<div class="mt-4 mb-3">
  <a href="<?= BASE_URL ?>/auth/google" class="btn btn-outline-secondary w-100 py-2 d-flex align-items-center justify-content-center gap-2 fw-semibold">
    <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true">
      <path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.6-.2-2.3H12v4.5h6.5c-.3 1.5-1.1 2.7-2.4 3.6v3h3.8c2.3-2.1 3.6-5.2 3.6-8.8z"/>
      <path fill="#34A853" d="M12 24c3.2 0 6-1.1 8-3l-3.8-3c-1.1.7-2.5 1.2-4.2 1.2-3.2 0-5.9-2.2-6.9-5.1H1.2v3.1C3.2 21.3 7.3 24 12 24z"/>
      <path fill="#FBBC05" d="M5.1 14.1c-.2-.7-.4-1.4-.4-2.1s.2-1.4.4-2.1V6.8H1.2C.4 8.4 0 10.1 0 12s.4 3.6 1.2 5.2l3.9-3.1z"/>
      <path fill="#EA4335" d="M12 4.8c1.8 0 3.3.6 4.6 1.8l3.4-3.4C17.9 1.2 15.2 0 12 0 7.3 0 3.2 2.7 1.2 6.8l3.9 3.1c1-2.9 3.7-5.1 6.9-5.1z"/>
    </svg>
    <span>Continue with Google</span>
  </a>
</div>

<div class="d-flex align-items-center gap-2 my-3">
  <hr class="flex-grow-1 m-0" style="border-color: var(--hp-border);">
  <span class="small text-muted">or register with email</span>
  <hr class="flex-grow-1 m-0" style="border-color: var(--hp-border);">
</div>

<form action="<?= BASE_URL ?>/auth/register" method="POST" id="register-form" class="needs-validation" novalidate>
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
