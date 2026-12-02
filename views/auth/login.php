<?php
/**
 * HirePilot AI — Clean Utility-First Login View
 * Author: Olied Ahmed Chowdhury (ID: 242-134-017, Batch: 7th)
 */

declare(strict_types=1);

use HirePilot\Core\Csrf;
?>
<h1 class="hp-auth-title">Sign in to HirePilot AI</h1>
<p class="hp-auth-subtitle">Enter your credentials to access your workspace</p>

<form action="<?= BASE_URL ?>/auth/login" method="POST" id="login-form" class="needs-validation" novalidate>
  <?= Csrf::field() ?>

  <div class="mb-3">
    <label for="email" class="form-label">Email address</label>
    <input type="email" class="form-control" id="email" name="email"
           placeholder="name@example.com" required autocomplete="email" autofocus>
    <div class="invalid-feedback">Please enter a valid email address.</div>
  </div>

  <div class="mb-3">
    <label for="password" class="form-label">Password</label>
    <div class="hp-password-field">
      <input type="password" class="form-control" id="password" name="password"
             placeholder="Enter your password" required autocomplete="current-password">
      <button type="button" class="hp-pw-toggle" data-toggle-pw="password" aria-label="Show password">
        <i class="bi bi-eye"></i>
      </button>
      <div class="invalid-feedback">Password is required.</div>
    </div>
  </div>

  <button type="submit" class="btn btn-primary w-100 mt-2 mb-3" id="login-btn">
    Sign In
  </button>
</form>

<div class="hp-demo-quick">
  <span class="text-muted">Quick demo:</span>
  <button type="button" class="hp-link-btn" onclick="fillCreds('demo@hirepilot.ai', 'Demo@1234')">Candidate</button>
  <span class="text-muted">&middot;</span>
  <button type="button" class="hp-link-btn" onclick="fillCreds('admin@hirepilot.ai', 'Admin@1234')">Admin</button>
</div>

<p class="hp-auth-switch mb-0">
  Don't have an account?
  <a href="<?= BASE_URL ?>/auth/register">Create account</a>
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
      btn.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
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
