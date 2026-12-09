<?php
/**
 * HirePilot AI — Login View
 * Author: Olied Ahmed Chowdhury (ID: 242-134-017, Batch: 7th)
 */

declare(strict_types=1);

use HirePilot\Core\Csrf;
?>
<div class="text-center mb-3">
  <span class="hp-auth-welcome-pill">Welcome back</span>
  <h1 class="hp-auth-title">Sign in to HirePilot AI</h1>
  <p class="hp-auth-subtitle mb-0">Enter your credentials to manage your job search and applications</p>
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
  <span class="small text-muted">or sign in with email</span>
  <hr class="flex-grow-1 m-0" style="border-color: var(--hp-border);">
</div>

<form action="<?= BASE_URL ?>/auth/login" method="POST" id="login-form" class="needs-validation" novalidate>
  <?= Csrf::field() ?>

  <div class="mb-3">
    <label for="email" class="form-label">Email Address</label>
    <div class="input-group-icon">
      <i class="bi bi-envelope"></i>
      <input type="email" class="form-control" id="email" name="email"
             placeholder="name@example.com" required autocomplete="email" autofocus>
      <div class="invalid-feedback">Please enter a valid email address.</div>
    </div>
  </div>

  <div class="mb-3">
    <label for="password" class="form-label">Password</label>
    <div class="hp-password-field input-group-icon">
      <i class="bi bi-lock"></i>
      <input type="password" class="form-control" id="password" name="password"
             placeholder="Enter your password" required autocomplete="current-password">
      <button type="button" class="hp-pw-toggle" data-toggle-pw="password" aria-label="Show password">
        <i class="bi bi-eye"></i>
      </button>
      <div class="invalid-feedback">Password is required.</div>
    </div>
  </div>

  <div class="form-check mb-3">
    <input class="form-check-input" type="checkbox" id="remember-device" checked>
    <label class="form-check-label small text-secondary" for="remember-device">
      Keep me signed in on this device
    </label>
  </div>

  <button type="submit" class="btn btn-primary w-100 py-2 mb-3 fw-semibold" id="login-btn">
    Sign In to Workspace <i class="bi bi-arrow-right ms-1"></i>
  </button>
</form>

<div class="hp-demo-quick">
  <span class="text-secondary fw-medium">Demo accounts:</span>
  <button type="button" class="hp-link-btn" onclick="fillCreds('demo@hirepilot.ai', 'Demo@1234')">Candidate</button>
  <span class="text-muted">&middot;</span>
  <button type="button" class="hp-link-btn" onclick="fillCreds('admin@hirepilot.ai', 'Admin@1234')">Admin</button>
</div>

<p class="hp-auth-switch mb-0">
  Protected session authentication &bull;
  <a href="<?= BASE_URL ?>/auth/register">Register</a>
</p>

<script>
function fillCreds(email, pass) {
  document.getElementById('email').value = email;
  document.getElementById('password').value = pass;
}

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

  const form = document.getElementById('login-form');
  form.addEventListener('submit', (e) => {
    if (!form.checkValidity()) {
      e.preventDefault();
      e.stopPropagation();
    } else {
      btnLoading(document.getElementById('login-btn'), true);
    }
    form.classList.add('was-validated');
  });
});
</script>
