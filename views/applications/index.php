<?php
/**
 * HirePilot AI — Job Application Tracker View (5-KPI Pipeline + CSV Export + Notes)
 * Author: Olied Ahmed Chowdhury (ID: 242-134-017, Batch: 7th)
 */

declare(strict_types=1);

use HirePilot\Core\Csrf;
use HirePilot\Helpers\BrandLogo;

$currentStatus = $_GET['status'] ?? '';
$statuses = [
    'applied'             => ['label' => 'Applied', 'icon' => 'bi-send'],
    'under_review'        => ['label' => 'Under Review', 'icon' => 'bi-hourglass-split'],
    'interview_scheduled' => ['label' => 'Interviewing', 'icon' => 'bi-calendar-check'],
    'offer_received'      => ['label' => 'Offer Received', 'icon' => 'bi-trophy'],
    'saved'               => ['label' => 'Saved', 'icon' => 'bi-bookmark'],
    'rejected'            => ['label' => 'Rejected', 'icon' => 'bi-x-circle'],
    'withdrawn'           => ['label' => 'Withdrawn', 'icon' => 'bi-arrow-return-left'],
];

$totalTracked   = array_sum($statusCounts);
$screeningCount = (int) ($statusCounts['under_review'] ?? 0);
$interviewCount = (int) ($statusCounts['interview_scheduled'] ?? 0);
$offerCount     = (int) ($statusCounts['offer_received'] ?? 0);
$draftsTotal    = (int) ($aiDraftsCount ?? 0);
?>
<div class="page-header">
  <div>
    <h1 class="page-title">Job Application Tracker</h1>
    <p class="page-subtitle">Track, update, and optimize every active job application and recruiter response</p>
  </div>
  <div class="d-flex align-items-center gap-2">
    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="exportApplicationsCsv()" <?= empty($applications) ? 'disabled' : '' ?>>
      <i class="bi bi-download me-1"></i>Export CSV
    </button>
    <a href="<?= BASE_URL ?>/jobs" class="btn btn-primary btn-sm">
      <i class="bi bi-plus-lg me-1"></i>Add Application
    </a>
  </div>
</div>

<!-- 5 KPI Summary Cards (Matching Reference 4) -->
<div class="hp-kpi-5 mb-4">
  <div class="stat-card">
    <div class="stat-top">
      <span class="stat-label">Total Tracked</span>
      <span class="stat-icon"><i class="bi bi-briefcase"></i></span>
    </div>
    <div class="stat-value"><?= $totalTracked ?></div>
    <div class="stat-sub">Applications tracked</div>
  </div>

  <div class="stat-card">
    <div class="stat-top">
      <span class="stat-label">Under Review</span>
      <span class="stat-icon"><i class="bi bi-hourglass-split"></i></span>
    </div>
    <div class="stat-value"><?= $screeningCount ?></div>
    <div class="stat-sub">Resume reviewed</div>
  </div>

  <div class="stat-card">
    <div class="stat-top">
      <span class="stat-label">Interviewing</span>
      <span class="stat-icon"><i class="bi bi-calendar-event"></i></span>
    </div>
    <div class="stat-value"><?= $interviewCount ?></div>
    <div class="stat-sub">Rounds scheduled</div>
  </div>

  <div class="stat-card">
    <div class="stat-top">
      <span class="stat-label">Offers</span>
      <span class="stat-icon"><i class="bi bi-award"></i></span>
    </div>
    <div class="stat-value"><?= $offerCount ?></div>
    <div class="stat-sub">Offers received</div>
  </div>

  <div class="stat-card">
    <div class="stat-top">
      <span class="stat-label">AI Drafts Generated</span>
      <span class="stat-icon"><i class="bi bi-stars"></i></span>
    </div>
    <div class="stat-value"><?= $draftsTotal ?></div>
    <div class="stat-sub">Letters &amp; outreach</div>
  </div>
</div>

