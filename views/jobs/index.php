<?php
/**
 * HirePilot AI — Job Discovery View
 * Author: Olied Ahmed Chowdhury (ID: 242-134-017, Batch: 7th)
 */

declare(strict_types=1);

use HirePilot\Core\Csrf;
use HirePilot\Helpers\BrandLogo;

$q           = htmlspecialchars($_GET['q'] ?? '');
$currentType = $_GET['job_type'] ?? '';
$isRemote    = $_GET['is_remote'] ?? '';
$minMatch    = (int) ($_GET['min_match'] ?? 0);
?>
<div class="page-header">
  <div>
    <h1 class="page-title">Job Discovery</h1>
    <p class="page-subtitle">
      Live ATS &amp; LinkedIn openings ranked against your profile skills
      (<span class="mono-num fw-semibold text-dark"><?= (int) ($liveCount ?? 0) ?></span> live jobs synced)
    </p>
  </div>
  <div class="d-flex flex-wrap gap-2">
    <button type="button" class="btn btn-outline-secondary btn-sm" id="btn-sync-live" onclick="syncLiveJobs()">
      <i class="bi bi-arrow-repeat me-1"></i>Sync Live Jobs
    </button>
    <button type="button" class="btn btn-primary btn-sm" id="btn-match-resume" onclick="matchResumeLinkedIn()">
      <i class="bi bi-linkedin me-1"></i>Match My Resume
    </button>
  </div>
</div>

<div id="live-sync-status" class="alert alert-info py-2 px-3 small d-none mb-3"></div>

<!-- Search & Filter Bar (Debounced Search) -->
<div class="hp-card p-3 mb-3">
  <form action="<?= BASE_URL ?>/jobs" method="GET" id="jobs-filter-form" class="row g-2 align-items-center">
    <div class="col-md-4">
      <div class="input-group-icon">
        <i class="bi bi-search"></i>
        <input type="text" name="q" id="jobs-search-input" class="form-control"
               placeholder="Search title, company, skill, or city..." value="<?= $q ?>">
      </div>
    </div>
    <div class="col-md-2">
      <select name="job_type" class="form-select" onchange="this.form.submit()">
        <option value="">All Types</option>
        <option value="full-time" <?= $currentType === 'full-time' ? 'selected' : '' ?>>Full-Time</option>
        <option value="part-time" <?= $currentType === 'part-time' ? 'selected' : '' ?>>Part-Time</option>
        <option value="contract" <?= $currentType === 'contract' ? 'selected' : '' ?>>Contract</option>
        <option value="internship" <?= $currentType === 'internship' ? 'selected' : '' ?>>Internship</option>
      </select>
    </div>
    <div class="col-md-2">
      <select name="is_remote" class="form-select" onchange="this.form.submit()">
        <option value="">Any Mode</option>
        <option value="1" <?= $isRemote === '1' ? 'selected' : '' ?>>Remote Only</option>
        <option value="0" <?= $isRemote === '0' ? 'selected' : '' ?>>On-site / Hybrid</option>
      </select>
    </div>
    <div class="col-md-2">
      <select name="min_match" class="form-select" onchange="this.form.submit()">
        <option value="0" <?= $minMatch === 0 ? 'selected' : '' ?>>Any Match %</option>
        <option value="60" <?= $minMatch === 60 ? 'selected' : '' ?>>60%+ Match</option>
        <option value="80" <?= $minMatch === 80 ? 'selected' : '' ?>>80%+ Match</option>
      </select>
    </div>
    <div class="col-md-2 d-flex gap-2">
      <button type="submit" class="btn btn-primary w-100">Apply</button>
      <?php if (!empty($q) || !empty($currentType) || $isRemote !== '' || $minMatch > 0): ?>
        <a href="<?= BASE_URL ?>/jobs" class="btn btn-outline-secondary" title="Clear filters"><i class="bi bi-x-lg"></i></a>
      <?php endif; ?>
    </div>
  </form>
</div>

