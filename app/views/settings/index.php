<?php
$pageTitle = 'Settings';
ob_start();
$u = currentUser();
?>
<div style="margin-bottom:1.75rem">
  <h2 style="font-size:1.4rem;font-weight:700">Settings</h2>
  <p class="text-muted text-sm mt-1">System configuration and account management</p>
</div>

<form method="POST" action="/settings/save">
<input type="hidden" name="_token" value="<?= csrf() ?>">

<div class="grid2" style="align-items:start">

  <!-- System settings -->
  <div style="display:flex;flex-direction:column;gap:1.25rem">
    <div class="card">
      <div class="card-head"><span class="card-title">⚙ System Configuration</span></div>
      <div style="display:flex;flex-direction:column;gap:1rem">
        <div class="form-group">
          <label>Alert Threshold (%)</label>
          <input type="number" name="alert_threshold" class="form-control"
                 value="<?= e($settings['alert_threshold'] ?? '80') ?>" min="50" max="100">
          <span style="font-size:.72rem;color:var(--muted)">Trigger an alert when a bin reaches this fill level</span>
        </div>
        <div class="form-group">
          <label>AI Accuracy Target (%)</label>
          <input type="number" name="ai_accuracy_target" class="form-control"
                 value="<?= e($settings['ai_accuracy_target'] ?? '85') ?>" min="50" max="100" step="0.1">
          <span style="font-size:.72rem;color:var(--muted)">Minimum confidence for AI waste classification</span>
        </div>
        <label style="display:flex;align-items:center;gap:.75rem;cursor:pointer;font-size:.88rem;padding:.5rem 0">
          <div style="position:relative;width:40px;height:22px">
            <input type="checkbox" name="realtime_notifications" value="true"
                   <?= ($settings['realtime_notifications']??'true')==='true'?'checked':'' ?>
                   style="opacity:0;width:0;height:0;position:absolute" id="rtn">
            <div id="rtn-track" style="width:40px;height:22px;border-radius:99px;background:var(--panel2);
                  border:1px solid var(--border);cursor:pointer;transition:.2s"
                  onclick="this.previousElementSibling.previousElementSibling.click();this.style.background=this.previousElementSibling.previousElementSibling.checked?'var(--green)':'var(--panel2)'"></div>
          </div>
          Real-time notifications
        </label>
        <label style="display:flex;align-items:center;gap:.75rem;cursor:pointer;font-size:.88rem;padding:.5rem 0">
          <div style="position:relative;width:40px;height:22px">
            <input type="checkbox" name="auto_optimize_routes" value="true"
                   <?= ($settings['auto_optimize_routes']??'true')==='true'?'checked':'' ?>
                   style="opacity:0;width:0;height:0;position:absolute">
            <div style="width:40px;height:22px;border-radius:99px;background:var(--green);
                  border:1px solid var(--border);cursor:pointer;transition:.2s"></div>
          </div>
          Auto-optimise collection routes
        </label>
      </div>
    </div>

    <div class="card">
      <div class="card-head"><span class="card-title">🌍 About EcoSense Rwanda</span></div>
      <table style="width:100%;font-size:.83rem;border-collapse:collapse">
        <?php $info=[
          ['Version',   APP_VERSION],
          ['Environment', ucfirst(APP_ENV)],
          ['Timezone',  'Africa/Kigali (UTC+2)'],
          ['Database',  DB_NAME],
          ['PHP',       phpversion()],
          ['Team',      'Rwanda Coding Academy'],
        ]; foreach($info as [$k,$v]): ?>
        <tr style="border-bottom:1px solid var(--border)">
          <td style="padding:.6rem .5rem;color:var(--muted)"><?= $k ?></td>
          <td style="padding:.6rem .5rem;font-family:'JetBrains Mono',monospace"><?= e($v) ?></td>
        </tr>
        <?php endforeach; ?>
      </table>
    </div>
  </div>

  <!-- Account settings -->
  <div style="display:flex;flex-direction:column;gap:1.25rem">
    <div class="card">
      <div class="card-head"><span class="card-title">👤 Account Profile</span></div>
      <div style="text-align:center;margin-bottom:1.5rem">
        <div style="width:72px;height:72px;border-radius:50%;background:linear-gradient(135deg,var(--green-dark),var(--green));
                    display:flex;align-items:center;justify-content:center;font-size:1.8rem;font-weight:700;
                    margin:0 auto .75rem">
          <?= strtoupper(substr($u['full_name'],0,1)) ?>
        </div>
        <strong><?= e($u['full_name']) ?></strong>
        <p class="text-sm text-muted"><?= e($u['email']) ?> · <?= ucfirst(e($u['role'])) ?></p>
      </div>
      <div style="display:flex;flex-direction:column;gap:1rem">
        <div class="form-group">
          <label>Full Name</label>
          <input type="text" name="full_name" class="form-control" value="<?= e($u['full_name']) ?>">
        </div>
        <div class="form-group">
          <label>New Password <span class="text-muted">(leave blank to keep current)</span></label>
          <input type="password" name="new_password" class="form-control" placeholder="Min 8 characters">
        </div>
        <div class="form-group">
          <label>Confirm New Password</label>
          <input type="password" name="confirm_password" class="form-control" placeholder="Repeat new password">
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-head"><span class="card-title">🔒 Security</span></div>
      <div style="display:flex;flex-direction:column;gap:.75rem;font-size:.85rem">
        <div style="display:flex;justify-content:space-between;padding:.65rem .75rem;background:var(--panel2);border-radius:8px">
          <span>Last Login</span>
          <span class="text-muted font-mono"><?= date('Y-m-d H:i') ?></span>
        </div>
        <div style="display:flex;justify-content:space-between;padding:.65rem .75rem;background:var(--panel2);border-radius:8px">
          <span>Session Timeout</span>
          <span class="text-muted">2 hours</span>
        </div>
        <div style="display:flex;justify-content:space-between;padding:.65rem .75rem;background:var(--panel2);border-radius:8px">
          <span>Role</span>
          <span class="badge badge-info"><?= ucfirst(e($u['role'])) ?></span>
        </div>
      </div>
    </div>
  </div>
</div>

<div style="margin-top:1.5rem;display:flex;gap:.75rem">
  <button type="submit" class="btn btn-primary">Save All Settings</button>
  <a href="/dashboard" class="btn btn-outline">Cancel</a>
</div>
</form>
<?php $pageContent = ob_get_clean(); require VIEWS . '/layout.php'; ?>