<?php
/**
 * HirePilot AI — Workspace Overview View
 * Author: Olied Ahmed Chowdhury (ID: 242-134-017, Batch: 7th)
 */

declare(strict_types=1);

$readinessPct = (int) ($profileReadiness ?? 0);
?>
<div class="page-header">
  <div>
    <h1 class="page-title">Workspace Overview</h1>
    <p class="page-subtitle">Active applications, skill-matched openings, and AI-assisted outreach</p>
  </div>
  <div class="d-flex align-items-center gap-2">
    <span class="hp-db-pill d-xl-none">
      <i class="bi bi-database"></i>
      <span><?= htmlspecialchars($dbDriver ?? 'PDO') ?></span>
    </span>
    <a href="<?= BASE_URL ?>/jobs" class="btn btn-primary btn-sm">
      <i class="bi bi-search me-1"></i> Find Jobs
    </a>
  </div>
</div>

<!-- 4 Balanced KPI Cards -->
<div class="row g-3 mb-4">
  <div class="col-sm-6 col-xl-3">
    <div class="stat-card">
      <div class="stat-top">
        <span class="stat-label">Total Tracked</span>
        <span class="stat-icon"><i class="bi bi-briefcase"></i></span>
      </div>
      <div class="stat-value"><?= (int) $totalApps ?></div>
      <div class="stat-sub">Applications recorded</div>
    </div>
  </div>

  <div class="col-sm-6 col-xl-3">
    <div class="stat-card">
      <div class="stat-top">
        <span class="stat-label">Active Pipeline</span>
        <span class="stat-icon"><i class="bi bi-arrow-repeat"></i></span>
      </div>
      <div class="stat-value"><?= (int) $activeApps ?></div>
      <div class="stat-sub">Applied or under review</div>
    </div>
  </div>

  <div class="col-sm-6 col-xl-3">
    <div class="stat-card">
      <div class="stat-top">
        <span class="stat-label">Interviews</span>
        <span class="stat-icon"><i class="bi bi-calendar-event"></i></span>
      </div>
      <div class="stat-value"><?= (int) $interviews ?></div>
      <div class="stat-sub">Scheduled stages</div>
    </div>
  </div>

  <div class="col-sm-6 col-xl-3">
    <div class="stat-card">
      <div class="stat-top">
        <span class="stat-label">AI Drafts</span>
        <span class="stat-icon"><i class="bi bi-pencil-square"></i></span>
      </div>
      <div class="stat-value"><?= (int) $aiDraftsCount ?></div>
      <div class="stat-sub">Letters &amp; emails generated</div>
    </div>
  </div>
</div>