<!-- Quick Filter Pills -->
<div class="filter-pills mb-4">
  <a href="<?= BASE_URL ?>/jobs" class="filter-pill <?= empty($currentType) && $isRemote === '' && $minMatch === 0 ? 'active' : '' ?>">All Jobs</a>
  <a href="<?= BASE_URL ?>/jobs?is_remote=1" class="filter-pill <?= $isRemote === '1' ? 'active' : '' ?>">Remote</a>
  <a href="<?= BASE_URL ?>/jobs?job_type=full-time" class="filter-pill <?= $currentType === 'full-time' ? 'active' : '' ?>">Full-Time</a>
  <a href="<?= BASE_URL ?>/jobs?job_type=contract" class="filter-pill <?= $currentType === 'contract' ? 'active' : '' ?>">Contract</a>
  <a href="<?= BASE_URL ?>/jobs?job_type=internship" class="filter-pill <?= $currentType === 'internship' ? 'active' : '' ?>">Internship</a>
  <a href="<?= BASE_URL ?>/jobs?min_match=75" class="filter-pill <?= $minMatch >= 75 ? 'active' : '' ?>">75%+ Match</a>
</div>

<?php if (empty($result['jobs'])): ?>
  <div class="hp-card p-5 text-center">
    <div class="empty-icon"><i class="bi bi-search"></i></div>
    <div class="empty-title">No matching jobs found</div>
    <div class="empty-desc mb-3">Try lowering the minimum match filter, adjusting keywords, or syncing fresh live openings.</div>
    <a href="<?= BASE_URL ?>/jobs" class="btn btn-outline-primary btn-sm">Reset Filters</a>
  </div>
<?php else: ?>
  <div class="row g-3 mb-4">
    <?php foreach ($result['jobs'] as $job): ?>
      <?php
        $matchScore = (int) ($job['match_score'] ?? 50);
        $matchClass = $matchScore >= 75 ? 'hp-match-high' : ($matchScore >= 50 ? 'hp-match-mid' : 'hp-match-low');
        $skills     = !empty($job['skills_required']) ? (is_string($job['skills_required']) ? (json_decode($job['skills_required'], true) ?: []) : $job['skills_required']) : [];
      ?>
      <div class="col-md-6 col-lg-4">
        <div class="job-card h-100 d-flex flex-column justify-content-between">
          <div>
            <div class="d-flex justify-content-between align-items-start mb-3">
              <?= BrandLogo::company((string) ($job['company'] ?? 'Company'), 44) ?>
              <div class="d-flex gap-1 align-items-center">
                <?php if (!empty($job['external_url'])): ?>
                  <span class="status-pill pill-active">Live</span>
                <?php endif; ?>
                <span class="hp-match-pill <?= $matchClass ?>"><?= $matchScore ?>%</span>
              </div>
            </div>

            <h3 class="job-title mb-1">
              <a href="<?= BASE_URL ?>/jobs/<?= $job['id'] ?>" onclick="openJobDrawer(<?= $job['id'] ?>); return false;">
                <?= htmlspecialchars($job['title']) ?>
              </a>
            </h3>
            <div class="job-company mb-2">
              <span class="fw-semibold text-dark"><?= htmlspecialchars($job['company']) ?></span> &middot;
              <span><?= htmlspecialchars($job['location'] ?: 'Remote') ?></span>
            </div>

            <div class="d-flex flex-wrap gap-1 mb-2">
              <span class="hp-skill-chip"><?= ucfirst($job['job_type']) ?></span>
              <?php if (!empty($job['is_remote'])): ?>
                <span class="hp-skill-chip">Remote</span>
              <?php endif; ?>
              <?php if (!empty($job['salary_min'])): ?>
                <span class="hp-skill-chip mono-num">
                  <?= number_format((float) $job['salary_min']) ?> <?= htmlspecialchars($job['salary_currency']) ?>
                </span>
              <?php endif; ?>
            </div>

            <?php if (!empty($skills)): ?>
              <div class="d-flex flex-wrap gap-1 mb-3">
                <?php foreach (array_slice($skills, 0, 4) as $skill): ?>
                  <span class="hp-skill-chip"><?= htmlspecialchars($skill) ?></span>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>

            <p class="text-muted small mb-3" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
              <?= htmlspecialchars(strip_tags($job['description'])) ?>
            </p>
          </div>

          <div class="pt-3 border-top d-flex gap-2 justify-content-between align-items-center">
            <a href="<?= BASE_URL ?>/emails/create?job_id=<?= $job['id'] ?>" class="btn btn-sm btn-outline-primary">Draft Email</a>
            <div class="d-flex gap-1">
              <?php if (!empty($job['external_url'])): ?>
                <a href="<?= htmlspecialchars($job['external_url']) ?>" target="_blank" rel="noopener noreferrer"
                   class="btn btn-sm btn-outline-secondary" title="Open original posting">
                  <i class="bi bi-box-arrow-up-right"></i>
                </a>
              <?php endif; ?>
              <button type="button" class="btn btn-sm btn-primary" onclick="openJobDrawer(<?= $job['id'] ?>)">
                Inspect
              </button>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <?php if ($result['total_pages'] > 1): ?>
    <nav class="d-flex justify-content-center mt-4" aria-label="Jobs pagination">
      <ul class="pagination pagination-sm">
        <?php for ($p = 1; $p <= $result['total_pages']; $p++): ?>
          <li class="page-item <?= $p === $result['page'] ? 'active' : '' ?>">
            <a class="page-link mono-num"
               href="<?= BASE_URL ?>/jobs?page=<?= $p ?>&q=<?= urlencode($q) ?>&job_type=<?= urlencode($currentType) ?>&is_remote=<?= urlencode($isRemote) ?>&min_match=<?= $minMatch ?>">
              <?= $p ?>
            </a>
          </li>
        <?php endfor; ?>
      </ul>
    </nav>
  <?php endif; ?>
