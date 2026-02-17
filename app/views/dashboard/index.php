<?php
$pageTitle = 'Dashboard';
ob_start();
$trend = $trend ?? [];
$maxKg = max(1, ...array_column($trend, 'kg') ?: [1]);
?>

<!-- Stats -->
<div class="stats-row">
  <div class="stat">
    <div class="stat-icon si-green">🗑️</div>
    <div class="stat-body">
      <h3><?= $stats['active'] ?? 0 ?></h3>
      <p>Active Smart Bins</p>
      <div class="stat-trend trend-flat">↔ <?= $stats['total'] ?? 0 ?> total registered</div>
    </div>
  </div>
  <div class="stat">
    <div class="stat-icon si-yellow">⚖️</div>
    <div class="stat-body">
      <h3><?= number_format($stats['today_kg'] ?? 0, 1) ?><small style="font-size:.9rem">kg</small></h3>
      <p>Waste Collected Today</p>
      <div class="stat-trend trend-up">↑ Real-time tracking active</div>
    </div>
  </div>
  <div class="stat">
    <div class="stat-icon si-red">🔧</div>
    <div class="stat-body">
      <h3><?= $stats['maintenance'] ?? 0 ?></h3>
      <p>Under Maintenance</p>
      <div class="stat-trend <?= ($stats['maintenance']??0) > 5 ? 'trend-dn':'trend-flat' ?>">
        <?= ($stats['needs_collection']??0) ?> bins need collection
      </div>
    </div>
  </div>
  <div class="stat">
    <div class="stat-icon si-blue">📊</div>
    <div class="stat-body">
      <h3><?= $stats['avg_fill'] ?? 0 ?>%</h3>
      <p>Average Fill Level</p>
      <div class="stat-trend <?= ($stats['avg_fill']??0) >= 70 ? 'trend-dn':'trend-up' ?>">
        <?= ($stats['avg_fill']??0) >= 70 ? '↓ High — action needed' : '✓ Within normal range' ?>
      </div>
    </div>
  </div>
</div>

<!-- Alert summary bar -->
<?php if(($alertSummary['critical']??0) > 0): ?>
<div style="background:rgba(244,63,94,.08);border:1px solid rgba(244,63,94,.25);border-radius:10px;padding:.9rem 1.25rem;margin-bottom:1.5rem;display:flex;align-items:center;gap:1rem">
  <span style="font-size:1.25rem">🚨</span>
  <div style="flex:1">
    <strong style="color:#f43f5e"><?= $alertSummary['critical'] ?> critical alert<?= $alertSummary['critical']>1?'s':'' ?> require immediate attention</strong>
    <div class="text-sm text-muted mt-1"><?= $alertSummary['warning'] ?> warnings · <?= $alertSummary['info'] ?> info notices</div>
  </div>
  <a href="/alerts" class="btn btn-danger btn-sm">View All</a>
</div>
<?php endif; ?>

