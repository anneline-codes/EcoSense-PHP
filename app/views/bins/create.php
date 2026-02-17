<?php
// ── Shared form rendering ─────────────────────────────────────
// This file is included by create and edit views.
// $bin is null for create, populated for edit.
$isEdit     = !empty($bin);
$pageTitle  = $isEdit ? 'Edit Bin ' . e($bin['bin_id']) : 'New Smart Bin';
$formAction = $isEdit ? '/bins/edit/' . $bin['id'] : '/bins/create';
ob_start();
?>
<div style="display:flex;align-items:center;gap:1rem;margin-bottom:1.75rem">
  <a href="/bins" class="btn btn-outline btn-sm">← Back</a>
  <h2 style="font-size:1.4rem;font-weight:700"><?= $pageTitle ?></h2>
</div>

<div class="card" style="max-width:760px">
  <form method="POST" action="<?= $formAction ?>">
    <input type="hidden" name="_token" value="<?= csrf() ?>">

    <div class="form-grid">
      <?php if (!$isEdit): ?>
      <div class="form-group">
        <label>Bin ID *</label>
        <input type="text" name="bin_id" class="form-control" placeholder="SB-010" required
               pattern="[A-Za-z0-9\-]+" title="Letters, numbers, dashes only">
        <span style="font-size:.72rem;color:var(--muted)">Example: SB-010</span>
      </div>
      <?php endif; ?>

      <div class="form-group">
        <label>Location *</label>
        <select name="location_id" class="form-control" required>
          <option value="">— Select location —</option>
          <?php foreach($locs as $l): ?>
          <option value="<?= $l['id'] ?>"
            <?= ($isEdit && $bin['location_id']==$l['id']) ? 'selected' : '' ?>>
            <?= e($l['name']) ?> <?= $l['district'] ? '('.$l['district'].')' : '' ?>
          </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group">
        <label>Waste Type *</label>
        <select name="bin_type" class="form-control" required>
          <?php foreach(['mixed'=>'Mixed Waste','recyclable'=>'Recyclable','organic'=>'Organic','hazardous'=>'Hazardous'] as $v=>$l): ?>
          <option value="<?=$v?>" <?= ($isEdit && $bin['bin_type']===$v)?'selected':'' ?>><?=$l?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <?php if (!$isEdit): ?>
      <div class="form-group">
        <label>Capacity (litres) *</label>
        <input type="number" name="capacity" class="form-control" placeholder="240" min="50" max="1000" required
               value="240">
      </div>
      <div class="form-group">
        <label>Installation Date</label>
        <input type="date" name="installation_date" class="form-control" value="<?= date('Y-m-d') ?>">
      </div>
      <?php else: ?>
      <div class="form-group">
        <label>Fill Level (%)</label>
        <input type="number" name="fill_level" class="form-control" min="0" max="100"
               value="<?= $bin['fill_level'] ?>">
      </div>
      <div class="form-group">
        <label>Status</label>
        <select name="status" class="form-control">
          <?php foreach(['active','maintenance','full','inactive'] as $s): ?>
          <option value="<?=$s?>" <?= $bin['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <?php endif; ?>
    </div>

    <div style="display:flex;gap:.75rem;margin-top:1.5rem">
      <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Save Changes' : 'Add Smart Bin' ?></button>
      <a href="/bins" class="btn btn-outline">Cancel</a>
    </div>
  </form>
</div>
<?php $pageContent = ob_get_clean(); require VIEWS . '/layout.php'; ?>