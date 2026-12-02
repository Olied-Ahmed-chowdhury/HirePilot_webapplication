<?php
/**
 * HirePilot AI — Layout: Top Navbar
 * Author: Olied Ahmed Chowdhury (ID: 242-134-017, Batch: 7th)
 */

declare(strict_types=1);

use HirePilot\Core\Auth;
use HirePilot\Core\Database;

$user        = Auth::user();
$initial     = strtoupper(mb_substr($user['name'] ?? 'U', 0, 1));
$navbarTitle ??= 'Workspace Overview';

$unreadCount = 0;
$dbStatusLabel = 'MySQL Connected';
try {
    $db  = Database::getInstance();
    $row = $db->fetchOne(
        "SELECT COUNT(*) AS c FROM notifications WHERE user_id = :uid AND is_read = 0",
        [':uid' => Auth::id()]
    );
    $unreadCount = (int) ($row['c'] ?? 0);
    $drv = strtolower($db->getDriver());
    $dbStatusLabel = $drv === 'sqlite' ? 'SQLite WAL' : 'MySQL Connected';
} catch (\Throwable) {}
?>
<header class="app-navbar">
  <button class="navbar-toggle" aria-label="Toggle sidebar">
    <i class="bi bi-list"></i>
  </button>

  <div class="navbar-title">
    <span class="text-muted fw-medium d-none d-md-inline">Workspace</span>
    <span class="text-muted mx-1 d-none d-md-inline">/</span>
    <span class="fw-bold text-dark"><?= htmlspecialchars($navbarTitle) ?></span>
  </div>

  <form action="<?= BASE_URL ?>/jobs" method="GET" class="navbar-search d-none d-lg-block">
    <i class="bi bi-search"></i>
    <input type="text" name="q" placeholder="Search jobs, skills, applications..."
           id="global-search" autocomplete="off">
    <kbd class="navbar-kbd">⌘K</kbd>
  </form>

  <div class="navbar-actions">
    <span class="hp-db-pill d-none d-xl-inline-flex" title="Active database persistence engine">
      <i class="bi bi-database"></i>
      <span><?= htmlspecialchars($dbStatusLabel) ?></span>
    </span>

    <!-- Notifications dropdown -->
    <div class="dropdown">
      <button class="nav-icon-btn" data-bs-toggle="dropdown" aria-expanded="false" id="notif-btn" title="Notifications" aria-label="Notifications">
        <i class="bi bi-bell"></i>
        <?php if ($unreadCount > 0): ?>
          <span class="notif-badge mono-num" id="notif-badge"><?= $unreadCount ?></span>
        <?php else: ?>
          <span class="notif-badge mono-num" id="notif-badge" style="display:none"></span>
        <?php endif; ?>
      </button>

      <div class="dropdown-menu dropdown-menu-end notif-dropdown p-0" id="notif-dropdown">
        <div class="notif-header">
          <span>Notifications</span>
          <?php if ($unreadCount > 0): ?>
            <a href="#" class="text-primary small fw-semibold" id="mark-all-read">Mark all read</a>
          <?php endif; ?>
        </div>
        <div id="notif-list" style="max-height:340px;overflow-y:auto">
          <div class="text-center text-muted py-3 small">Loading...</div>
        </div>
      </div>
    </div>

    <!-- Top-bar Help Trigger for HirePilot Guide Drawer -->
    <button type="button" class="nav-icon-btn" id="navbar-guide-btn" data-open-guide aria-label="Open HirePilot Guide" title="Open HirePilot Guide">
      <i class="bi bi-question-circle"></i>
    </button>

    <!-- User avatar dropdown -->
    <div class="dropdown">
      <button class="nav-icon-btn nav-user-trigger" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Account menu">
        <div class="navbar-avatar"><?= htmlspecialchars($initial) ?></div>
      </button>
      <ul class="dropdown-menu dropdown-menu-end hp-dropdown-menu">
        <li>
          <div class="px-3 py-2">
            <div class="fw-semibold small text-dark text-truncate" style="max-width:190px;"><?= htmlspecialchars($user['name'] ?? '') ?></div>
            <div class="text-muted text-truncate" style="font-size:0.75rem;max-width:190px;"><?= htmlspecialchars($user['email'] ?? '') ?></div>
          </div>
        </li>
        <li><hr class="dropdown-divider my-1"></li>
        <li><a class="dropdown-item" href="<?= BASE_URL ?>/profile"><i class="bi bi-person me-2"></i>Profile &amp; Skills</a></li>
        <li><a class="dropdown-item" href="<?= BASE_URL ?>/profile/change-password"><i class="bi bi-shield-lock me-2"></i>Settings &amp; Security</a></li>
        <li><a class="dropdown-item" href="<?= BASE_URL ?>/about"><i class="bi bi-info-circle me-2"></i>About &amp; Author</a></li>
        <?php if (Auth::isAdmin()): ?>
          <li><hr class="dropdown-divider my-1"></li>
          <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin"><i class="bi bi-speedometer2 me-2"></i>Admin Portal</a></li>
        <?php endif; ?>
        <li><hr class="dropdown-divider my-1"></li>
        <li>
          <a class="dropdown-item text-danger" href="<?= BASE_URL ?>/auth/logout">
            <i class="bi bi-box-arrow-right me-2"></i>Sign out
          </a>
        </li>
      </ul>
    </div>

    <a href="<?= BASE_URL ?>/jobs" class="btn btn-primary btn-sm d-none d-sm-inline-flex align-items-center gap-1">
      <i class="bi bi-plus-lg"></i>
      <span>Find Jobs</span>
    </a>
  </div>
</header>