<!-- Main grid -->
<div class="grid2">
  <!-- Chart -->
  <div class="card">
    <div class="card-head">
      <span class="card-title">7-Day Collection Trend</span>
      <span class="badge badge-success">Live</span>
    </div>
    <?php if(empty($trend)): ?>
    <div style="height:220px;display:flex;align-items:center;justify-content:center;color:var(--m);font-size:.85rem">No collection data yet</div>
    <?php else: ?>
    <div class="chart-area">
      <?php foreach($trend as $t): $h = round($t['kg']/$maxKg*100); ?>
      <div class="chart-bar-wrap">
        <div class="chart-bar" style="height:<?= max(4,$h) ?>%"></div>
        <div class="chart-label"><?= date('D',strtotime($t['day'])) ?><br><span class="font-mono"><?= round($t['kg'],0) ?></span></div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>

  <!-- Fill Summary -->
  <div class="card">
    <div class="card-head"><span class="card-title">Fill Level Summary</span></div>
    <div style="display:flex;flex-direction:column;gap:1rem">
      <?php
      $fs = $fillSummary ?? ['low'=>0,'medium'=>0,'high'=>0];
      $total = max(1, array_sum($fs));
      foreach([['low','Normal (< 50%)','var(--green)'],['medium','Warning (50-80%)','var(--yellow)'],['high','Critical (≥ 80%)','var(--red)']] as [$k,$label,$color]):
        $pct = round($fs[$k]/$total*100);
      ?>
      <div>
        <div style="display:flex;justify-content:space-between;font-size:.82rem;margin-bottom:.35rem">
          <span><?= $label ?></span>
          <span class="font-mono" style="color:<?= $color ?>"><?= $fs[$k] ?> bins</span>
        </div>
        <div style="height:10px;background:var(--p2);border-radius:99px;overflow:hidden">
          <div style="height:100%;width:<?= $pct ?>%;background:<?= $color ?>;border-radius:99px;transition:width .8s ease"></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div style="margin-top:1.5rem;padding-top:1rem;border-top:1px solid var(--border)">
      <div class="card-head" style="padding:0;border:none;margin:0 0 .75rem">
        <span class="card-title" style="font-size:.9rem">Waste by Type (This Month)</span>
      </div>
      <?php foreach(($wasteTypes??[]) as $wt): ?>
      <div style="display:flex;align-items:center;gap:.5rem;margin-bottom:.5rem;font-size:.8rem">
        <div style="width:10px;height:10px;border-radius:50%;background:<?= e($wt['color']??'#10d876') ?>;flex-shrink:0"></div>
        <span style="flex:1"><?= e($wt['name']) ?></span>
        <span class="font-mono text-muted"><?= number_format($wt['total_kg'],1) ?>kg</span>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<!-- Critical Bins -->
<?php if(!empty($criticalBins)): ?>
<div class="card mt-3">
  <div class="card-head">
    <span class="card-title">⚠ Critical Bins</span>
    <a href="/bins" class="btn btn-outline btn-sm">All Bins →</a>
  </div>
  <div class="tbl-wrap">
  <table>
    <thead><tr><th>Bin ID</th><th>Location</th><th>Type</th><th>Fill Level</th><th>Action</th></tr></thead>
    <tbody>
    <?php foreach($criticalBins as $b): $fc=fillClass($b['fill_level']); ?>
    <tr data-search="<?= e($b['bin_id'].' '.$b['loc_name']) ?>">
      <td class="font-mono fw-600"><?= e($b['bin_id']) ?></td>
      <td><?= e($b['loc_name']??'—') ?></td>
      <td><span class="badge badge-muted"><?= ucfirst(e($b['bin_type'])) ?></span></td>
      <td>
        <div class="fill-wrap <?= $fc ?>">
          <div class="fill-bar"><div class="fill-inner" style="width:<?= $b['fill_level'] ?>%"></div></div>
          <span class="fill-pct"><?= $b['fill_level'] ?>%</span>
        </div>
      </td>
      <td><a href="/bins/view/<?= $b['id'] ?>" class="btn btn-sm btn-outline">Inspect</a></td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  </div>
</div>
<?php endif; ?>

<!-- Recent Alerts -->
<?php if(!empty($recentAlerts)): ?>
<div class="card mt-3">
  <div class="card-head">
    <span class="card-title">Recent Alerts</span>
    <a href="/alerts" class="btn btn-outline btn-sm">View All</a>
  </div>
  <?php foreach($recentAlerts as $a): ?>
  <div class="alert-card <?= e($a['severity']) ?>">
    <span style="font-size:1.3rem"><?= match($a['severity']){'critical'=>'🚨','warning'=>'⚠️',default=>'ℹ️'} ?></span>
    <div class="alert-meta">
      <strong><?= e($a['alert_type']) ?> — <?= e($a['loc_name']??'System') ?></strong>
      <p><?= e($a['message']) ?></p>
    </div>
    <span class="alert-time"><?= timeAgo($a['created_at']) ?></span>
  </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<?php
$pageContent = ob_get_clean();
require VIEWS . '/layout.php';