<div class="row g-4">
  <!-- Main Column: Skill-Matched Jobs + Recent Applications -->
  <div class="col-lg-8">
    <div class="hp-card mb-4">
      <div class="hp-card-header">
        <h2 class="hp-card-title">Top Skill-Matched Opportunities</h2>
        <a href="<?= BASE_URL ?>/jobs" class="small fw-semibold">
          View all jobs (<span class="mono-num"><?= (int) ($totalJobsCount ?? count($topJobs)) ?></span>) <i class="bi bi-arrow-right ms-1"></i>
        </a>
      </div>
      <div class="hp-card-body">
        <?php if (empty($topJobs)): ?>
          <div class="empty-state py-4">
            <div class="empty-icon"><i class="bi bi-briefcase"></i></div>
            <div class="empty-title">No active job listings</div>
            <div class="empty-desc mb-3">Sync live ATS or LinkedIn jobs to populate your matched feed.</div>
            <a href="<?= BASE_URL ?>/jobs" class="btn btn-primary btn-sm">Open Job Discovery</a>
          </div>
        <?php else: ?>
          <div class="d-flex flex-column gap-3">
            <?php foreach ($topJobs as $job): ?>
              <?php
                $matchScore = (int) ($job['match_score'] ?? 50);
                $matchClass = $matchScore >= 75 ? 'hp-match-high' : ($matchScore >= 50 ? 'hp-match-mid' : 'hp-match-low');
                $skills     = !empty($job['skills_required']) ? (is_string($job['skills_required']) ? (json_decode($job['skills_required'], true) ?: []) : $job['skills_required']) : [];
              ?>
              <div class="job-card d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div class="d-flex gap-3 align-items-start min-w-0">
                  <div class="job-company-logo"><i class="bi bi-building"></i></div>
                  <div class="min-w-0">
                    <h3 class="job-title mb-1 text-truncate">
                      <a href="<?= BASE_URL ?>/jobs/<?= $job['id'] ?>"><?= htmlspecialchars($job['title']) ?></a>
                    </h3>
                    <div class="job-company mb-2">
                      <?= htmlspecialchars($job['company']) ?> &middot; <?= htmlspecialchars($job['location'] ?: 'Remote') ?>
                      <?php if (!empty($job['is_remote'])): ?>
                        &middot; <span class="text-dark fw-medium">Remote</span>
                      <?php endif; ?>
                    </div>
                    <div class="d-flex flex-wrap gap-1">
                      <?php foreach (array_slice($skills, 0, 5) as $s): ?>
                        <span class="hp-skill-chip"><?= htmlspecialchars($s) ?></span>
                      <?php endforeach; ?>
                    </div>
                  </div>
                </div>

                <div class="d-flex flex-column align-items-md-end gap-2 flex-shrink-0">
                  <span class="hp-match-pill <?= $matchClass ?>"><?= $matchScore ?>% Match</span>
                  <div class="d-flex gap-2">
                    <a href="<?= BASE_URL ?>/emails/create?job_id=<?= $job['id'] ?>" class="btn btn-outline-primary btn-sm">
                      <i class="bi bi-envelope me-1"></i>Draft Email
                    </a>
                    <a href="<?= BASE_URL ?>/jobs/<?= $job['id'] ?>" class="btn btn-primary btn-sm">Inspect</a>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <div class="hp-card">
      <div class="hp-card-header">
        <h2 class="hp-card-title">Recent Applications</h2>
        <a href="<?= BASE_URL ?>/applications" class="small fw-semibold">Full pipeline <i class="bi bi-arrow-right ms-1"></i></a>
      </div>
      <div class="hp-card-body p-0">
        <?php if (empty($recentApps)): ?>
          <div class="empty-state py-4">
            <div class="empty-icon"><i class="bi bi-kanban"></i></div>
            <div class="empty-title">No applications tracked yet</div>
            <div class="empty-desc">Save or apply to a job opening to track progress here.</div>
          </div>
        <?php else: ?>
          <div class="table-responsive">
            <table class="hp-table">
              <thead>
                <tr>
                  <th>Role &amp; Company</th>
                  <th>Location</th>
                  <th>Status</th>
                  <th>Updated</th>
                  <th class="text-end">Details</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($recentApps as $app): ?>
                  <tr>
                    <td>
                      <div class="fw-semibold text-dark"><?= htmlspecialchars($app['job_title'] ?? 'Position') ?></div>
                      <div class="small text-muted"><?= htmlspecialchars($app['job_company'] ?? '') ?></div>
                    </td>
                    <td class="small text-muted"><?= htmlspecialchars($app['job_location'] ?: 'Remote') ?></td>
                    <td>
                      <span class="status-pill pill-<?= htmlspecialchars($app['status']) ?>">
                        <?= ucfirst(str_replace('_', ' ', $app['status'])) ?>
                      </span>
                    </td>
                    <td class="small text-muted mono-num"><?= date('M d, Y', strtotime($app['updated_at'])) ?></td>
                    <td class="text-end">
                      <a href="<?= BASE_URL ?>/applications/<?= $app['id'] ?>" class="btn btn-sm btn-ghost" aria-label="View application">
                        <i class="bi bi-chevron-right"></i>
                      </a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Right Rail: Profile Readiness + Shortcuts -->
  <div class="col-lg-4">
    <div class="hp-card p-4 mb-4">
      <div class="d-flex justify-content-between align-items-baseline mb-2">
        <h2 class="hp-card-title">Profile Readiness</h2>
        <span class="mono-num fw-bold text-primary small"><?= $readinessPct ?>%</span>
      </div>
      <div class="hp-progress-track mb-3">
        <div class="hp-progress-fill" style="width: <?= max(8, $readinessPct) ?>%;"></div>
      </div>
      <p class="small text-muted mb-3">
        Keep your skills, experience level, work mode, and primary resume updated to sharpen match accuracy and AI drafts.
      </p>
      <div class="d-flex flex-column gap-2">
        <a href="<?= BASE_URL ?>/onboarding" class="btn btn-primary btn-sm">
          <i class="bi bi-chat-square-text me-1"></i> Run AI Profile Inquiry
        </a>
        <a href="<?= BASE_URL ?>/profile" class="btn btn-outline-secondary btn-sm">
          Edit Profile Manually
        </a>
      </div>
    </div>

    <div class="hp-card p-4">
      <h2 class="hp-card-title mb-3">Workspace Shortcuts</h2>
      <div class="d-flex flex-column gap-2">
        <a href="<?= BASE_URL ?>/resume" class="hp-shortcut-link">
          <span><i class="bi bi-file-earmark-text me-2 text-muted"></i>Manage Uploaded Resumes</span>
          <i class="bi bi-arrow-right text-muted"></i>
        </a>
        <a href="<?= BASE_URL ?>/emails/create" class="hp-shortcut-link">
          <span><i class="bi bi-pencil-square me-2 text-muted"></i>Draft Cover Letter</span>
          <i class="bi bi-arrow-right text-muted"></i>
        </a>
        <a href="<?= BASE_URL ?>/applications" class="hp-shortcut-link">
          <span><i class="bi bi-kanban me-2 text-muted"></i>Update Application Status</span>
          <i class="bi bi-arrow-right text-muted"></i>
        </a>
        <a href="<?= BASE_URL ?>/about" class="hp-shortcut-link">
          <span><i class="bi bi-info-circle me-2 text-muted"></i>About &amp; Author Info</span>
          <i class="bi bi-arrow-right text-muted"></i>
        </a>
      </div>
    </div>
  </div>
</div>
