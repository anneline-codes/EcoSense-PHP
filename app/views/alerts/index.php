<?php
$pageTitle = 'Alerts';
ob_start();
?>
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.75rem;flex-wrap:wrap;gap:1rem">
  <div>
    <h2 style="font-size:1.4rem;font-weight:700">System Alerts</h2>
    <p class="text-muted text-sm mt-1">Real-time monitoring notifications</p>
  </div>
</div>

<!-- Summary row -->
<div class="stats-row" style="margin-bottom:1.5rem">
  <div class="stat">
    <div class="stat-icon si-red">🚨</div>
    <div class="stat-body"><h3><?= $summary['critical'] ?? 0 ?></h3><p>Critical</p></div>
  </div>
  <div class="stat">
    <div class="stat-icon si-yellow">⚠️</div>
    <div class="stat-body"><h3><?= $summary['warning'] ?? 0 ?></h3><p>Warnings</p></div>
  </div>
  <div class="stat">
    <div class="stat-icon si-blue">ℹ️</div>
    <div class="stat-body"><h3><?= $summary['info'] ?? 0 ?></h3><p>Info</p></div>
  </div>
  <div class="stat">
    <div class="stat-icon si-green">✅</div>
    <div class="stat-body"><h3><?= $summary['total_active'] ?? 0 ?></h3><p>Total Active</p></div>
  </div>
</div>

<!-- Alert list -->
<div class="card">
  <div class="card-head">
    <span class="card-title">Active Alerts</span>
    <div class="actions">
      <select class="form-control" style="font-size:.8rem;padding:.35rem .65rem" onchange="filterSev(this.value)">
        <option value="all">All Severities</option>
        <option value="critical">Critical Only</option>
        <option value="warning">Warning Only</option>
        <option value="info">Info Only</option>
      </select>
    </div>
  </div>

  <?php if (empty($alerts)): ?>
    <div style="text-align:center;padding:3rem;color:var(--muted)">
      <div style="font-size:3rem;margin-bottom:1rem">✓</div>
      <strong>All clear!</strong>
      <p class="text-sm mt-1">No active alerts at this time</p>
    </div>
  <?php else: ?>
    <div id="alert-list">
    <?php foreach ($alerts as $a): ?>
    <div class="alert-card <?= e($a['severity']) ?>" data-sev="<?= e($a['severity']) ?>"
         style="position:relative;margin-bottom:.75rem">
      <span style="font-size:1.4rem;line-height:1">
        <?= match($a['severity']) { 'critical' => '🚨', 'warning' => '⚠️', default => 'ℹ️' } ?>
      </span>
      <div class="alert-meta" style="flex:1">
        <div style="display:flex;align-items:center;gap:.5rem;flex-wrap:wrap;margin-bottom:.3rem">
          <strong><?= e(str_replace('_', ' ', $a['alert_type'])) ?></strong>
          <span class="badge <?= severityClass($a['severity']) ?>"><?= e($a['severity']) ?></span>
          <?php if ($a['bin_code']): ?>
          <span class="badge badge-muted"><?= e($a['bin_code']) ?></span>
          <?php endif; ?>
        </div>
        <p><?= e($a['message']) ?></p>
        <?php if ($a['loc_name']): ?>
        <p class="text-xs text-muted" style="margin-top:.3rem">
          📍 <?= e($a['loc_name']) ?>
        </p>
        <?php endif; ?>
      </div>
      <div style="display:flex;flex-direction:column;align-items:flex-end;gap:.5rem">
        <span class="alert-time"><?= timeAgo($a['created_at']) ?></span>
        <a href="/alerts/resolve/<?= $a['id'] ?>" class="btn btn-outline btn-sm"
           onclick="return confirm('Mark as resolved?')">Resolve</a>
      </div>
    </div>
    <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>

<script>
function filterSev(v) {
  document.querySelectorAll('#alert-list .alert-card').forEach(el => {
    el.style.display = (v === 'all' || el.dataset.sev === v) ? '' : 'none';
  });
}
</script>
<?php $pageContent = ob_get_clean(); require VIEWS . '/layout.php'; ?>