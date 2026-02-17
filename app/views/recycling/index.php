<?php
$pageTitle = 'Recycling Analysis';
ob_start();
$totalKg   = array_sum(array_column($breakdown ?? [], 'kg'));
$rate      = $rate ?? 0.0;
$compost   = $compost ?? 0.0;
$trendData = $trend ?? [];
$maxKg     = max(1, ...array_column($trendData, 'kg') ?: [1]);
?>
<div style="margin-bottom:1.75rem">
  <h2 style="font-size:1.4rem;font-weight:700">Recycling & Circular Economy</h2>
  <p class="text-muted text-sm mt-1">Monthly breakdown · Kigali waste streams</p>
</div>

<div class="stats-row">
  <div class="stat">
    <div class="stat-icon si-green">♻️</div>
    <div class="stat-body">
      <h3><?= $rate ?>%</h3>
      <p>Recycling Rate (30 days)</p>
      <div class="stat-trend <?= $rate >= 10 ? 'trend-up':'trend-dn' ?>">
        <?= $rate >= 10 ? '↑ Above target' : '↓ Below 10% target' ?>
      </div>
    </div>
  </div>
  <div class="stat">
    <div class="stat-icon si-blue">📦</div>
    <div class="stat-body">
      <h3><?= number_format($totalKg, 1) ?><small style="font-size:.9rem">kg</small></h3>
      <p>Recyclables This Month</p>
    </div>
  </div>
  <div class="stat">
    <div class="stat-icon si-yellow">🌱</div>
    <div class="stat-body">
      <h3><?= number_format($compost, 1) ?><small style="font-size:.9rem">kg</small></h3>
      <p>Estimated Compost</p>
      <div class="stat-trend trend-flat text-muted">~60% conversion from organic</div>
    </div>
  </div>
</div>

<div class="grid2">
  <!-- Breakdown table -->
  <div class="card">
    <div class="card-head"><span class="card-title">Material Breakdown</span></div>
    <?php if (empty($breakdown)): ?>
      <p class="text-muted text-sm">No collection data for this month yet</p>
    <?php else: ?>
    <div style="display:flex;flex-direction:column;gap:1rem">
      <?php foreach ($breakdown as $b):
        $color = $b['color'] ?? '#10d876';
        $pct   = (float)($b['pct'] ?? 0);
      ?>
      <div>
        <div style="display:flex;align-items:center;justify-content:space-between;font-size:.85rem;margin-bottom:.4rem">
          <div style="display:flex;align-items:center;gap:.5rem">
            <div style="width:10px;height:10px;border-radius:50%;background:<?= e($color) ?>"></div>
            <span class="fw-600"><?= e($b['name']) ?></span>
          </div>
          <div style="display:flex;gap:1rem;color:var(--muted)">
            <span class="font-mono"><?= number_format($b['kg'] ?? 0, 1) ?>kg</span>
            <span class="font-mono" style="min-width:40px;text-align:right"><?= $pct ?>%</span>
          </div>
        </div>
        <div style="height:8px;background:var(--panel2);border-radius:99px;overflow:hidden">
          <div style="height:100%;width:<?= $pct ?>%;background:<?= e($color) ?>;border-radius:99px;
                      transition:width 1s ease;animation:grow .8s ease"></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>

  <!-- Weekly trend chart -->
  <div class="card">
    <div class="card-head"><span class="card-title">7-Day Collection Trend</span></div>
    <?php if (empty($trendData)): ?>
      <div style="height:220px;display:flex;align-items:center;justify-content:center;color:var(--m)">
        <p class="text-sm">No data available</p>
      </div>
    <?php else: ?>
    <div class="chart-area">
      <?php foreach ($trendData as $t):
        $h = round((float)$t['kg'] / $maxKg * 100);
      ?>
      <div class="chart-bar-wrap">
        <div class="chart-bar" style="height:<?= max(4, $h) ?>%"></div>
        <div class="chart-label">
          <?= date('D', strtotime($t['day'])) ?><br>
          <span class="font-mono"><?= round($t['kg']) ?></span>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</div>

<!-- Circular Economy info panel -->
<div class="card mt-3">
  <div class="card-head"><span class="card-title">♻ Circular Economy Pipeline</span></div>
  <div class="grid3">
    <div style="text-align:center;padding:1.5rem;background:var(--panel2);border-radius:10px">
      <div style="font-size:2rem;margin-bottom:.5rem">🗑️</div>
      <strong>Collection</strong>
      <p class="text-sm text-muted mt-1">AI cameras classify waste at source. Fill sensors trigger pickups.</p>
    </div>
    <div style="text-align:center;padding:1.5rem;background:var(--panel2);border-radius:10px">
      <div style="font-size:2rem;margin-bottom:.5rem">🏭</div>
      <strong>Sorting & Processing</strong>
      <p class="text-sm text-muted mt-1">Materials sorted by type. Recyclables sent to processing facilities.</p>
    </div>
    <div style="text-align:center;padding:1.5rem;background:var(--panel2);border-radius:10px">
      <div style="font-size:2rem;margin-bottom:.5rem">🌾</div>
      <strong>Compost to Farmers</strong>
      <p class="text-sm text-muted mt-1">Organic waste converted to compost, distributed to local farmers.</p>
    </div>
  </div>
</div>

<style>
@keyframes grow { from{width:0} to{width:var(--w)} }
</style>
<?php $pageContent = ob_get_clean(); require VIEWS . '/layout.php'; ?>