<?php endif; ?>

<!-- Slide-Over Job Details Drawer -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="jobDetailDrawer" aria-labelledby="drawerJobTitle" style="width: 520px; max-width: 100vw;">
  <div class="offcanvas-header border-bottom">
    <div>
      <h5 class="offcanvas-title fw-bold mb-0" id="drawerJobTitle">Job Details</h5>
      <div class="small text-muted" id="drawerJobMeta">Loading...</div>
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body" id="drawerJobBody">
    <div class="text-center py-5 text-muted"><span class="hp-spinner me-2"></span>Loading opportunity...</div>
  </div>
</div>

<script>
(function () {
  const searchInput = document.getElementById('jobs-search-input');
  const filterForm  = document.getElementById('jobs-filter-form');
  if (searchInput && filterForm) {
    let timer = null;
    searchInput.addEventListener('input', () => {
      clearTimeout(timer);
      timer = setTimeout(() => filterForm.submit(), 450);
    });
  }
})();

async function openJobDrawer(jobId) {
  const drawerEl = document.getElementById('jobDetailDrawer');
  const titleEl  = document.getElementById('drawerJobTitle');
  const metaEl   = document.getElementById('drawerJobMeta');
  const bodyEl   = document.getElementById('drawerJobBody');
  const bsDrawer = bootstrap.Offcanvas.getOrCreateInstance(drawerEl);

  titleEl.textContent = 'Loading...';
  metaEl.textContent  = '';
  bodyEl.innerHTML    = '<div class="text-center py-5 text-muted"><span class="hp-spinner me-2"></span>Loading job details...</div>';
  bsDrawer.show();

  try {
    const data = await Http.get(`${window.BASE_URL}/jobs/${jobId}?format=json`);
    const job  = data.job;
    const score = parseInt(data.match_score || 50, 10);
    const scoreClass = score >= 75 ? 'hp-match-high' : (score >= 50 ? 'hp-match-mid' : 'hp-match-low');
    let skills = [];
    try {
      skills = typeof job.skills_required === 'string' ? JSON.parse(job.skills_required || '[]') : (job.skills_required || []);
    } catch (e) {}

    titleEl.textContent = job.title;
    metaEl.textContent  = `${job.company} · ${job.location || 'Remote'}`;

    const csrfField = `<input type="hidden" name="_csrf_token" value="${escHtml(document.querySelector('meta[name="csrf-token"]')?.content || '')}">`;

    bodyEl.innerHTML = `
      <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
        <span class="hp-match-pill ${scoreClass}">${score}% Match</span>
        <span class="hp-skill-chip">${escHtml(job.job_type || 'full-time')}</span>
        ${job.is_remote ? '<span class="hp-skill-chip">Remote</span>' : ''}
        ${job.salary_min ? `<span class="hp-skill-chip mono-num">${Number(job.salary_min).toLocaleString()} ${escHtml(job.salary_currency || 'USD')}</span>` : ''}
      </div>

      ${skills.length ? `
        <div class="mb-3">
          <div class="form-label mb-1">Required Skills</div>
          <div class="d-flex flex-wrap gap-1">${skills.map(s => `<span class="hp-skill-chip">${escHtml(s)}</span>`).join('')}</div>
        </div>
      ` : ''}

      <div class="mb-3">
        <div class="form-label mb-1">Description</div>
        <div class="small text-secondary" style="white-space: pre-line; line-height: 1.65;">${escHtml(job.description || '')}</div>
      </div>

      ${job.requirements ? `
        <div class="mb-4">
          <div class="form-label mb-1">Requirements</div>
          <div class="small text-secondary" style="white-space: pre-line; line-height: 1.65;">${escHtml(job.requirements)}</div>
        </div>
      ` : ''}

      <div class="border-top pt-3 d-flex flex-column gap-2">
        <a href="${window.BASE_URL}/emails/create?job_id=${job.id}" class="btn btn-primary w-100">
          <i class="bi bi-pencil-square me-1"></i>Draft AI Application
        </a>
        ${data.already_saved ? `
          <a href="${window.BASE_URL}/applications/${data.app_id}" class="btn btn-outline-primary w-100">
            View in Pipeline (${escHtml(String(data.app_status || 'saved').replace('_', ' '))})
          </a>
        ` : `
          <form action="${window.BASE_URL}/applications" method="POST">
            ${csrfField}
            <input type="hidden" name="job_id" value="${job.id}">
            <input type="hidden" name="status" value="saved">
            <button type="submit" class="btn btn-outline-secondary w-100">
              <i class="bi bi-bookmark me-1"></i>Save to Application Pipeline
            </button>
          </form>
        `}
        <div class="d-flex gap-2">
          <a href="${window.BASE_URL}/jobs/${job.id}" class="btn btn-outline-secondary btn-sm flex-fill">Open Full Page</a>
          ${job.external_url ? `<a href="${escHtml(job.external_url)}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-secondary btn-sm flex-fill">Original Listing <i class="bi bi-box-arrow-up-right ms-1"></i></a>` : ''}
        </div>
      </div>
    `;
  } catch (err) {
    bodyEl.innerHTML = `<div class="alert alert-danger small">${escHtml(err.message || 'Could not load job details.')}</div>`;
  }
}