<!-- Filter Pills + Quick Search -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div class="filter-pills">
    <a href="<?= BASE_URL ?>/applications" class="filter-pill <?= empty($currentStatus) ? 'active' : '' ?>">
      All (<span class="mono-num"><?= $totalTracked ?></span>)
    </a>
    <?php foreach ($statuses as $k => $meta): ?>
      <a href="<?= BASE_URL ?>/applications?status=<?= $k ?>" class="filter-pill <?= $currentStatus === $k ? 'active' : '' ?>">
        <?= $meta['label'] ?>
        <span class="mono-num opacity-75"><?= $statusCounts[$k] ?? 0 ?></span>
      </a>
    <?php endforeach; ?>
  </div>
</div>

<?php if (empty($applications)): ?>
  <div class="hp-card p-5 text-center">
    <div class="empty-icon"><i class="bi bi-kanban"></i></div>
    <div class="empty-title">No applications in this stage</div>
    <div class="empty-desc mb-3">
      Explore job openings to save opportunities, generate tailored cover letters, and track company responses.
    </div>
    <a href="<?= BASE_URL ?>/jobs" class="btn btn-primary btn-sm">Browse Job Listings</a>
  </div>
<?php else: ?>
  <div class="hp-card p-0">
    <div class="table-responsive">
      <table class="hp-table" id="applications-table">
        <thead>
          <tr>
            <th>Job &amp; Company</th>
            <th>Match Score</th>
            <th>Applied Date</th>
            <th>Stage &amp; Status</th>
            <th>Company Response &amp; Notes</th>
            <th>AI Outreach</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($applications as $app): ?>
            <?php
              $mScore = (int) ($app['match_score'] ?? 75);
              $mClass = $mScore >= 75 ? 'hp-match-high' : ($mScore >= 50 ? 'hp-match-mid' : 'hp-match-low');
              $noteText = trim((string) ($app['company_response'] ?: $app['custom_notes'] ?: ''));
            ?>
            <tr>
              <td>
                <div class="d-flex align-items-center gap-2">
                  <?= BrandLogo::company((string) ($app['job_company'] ?? 'Company'), 38) ?>
                  <div>
                    <div class="fw-bold">
                      <a href="<?= BASE_URL ?>/applications/<?= $app['id'] ?>" class="text-dark">
                        <?= htmlspecialchars($app['job_title']) ?>
                      </a>
                    </div>
                    <div class="small text-muted">
                      <?= htmlspecialchars($app['job_company']) ?> &middot;
                      <?= htmlspecialchars($app['job_location'] ?: 'Remote') ?>
                      <?= !empty($app['is_remote']) ? ' (Remote)' : '' ?>
                    </div>
                  </div>
                </div>
              </td>
              <td>
                <span class="hp-match-pill <?= $mClass ?>">
                  <i class="bi bi-stars"></i><?= $mScore ?>% Match
                </span>
              </td>
              <td class="small text-secondary mono-num text-nowrap">
                <?= $app['applied_at'] ? date('M d, Y', strtotime($app['applied_at'])) : 'Saved only' ?>
              </td>
              <td>
                <div class="dropdown d-inline-block">
                  <button class="status-pill pill-<?= htmlspecialchars($app['status']) ?> dropdown-toggle"
                          type="button" data-bs-toggle="dropdown" aria-expanded="false" id="btn-status-<?= $app['id'] ?>">
                    <?= ucfirst(str_replace('_', ' ', $app['status'])) ?>
                  </button>
                  <ul class="dropdown-menu hp-dropdown-menu">
                    <li><h6 class="dropdown-header">Update Stage</h6></li>
                    <?php foreach ($statuses as $stKey => $stMeta): ?>
                      <li>
                        <button type="button" class="dropdown-item d-flex align-items-center gap-2 <?= $app['status'] === $stKey ? 'active' : '' ?>"
                                onclick="changeAppStatus(<?= $app['id'] ?>, '<?= $stKey ?>', this)">
                          <i class="bi <?= $stMeta['icon'] ?>"></i> <?= $stMeta['label'] ?>
                        </button>
                      </li>
                    <?php endforeach; ?>
                  </ul>
                </div>
              </td>
              <td class="small text-secondary" style="max-width: 240px;">
                <div class="text-truncate" title="<?= htmlspecialchars($noteText) ?>">
                  <?= $noteText !== '' ? htmlspecialchars($noteText) : '<span class="text-muted">No notes logged yet</span>' ?>
                </div>
              </td>
              <td class="text-nowrap">
                <a href="<?= BASE_URL ?>/emails/create?job_id=<?= $app['job_id'] ?>" class="btn btn-sm btn-outline-secondary">
                  <i class="bi bi-pencil-square me-1"></i>Draft AI
                </a>
              </td>
              <td class="text-end text-nowrap">
                <a href="<?= BASE_URL ?>/applications/<?= $app['id'] ?>" class="btn btn-sm btn-outline-primary me-1">
                  View / Update
                </a>
                <form action="<?= BASE_URL ?>/applications/<?= $app['id'] ?>/delete" method="POST" class="d-inline">
                  <?= Csrf::field() ?>
                  <button type="button" class="btn btn-sm btn-outline-danger" title="Remove application"
                          onclick="confirmAppDelete(this.closest('form'))">
                    <i class="bi bi-trash"></i>
                  </button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php endif; ?>

