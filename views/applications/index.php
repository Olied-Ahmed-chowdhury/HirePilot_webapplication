<?php
/**
 * HirePilot AI — Application Pipeline & Tracker View
 * Author: Olied Ahmed Chowdhury (ID: 242-134-017, Batch: 7th)
 */

declare(strict_types=1);

use HirePilot\Core\Csrf;

$currentStatus = $_GET['status'] ?? '';
$statuses = [
    'saved'               => ['label' => 'Saved', 'icon' => 'bi-bookmark'],
    'applied'             => ['label' => 'Applied', 'icon' => 'bi-send'],
    'under_review'        => ['label' => 'Under Review', 'icon' => 'bi-hourglass-split'],
    'interview_scheduled' => ['label' => 'Interviewing', 'icon' => 'bi-calendar-check'],
    'offer_received'      => ['label' => 'Offer Received', 'icon' => 'bi-trophy'],
    'rejected'            => ['label' => 'Rejected', 'icon' => 'bi-x-circle'],
    'withdrawn'           => ['label' => 'Withdrawn', 'icon' => 'bi-arrow-return-left'],
];
?>
<div class="page-header">
  <div>
    <h1 class="page-title">Application Pipeline</h1>
    <p class="page-subtitle">Track, update, and record company responses across every stage</p>
  </div>
  <a href="<?= BASE_URL ?>/jobs" class="btn btn-primary btn-sm">
    <i class="bi bi-search me-1"></i>Discover Jobs
  </a>
</div>

<!-- Pipeline Filter Pills -->
<div class="filter-pills mb-4">
  <a href="<?= BASE_URL ?>/applications" class="filter-pill <?= empty($currentStatus) ? 'active' : '' ?>">
    All (<span class="mono-num"><?= array_sum($statusCounts) ?></span>)
  </a>
  <?php foreach ($statuses as $k => $meta): ?>
    <a href="<?= BASE_URL ?>/applications?status=<?= $k ?>" class="filter-pill <?= $currentStatus === $k ? 'active' : '' ?>">
      <?= $meta['label'] ?>
      <span class="mono-num opacity-75"><?= $statusCounts[$k] ?? 0 ?></span>
    </a>
  <?php endforeach; ?>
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
      <table class="hp-table">
        <thead>
          <tr>
            <th>Company &amp; Role</th>
            <th>Location</th>
            <th>Type</th>
            <th>Pipeline Stage</th>
            <th>Applied Date</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($applications as $app): ?>
            <tr>
              <td>
                <div class="fw-semibold">
                  <a href="<?= BASE_URL ?>/applications/<?= $app['id'] ?>" class="text-dark">
                    <?= htmlspecialchars($app['job_title']) ?>
                  </a>
                </div>
                <div class="small text-muted"><?= htmlspecialchars($app['job_company']) ?></div>
              </td>
              <td class="small text-muted"><?= htmlspecialchars($app['job_location'] ?: 'Remote') ?></td>
              <td>
                <span class="hp-skill-chip"><?= ucfirst($app['job_type']) ?></span>
                <?php if ($app['is_remote']): ?>
                  <span class="hp-skill-chip">Remote</span>
                <?php endif; ?>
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
              <td class="small text-muted mono-num">
                <?= $app['applied_at'] ? date('M d, Y', strtotime($app['applied_at'])) : 'Not sent' ?>
              </td>
              <td class="text-end text-nowrap">
                <a href="<?= BASE_URL ?>/applications/<?= $app['id'] ?>" class="btn btn-sm btn-outline-primary me-1">
                  Details
                </a>
                <form action="<?= BASE_URL ?>/applications/<?= $app['id'] ?>/delete" method="POST" class="d-inline delete-app-form">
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
</script>
