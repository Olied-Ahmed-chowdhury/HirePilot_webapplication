<?php
/**
 * HirePilot AI — Editorial About & Author Page
 * Author: Olied Ahmed Chowdhury (ID: 242-134-017, Batch: 7th)
 */

declare(strict_types=1);

use HirePilot\Core\Auth;

$isLoggedIn = Auth::check();
?>
<div class="hp-about-container">
  <div class="hp-about-hero">
    <div class="hp-eyebrow">System Overview &amp; Technical Architecture</div>
    <h1 class="hp-about-title">HirePilot AI</h1>
    <p class="hp-about-lead">
      An AI-assisted job search, skill-matching, and application management system designed to help job seekers, students, and graduates organize every stage from discovery to offer.
    </p>
    <div class="d-flex flex-wrap gap-2 mt-4">
      <?php if ($isLoggedIn): ?>
        <a href="<?= BASE_URL ?>/dashboard" class="btn btn-primary">
          <i class="bi bi-arrow-left me-1"></i> Back to Workspace
        </a>
        <a href="<?= BASE_URL ?>/jobs" class="btn btn-outline-primary">Explore Jobs</a>
      <?php else: ?>
        <a href="<?= BASE_URL ?>/auth/login" class="btn btn-primary">
          Sign In to Workspace <i class="bi bi-arrow-right ms-1"></i>
        </a>
        <a href="<?= BASE_URL ?>/auth/register" class="btn btn-outline-primary">Create Account</a>
      <?php endif; ?>
    </div>
  </div>

  <div class="row g-4 mb-4">
    <div class="col-lg-7">
      <div class="hp-card p-4 h-100">
        <h2 class="hp-section-heading mb-3">Purpose &amp; Core Capabilities</h2>
        <p class="text-muted small mb-4">
          HirePilot AI replaces scattered spreadsheets and repetitive cover letter writing with a structured workspace that matches roles against candidate skills, drafts tailored outreach under explicit human approval, and tracks application progress end to end.
        </p>

        <div class="hp-cap-list">
          <div class="hp-cap-item">
            <div class="hp-cap-icon"><i class="bi bi-chat-square-text"></i></div>
            <div>
              <div class="fw-semibold text-dark small">Multi-Turn AI Profile Inquiry</div>
              <div class="text-muted small">Conversational onboarding extracts target roles, skills, work mode, and career goals with full manual editing fallback.</div>
            </div>
          </div>

          <div class="hp-cap-item">
            <div class="hp-cap-icon"><i class="bi bi-briefcase"></i></div>
            <div>
              <div class="fw-semibold text-dark small">Live Job Discovery &amp; Match Scoring</div>
              <div class="text-muted small">Syncs live ATS &amp; LinkedIn openings via Fantastic.jobs and Apify, scoring each role against candidate skills and preferences.</div>
            </div>
          </div>

          <div class="hp-cap-item">
            <div class="hp-cap-icon"><i class="bi bi-envelope-check"></i></div>
            <div>
              <div class="fw-semibold text-dark small">Two-Pane AI Drafting &amp; Approval Gate</div>
              <div class="text-muted small">Generates cover letters and outreach emails grounded in your uploaded resume, requiring explicit review and approval before transmission.</div>
            </div>
          </div>

          <div class="hp-cap-item">
            <div class="hp-cap-icon"><i class="bi bi-kanban"></i></div>
            <div>
              <div class="fw-semibold text-dark small">7-Stage Application Pipeline</div>
              <div class="text-muted small">Inline AJAX status transitions, interview scheduling, company feedback logs, and ownership-enforced records (IDOR protected).</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-5 d-flex flex-column gap-4">
      <div class="hp-card p-4">
        <div class="hp-eyebrow mb-2">Author &amp; Academic Submission</div>
        <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom">
          <div class="hp-author-avatar">OA</div>
          <div>
            <h3 class="h6 fw-bold mb-0 text-dark">Olied Ahmed Chowdhury</h3>
            <div class="small text-muted">7th Batch &middot; Software Engineering</div>
          </div>
        </div>

        <dl class="hp-meta-dl mb-0">
          <div>
            <dt>Student ID</dt>
            <dd class="mono-num">242-134-017</dd>
          </div>
          <div>
            <dt>Batch</dt>
            <dd>7th Batch</dd>
          </div>
          <div>
            <dt>Department</dt>
            <dd>Department of Software Engineering</dd>
          </div>
          <div>
            <dt>University</dt>
            <dd>Metropolitan University</dd>
          </div>
          <div>
            <dt>Specification</dt>
            <dd class="mono-num">SRS v1.3</dd>
          </div>
        </dl>
      </div>

      <div class="hp-card p-4">
        <h2 class="hp-section-heading mb-3">Technical Architecture</h2>
        <div class="hp-arch-grid">
          <div class="hp-arch-item">
            <span class="hp-arch-k">Backend</span>
            <span class="hp-arch-v">PHP 8+ OOP (MVC + Services)</span>
          </div>
          <div class="hp-arch-item">
            <span class="hp-arch-k">Database</span>
            <span class="hp-arch-v">MySQL + SQLite WAL Fallback</span>
          </div>
          <div class="hp-arch-item">
            <span class="hp-arch-k">Frontend</span>
            <span class="hp-arch-v">HTML5, CSS3, Bootstrap 5</span>
          </div>
          <div class="hp-arch-item">
            <span class="hp-arch-k">Async Layer</span>
            <span class="hp-arch-v">Vanilla JS Fetch (JSON + CSRF)</span>
          </div>
          <div class="hp-arch-item">
            <span class="hp-arch-k">AI &amp; Jobs API</span>
            <span class="hp-arch-v">Groq LLM, Fantastic.jobs, Apify</span>
          </div>
          <div class="hp-arch-item">
            <span class="hp-arch-k">Security</span>
            <span class="hp-arch-v">Bcrypt, CSRF, Session Regen, RBAC</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