<script>
async function changeAppStatus(appId, newStatus, itemEl) {
  const btn = document.getElementById(`btn-status-${appId}`);
  const prevHtml = btn.innerHTML;
  btn.disabled = true;
  btn.innerHTML = '<span class="hp-spinner me-1"></span>Saving...';

  try {
    const res = await Http.post(`<?= BASE_URL ?>/applications/${appId}/status`, {
      status: newStatus,
      _csrf_token: document.querySelector('meta[name="csrf-token"]')?.content
    });

    if (res.success) {
      btn.className = `status-pill pill-${newStatus} dropdown-toggle`;
      btn.textContent = res.readable;
      Toast.success(`Status updated to "${res.readable}"`);
      const menu = itemEl.closest('.dropdown-menu');
      menu.querySelectorAll('.dropdown-item').forEach(el => el.classList.remove('active'));
      itemEl.classList.add('active');
    } else {
      btn.innerHTML = prevHtml;
    }
  } catch (err) {
    btn.innerHTML = prevHtml;
    Toast.error(err.message || 'Failed to update status');
  } finally {
    btn.disabled = false;
  }
}

function confirmAppDelete(formEl) {
  confirmAction('Remove this application record from your tracker?', () => formEl.submit());
}

function exportApplicationsCsv() {
  const rows = [['Job Title', 'Company', 'Location', 'Status', 'Match Score', 'Applied Date']];
  <?php foreach ($applications as $app): ?>
    rows.push([
      <?= json_encode((string) ($app['job_title'] ?? '')) ?>,
      <?= json_encode((string) ($app['job_company'] ?? '')) ?>,
      <?= json_encode((string) ($app['job_location'] ?: 'Remote')) ?>,
      <?= json_encode(ucfirst(str_replace('_', ' ', (string) $app['status']))) ?>,
      <?= json_encode(((int) ($app['match_score'] ?? 75)) . '%') ?>,
      <?= json_encode($app['applied_at'] ? date('Y-m-d', strtotime($app['applied_at'])) : 'Saved') ?>
    ]);
  <?php endforeach; ?>
  const csv = rows.map(r => r.map(v => `"${String(v).replace(/"/g, '""')}"`).join(',')).join('\r\n');
  const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
  const link = document.createElement('a');
  link.href = URL.createObjectURL(blob);
  link.download = 'hirepilot_applications.csv';
  link.click();
  Toast.success('Exported applications to CSV.');
}
</script>
