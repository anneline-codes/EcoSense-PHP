<?php /* bins/index.php */
$pageTitle = 'Smart Bins';
ob_start(); ?>
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.5rem;flex-wrap:wrap;gap:1rem">
  <div>
    <h2 style="font-size:1.4rem;font-weight:700">Smart Bins</h2>
    <p class="text-muted text-sm mt-1"><?= count($bins) ?> bins registered in the system</p>
  </div>
  <a href="/bins/create" class="btn btn-primary">+ New Bin</a>
</div>

<!-- Filter bar -->
<div style="display:flex;gap:.5rem;margin-bottom:1.25rem;flex-wrap:wrap">
  <?php foreach(['all'=>'All','active'=>'Active','maintenance'=>'Maintenance','full'=>'Full'] as $v=>$l): ?>
  <button class="btn btn-outline btn-sm filter-btn" data-filter="<?= $v ?>" onclick="filterBins(this,'<?= $v ?>')"><?= $l ?></button>
  <?php endforeach; ?>
  <input type="text" class="form-control" style="margin-left:auto;max-width:200px;padding:.4rem .75rem;font-size:.82rem" placeholder="Search bins…" oninput="liveSearch(this.value)">
</div>

<div class="card">
  <div class="tbl-wrap">
  <table id="bins-tbl">
    <thead>
      <tr>
        <th>Bin ID</th><th>Location</th><th>District</th><th>Type</th>
        <th>Capacity</th><th>Fill Level</th><th>Status</th><th>Last Update</th><th>Actions</th>
      </tr>
    </thead>
    <tbody>
    <?php foreach($bins as $b): $fc=fillClass($b['fill_level']); ?>
    <tr data-search="<?= e(strtolower($b['bin_id'].' '.($b['loc_name']??''))) ?>" data-status="<?= e($b['status']) ?>">
      <td class="font-mono fw-600"><?= e($b['bin_id']) ?></td>
      <td><?= e($b['loc_name']??'—') ?></td>
      <td class="text-muted text-sm"><?= e($b['district']??'—') ?></td>
      <td><span class="badge badge-muted"><?= ucfirst(e($b['bin_type'])) ?></span></td>
      <td class="font-mono text-sm"><?= $b['capacity'] ?>L</td>
      <td>
        <div class="fill-wrap <?= $fc ?>">
          <div class="fill-bar"><div class="fill-inner" style="width:<?= $b['fill_level'] ?>%"></div></div>
          <span class="fill-pct"><?= $b['fill_level'] ?>%</span>
        </div>
      </td>
      <td>
        <?php echo match($b['status']){
          'active'      => '<span class="badge badge-success">Active</span>',
          'maintenance' => '<span class="badge badge-warn">Maintenance</span>',
          'full'        => '<span class="badge badge-danger">Full</span>',
          default       => '<span class="badge badge-muted">'.e($b['status']).'</span>',
        }; ?>
      </td>
      <td class="text-sm text-muted"><?= timeAgo($b['updated_at']??$b['created_at']) ?></td>
      <td>
        <div style="display:flex;gap:.4rem">
          <a href="/bins/view/<?= $b['id'] ?>" class="btn btn-outline btn-sm">View</a>
          <a href="/bins/edit/<?= $b['id'] ?>" class="btn btn-outline btn-sm">Edit</a>
          <a href="/bins/delete/<?= $b['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this bin?')">✕</a>
        </div>
      </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  </div>
</div>
<script>
function filterBins(btn,f){
  document.querySelectorAll('.filter-btn').forEach(b=>b.classList.remove('btn-primary'));
  btn.classList.add('btn-primary');
  document.querySelectorAll('#bins-tbl tbody tr').forEach(r=>{
    r.style.display = (f==='all'||r.dataset.status===f)?'':'none';
  });
}
</script>
<?php $pageContent=ob_get_clean(); require VIEWS.'/layout.php'; ?>