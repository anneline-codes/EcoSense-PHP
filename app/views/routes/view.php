<?php
$pageTitle = 'Collection Routes';
ob_start();
?>
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.75rem;flex-wrap:wrap;gap:1rem">
  <div>
    <h2 style="font-size:1.4rem;font-weight:700">Collection Routes</h2>
    <p class="text-muted text-sm mt-1">Plan and track waste collection missions</p>
  </div>
</div>

<div class="grid2" style="align-items:start">

  <!-- Route list -->
  <div>
    <div class="card">
      <div class="card-head"><span class="card-title">Active Routes</span></div>
      <?php if (empty($routes)): ?>
        <p class="text-muted text-sm" style="padding:.5rem 0">No routes yet. Create one →</p>
      <?php else: ?>
      <?php foreach ($routes as $r): ?>
      <a href="/routes/view/<?= $r['id'] ?>" style="text-decoration:none;display:block">
      <div style="padding:1rem;border-radius:10px;background:var(--panel2);margin-bottom:.75rem;
                  border-left:4px solid <?= match($r['status']){'completed'=>'var(--green)','active'=>'var(--yellow)',default=>'var(--border)'} ?>;
                  transition:background .2s" onmouseover="this.style.background='#253344'" onmouseout="this.style.background='var(--panel2)'">
        <div style="display:flex;align-items:start;justify-content:space-between;margin-bottom:.5rem">
          <strong style="font-size:.95rem;color:var(--text)"><?= e($r['name']) ?></strong>
          <span class="badge <?= match($r['status']){'completed'=>'badge-success','active'=>'badge-warn',default=>'badge-muted'} ?>">
            <?= ucfirst(e($r['status'])) ?>
          </span>
        </div>
        <div class="text-sm text-muted" style="display:flex;gap:1rem;flex-wrap:wrap">
          <span>📍 <?= e($r['zone'] ?? 'General') ?></span>
          <span>🗑️ <?= $r['total_bins'] ?? 0 ?> bins</span>
          <?php if ($r['distance_km']): ?><span>📏 <?= $r['distance_km'] ?> km</span><?php endif; ?>
          <?php if ($r['driver_name']): ?><span>👤 <?= e($r['driver_name']) ?></span><?php endif; ?>
        </div>
        <?php if (($r['total_bins'] ?? 0) > 0): ?>
        <div style="margin-top:.75rem">
          <?php $pct = round(($r['done_bins']??0)/max(1,$r['total_bins'])*100); ?>
          <div style="display:flex;justify-content:space-between;font-size:.72rem;color:var(--muted);margin-bottom:.3rem">
            <span>Progress</span><span><?= $r['done_bins']??0 ?>/<?= $r['total_bins'] ?></span>
          </div>
          <div style="height:6px;background:var(--panel);border-radius:99px;overflow:hidden">
            <div style="height:100%;width:<?= $pct ?>%;background:var(--green);border-radius:99px"></div>
          </div>
        </div>
        <?php endif; ?>
      </div>
      </a>
      <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>

  <!-- Create form -->
  <div class="card">
    <div class="card-head"><span class="card-title">Create New Route</span></div>
    <form method="POST" action="/routes/create">
      <input type="hidden" name="_token" value="<?= csrf() ?>">
      <div class="form-group">
        <label>Route Name *</label>
        <input type="text" name="name" class="form-control" placeholder="West Zone — Morning Run" required>
      </div>
      <div class="form-group">
        <label>Zone / Area</label>
        <input type="text" name="zone" class="form-control" placeholder="Gasabo District">
      </div>
      <div class="form-group">
        <label>Assign Driver</label>
        <select name="driver_id" class="form-control">
          <option value="">— Unassigned —</option>
          <?php foreach ($drivers as $d): ?>
          <option value="<?= $d['id'] ?>"><?= e($d['full_name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Estimated Distance (km)</label>
        <input type="number" name="distance_km" class="form-control" placeholder="45" step="0.1" min="0">
      </div>
      <div class="form-group">
        <label>Select Bins to Collect *</label>
        <div style="max-height:200px;overflow-y:auto;background:var(--panel2);border:1px solid var(--border);
                    border-radius:var(--radius-sm);padding:.75rem;display:flex;flex-direction:column;gap:.5rem">
          <?php foreach ($bins as $b):
            $fc = $b['fill_level'] >= 80 ? 'var(--red)' : ($b['fill_level'] >= 50 ? 'var(--yellow)' : 'var(--green)');
          ?>
          <label style="display:flex;align-items:center;gap:.6rem;cursor:pointer;font-size:.83rem">
            <input type="checkbox" name="bins[]" value="<?= $b['id'] ?>">
            <span class="font-mono" style="color:var(--text)"><?= e($b['bin_id']) ?></span>
            <span class="text-muted">— <?= e($b['loc_name'] ?? '—') ?></span>
            <span style="margin-left:auto;font-size:.72rem;font-weight:600;color:<?= $fc ?>"><?= $b['fill_level'] ?>%</span>
          </label>
          <?php endforeach; ?>
        </div>
        <span style="font-size:.72rem;color:var(--muted)">Tip: prioritise bins above 80%</span>
      </div>
      <button type="submit" class="btn btn-primary w-full" style="margin-top:.5rem">Create Route</button>
    </form>
  </div>
</div>
<?php $pageContent = ob_get_clean(); require VIEWS . '/layout.php'; ?>