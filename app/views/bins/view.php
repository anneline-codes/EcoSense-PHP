<?php
$pageTitle = 'Bin ' . e($bin['bin_id']);
ob_start();
$fc = fillClass($bin['fill_level']);
?>
<div style="display:flex;align-items:center;gap:1rem;margin-bottom:1.75rem;flex-wrap:wrap">
  <a href="/bins" class="btn btn-outline btn-sm">← Back</a>
  <div style="flex:1">
    <h2 style="font-size:1.4rem;font-weight:700" class="font-mono"><?= e($bin['bin_id']) ?></h2>
    <p class="text-muted text-sm"><?= e($bin['loc_name'] ?? '—') ?> · <?= e($bin['district'] ?? '') ?>, <?= e($bin['sector'] ?? '') ?></p>
  </div>
  <a href="/bins/edit/<?= $bin['id'] ?>" class="btn btn-outline btn-sm">Edit Bin</a>
</div>

<div class="grid2" style="margin-bottom:1.5rem">
  <!-- Left: details -->
  <div style="display:flex;flex-direction:column;gap:1.25rem">
    <div class="card">
      <div class="card-head"><span class="card-title">Fill Level</span></div>
      <div style="text-align:center;padding:1.5rem 0">
        <!-- SVG ring -->
        <?php $r=52; $circ=round(2*M_PI*$r,2); $off=round($circ*(1-$bin['fill_level']/100),2); ?>
        <svg width="140" height="140" class="ring">
          <circle class="ring-track" cx="70" cy="70" r="<?=$r?>" stroke-width="12"/>
          <circle class="ring-fill" cx="70" cy="70" r="<?=$r?>" stroke-width="12"
            stroke="<?= $bin['fill_level']>=90?'var(--red)':($bin['fill_level']>=75?'var(--yellow)':'var(--green)') ?>"
            stroke-dasharray="<?=$circ?>"
            stroke-dashoffset="<?=$off?>"/>
          <text x="70" y="70" text-anchor="middle" dominant-baseline="middle"
            fill="var(--text)" style="font-family:'JetBrains Mono',monospace;font-size:22px;font-weight:700"><?= $bin['fill_level'] ?>%</text>
        </svg>
        <p class="text-muted text-sm" style="margin-top:.5rem">
          <?= round($bin['capacity'] * $bin['fill_level'] / 100) ?>L of <?= $bin['capacity'] ?>L used
        </p>
        <?php if($bin['fill_level']>=80): ?>
        <a href="/alerts" class="btn btn-danger btn-sm" style="margin-top:.75rem">Requires Collection</a>
        <?php endif; ?>
      </div>
    </div>

    <div class="card">
      <div class="card-head"><span class="card-title">Bin Details</span></div>
      <table style="width:100%;font-size:.85rem;border-collapse:collapse">
        <?php $rows=[
          ['Bin ID',      e($bin['bin_id'])],
          ['Type',        ucfirst(e($bin['bin_type']))],
          ['Capacity',    $bin['capacity'].'L'],
          ['Status',      ucfirst(e($bin['status']))],
          ['Location',    e($bin['loc_name']??'—')],
          ['District',    e($bin['district']??'—')],
          ['Coordinates', ($bin['latitude']??'').' / '.($bin['longitude']??'')],
          ['Installed',   $bin['installation_date']??'—'],
          ['Last Emptied',timeAgo($bin['last_emptied']??null)],
          ['Battery',     ($bin['battery_level']??'N/A').($bin['battery_level']?'%':'')],
        ]; foreach($rows as [$k,$v]): ?>
        <tr style="border-bottom:1px solid var(--border)">
          <td style="padding:.65rem .5rem;color:var(--muted);width:45%"><?= $k ?></td>
          <td style="padding:.65rem .5rem;font-weight:500"><?= $v ?></td>
        </tr>
        <?php endforeach; ?>
      </table>
    </div>
  </div>

  <!-- Right: alerts + readings -->
  <div style="display:flex;flex-direction:column;gap:1.25rem">
    <div class="card">
      <div class="card-head"><span class="card-title">Active Alerts</span></div>
      <?php if(empty($alerts)): ?>
        <p class="text-muted text-sm" style="padding:.5rem 0">✓ No active alerts for this bin</p>
      <?php else: foreach($alerts as $a): ?>
        <div class="alert-card <?= e($a['severity']) ?>" style="margin-bottom:.5rem">
          <span><?= match($a['severity']){'critical'=>'🚨','warning'=>'⚠️',default=>'ℹ️'} ?></span>
          <div class="alert-meta">
            <strong><?= e($a['alert_type']) ?></strong>
            <p><?= e($a['message']) ?></p>
          </div>
          <span class="alert-time"><?= timeAgo($a['created_at']) ?></span>
        </div>
      <?php endforeach; endif; ?>
    </div>

    <div class="card">
      <div class="card-head"><span class="card-title">Sensor Readings</span></div>
      <?php if(empty($readings)): ?>
        <p class="text-muted text-sm" style="padding:.5rem 0">No sensor data recorded yet</p>
      <?php else: ?>
      <div class="tbl-wrap">
      <table>
        <thead><tr><th>Type</th><th>Value</th><th>Unit</th><th>Time</th></tr></thead>
        <tbody>
        <?php foreach($readings as $rd): ?>
        <tr>
          <td><?= e($rd['sensor_type']) ?></td>
          <td class="font-mono fw-600"><?= e($rd['value']) ?></td>
          <td class="text-muted text-sm"><?= e($rd['unit']??'') ?></td>
          <td class="text-muted text-sm"><?= timeAgo($rd['timestamp']) ?></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
      </div>
      <?php endif; ?>
    </div>

    <div class="card">
      <div class="card-head"><span class="card-title">Quick Update</span></div>
      <form method="POST" action="/bins/edit/<?= $bin['id'] ?>">
        <input type="hidden" name="_token" value="<?= csrf() ?>">
        <div class="form-group">
          <label class="form-group" style="gap:.4rem">Fill Level (%)</label>
          <input type="number" name="fill_level" class="form-control" min="0" max="100" value="<?= $bin['fill_level'] ?>" required>
        </div>
        <div class="form-group" style="margin-top:.75rem">
          <label>Status</label>
          <select name="status" class="form-control">
            <?php foreach(['active','maintenance','full','inactive'] as $s): ?>
            <option value="<?=$s?>" <?= $bin['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <button type="submit" class="btn btn-primary w-full" style="margin-top:1rem">Update Bin</button>
      </form>
    </div>
  </div>
</div>
<?php $pageContent = ob_get_clean(); require VIEWS . '/layout.php'; ?>