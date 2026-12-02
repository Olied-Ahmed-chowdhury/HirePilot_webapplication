<?php
/**
 * HirePilot AI — Layout: Sidebar Navigation
 * Author: Olied Ahmed Chowdhury (ID: 242-134-017, Batch: 7th)
 */

declare(strict_types=1);

use HirePilot\Core\Auth;
use HirePilot\Core\Database;

$user        = Auth::user();
$isAdmin     = Auth::isAdmin();
$initial     = strtoupper(mb_substr($user['name'] ?? 'U', 0, 1));
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$basePath    = parse_url(BASE_URL, PHP_URL_PATH) ?: '';
$relPath     = $basePath !== '' && str_starts_with($currentPath, $basePath)
    ? substr($currentPath, strlen($basePath))
    : $currentPath;
$relPath = '/' . ltrim($relPath, '/');

$appCount = 0;
try {
    $db  = Database::getInstance();
    $cnt = $db->fetchOne(
        "SELECT COUNT(*) AS c FROM applications WHERE user_id = :uid AND status NOT IN ('withdrawn','rejected')",
        [':uid' => Auth::id()]
    );
    $appCount = (int) ($cnt['c'] ?? 0);
} catch (\Throwable) {}
?>
<aside class="app-sidebar" id="app-sidebar">
  <a href="<?= BASE_URL ?>/dashboard" class="sidebar-brand">
    <div class="sidebar-brand-icon"><i class="bi bi-send-fill"></i></div>
    <span class="sidebar-brand-name">HirePilot AI</span>
  </a>

  <nav class="sidebar-nav" aria-label="Primary navigation">
    <div class="nav-label">Workspace</div>

    <a href="<?= BASE_URL ?>/dashboard" class="sidebar-link <?= str_starts_with($relPath, '/dashboard') ? 'active' : '' ?>">
      <i class="bi bi-grid-1x2"></i>
      <span>Overview</span>
    </a>

    <a href="<?= BASE_URL ?>/jobs" class="sidebar-link <?= str_starts_with($relPath, '/jobs') ? 'active' : '' ?>">
      <i class="bi bi-briefcase"></i>
      <span>Job Discovery</span>
    </a>

    <a href="<?= BASE_URL ?>/applications" class="sidebar-link <?= str_starts_with($relPath, '/applications') ? 'active' : '' ?>">
      <i class="bi bi-kanban"></i>
      <span>Applications</span>
      <?php if ($appCount > 0): ?>
        <span class="nav-badge mono-num"><?= $appCount ?></span>
      <?php endif; ?>
    </a>

    <div class="nav-label">AI Assistant</div>

    <a href="<?= BASE_URL ?>/emails" class="sidebar-link <?= str_starts_with($relPath, '/emails') ? 'active' : '' ?>">
      <i class="bi bi-pencil-square"></i>
      <span>Application Drafts</span>
    </a>

    <a href="<?= BASE_URL ?>/onboarding" class="sidebar-link <?= str_starts_with($relPath, '/onboarding') ? 'active' : '' ?>">
      <i class="bi bi-chat-square-text"></i>
      <span>AI Profile Inquiry</span>
    </a>

    <div class="nav-label">Account</div>

    <a href="<?= BASE_URL ?>/resume" class="sidebar-link <?= str_starts_with($relPath, '/resume') ? 'active' : '' ?>">
      <i class="bi bi-file-earmark-text"></i>
      <span>Resumes &amp; Skills</span>
    </a>

    <a href="<?= BASE_URL ?>/profile" class="sidebar-link <?= $relPath === '/profile' ? 'active' : '' ?>">
      <i class="bi bi-person"></i>
      <span>Profile &amp; Preferences</span>
    </a>

    <a href="<?= BASE_URL ?>/profile/change-password" class="sidebar-link <?= str_contains($relPath, '/change-password') ? 'active' : '' ?>">
      <i class="bi bi-shield-lock"></i>
      <span>Settings &amp; Security</span>
    </a>

    <a href="<?= BASE_URL ?>/about" class="sidebar-link <?= str_starts_with($relPath, '/about') ? 'active' : '' ?>">
      <i class="bi bi-info-circle"></i>
      <span>About &amp; Author</span>
    </a>

    <?php if ($isAdmin): ?>
      <div class="nav-label">Administration</div>

      <a href="<?= BASE_URL ?>/admin" class="sidebar-link <?= $relPath === '/admin' ? 'active' : '' ?>">
        <i class="bi bi-speedometer2"></i>
        <span>System Stats</span>
      </a>

      <a href="<?= BASE_URL ?>/admin/jobs" class="sidebar-link <?= str_starts_with($relPath, '/admin/jobs') ? 'active' : '' ?>">
        <i class="bi bi-list-task"></i>
        <span>Manage Jobs</span>
      </a>

      <a href="<?= BASE_URL ?>/admin/users" class="sidebar-link <?= str_starts_with($relPath, '/admin/users') ? 'active' : '' ?>">
        <i class="bi bi-people"></i>
        <span>Manage Users</span>
      </a>
    <?php endif; ?>
  </nav>

  <div class="sidebar-footer">
    <div class="sidebar-user">
      <div class="sidebar-avatar"><?= htmlspecialchars($initial) ?></div>
      <div class="sidebar-user-info">
        <div class="sidebar-user-name" title="<?= htmlspecialchars($user['name'] ?? 'User') ?>">
          <?= htmlspecialchars($user['name'] ?? 'User') ?>
        </div>
        <div class="sidebar-user-role" title="<?= htmlspecialchars($user['target_role'] ?? ucfirst($user['role'] ?? 'Candidate')) ?>">
          <?= htmlspecialchars(!empty($user['target_role']) ? $user['target_role'] : ($isAdmin ? 'Administrator' : '7th Batch · Student')) ?>
        </div>
      </div>
      <a href="<?= BASE_URL ?>/auth/logout" class="sidebar-logout-btn" title="Sign out" aria-label="Sign out">
        <i class="bi bi-box-arrow-right"></i>
      </a>
    </div>
  </div>
</aside>

<div id="sidebar-overlay"></div>