async function runJobSync(endpoint, btnId, payload) {
  const btn = document.getElementById(btnId);
  const statusEl = document.getElementById('live-sync-status');
  const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
  const origHtml = btn.innerHTML;

  btn.disabled = true;
  btn.innerHTML = '<span class="hp-spinner me-1"></span>Syncing...';
  statusEl.className = 'alert alert-info py-2 px-3 small mb-3';
  statusEl.textContent = 'Connecting to live job API... please wait.';

  try {
    const res = await fetch(window.BASE_URL + endpoint, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
      body: JSON.stringify(Object.assign({ _csrf_token: csrf }, payload))
    });
    const data = await res.json();
    if (data.ok) {
      statusEl.className = 'alert alert-success py-2 px-3 small mb-3';
      statusEl.textContent = data.message + ' Refreshing list...';
      setTimeout(() => window.location.reload(), 800);
    } else {
      statusEl.className = 'alert alert-warning py-2 px-3 small mb-3';
      statusEl.textContent = data.message || data.error || 'Could not sync live jobs.';
      btn.disabled = false;
      btn.innerHTML = origHtml;
    }
  } catch (e) {
    statusEl.className = 'alert alert-danger py-2 px-3 small mb-3';
    statusEl.textContent = 'Network error while contacting job API.';
    btn.disabled = false;
    btn.innerHTML = origHtml;
  }
}

function syncLiveJobs() {
  runJobSync('/jobs/sync', 'btn-sync-live', { q: <?= json_encode($_GET['q'] ?? '') ?> });
}

function matchResumeLinkedIn() {
  runJobSync('/jobs/match-resume', 'btn-match-resume', { keywords: <?= json_encode($resumeQuery ?? '') ?> });
}
</script>
