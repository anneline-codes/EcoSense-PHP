<?php
// Ensure config helpers are available
if (!function_exists('flash')) {
    require_once dirname(__DIR__) . '/../../config/config.php';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Create Account · EcoSense Rwanda</title>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{--g:#10d876;--bg:#0b1120;--panel:#111827;--p2:#1c2a3a;--bd:rgba(255,255,255,.08);--t:#e2e8f0;--m:#64748b}
body{font-family:'Sora',sans-serif;background:var(--bg);color:var(--t);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:1.5rem;position:relative;overflow:hidden}
.glow{position:fixed;pointer-events:none;border-radius:50%;filter:blur(120px);opacity:.12}
.glow1{width:500px;height:500px;background:#047857;top:-150px;left:-150px}
.glow2{width:300px;height:300px;background:#0ea5e9;bottom:-100px;right:-80px}
.card{background:var(--panel);border:1px solid var(--bd);border-radius:20px;padding:2.5rem;max-width:560px;width:100%;animation:up .5s ease}
@keyframes up{from{opacity:0;transform:translateY(24px)}to{opacity:1;transform:translateY(0)}}
.logo{display:flex;align-items:center;gap:.75rem;margin-bottom:2rem}
.logo-icon{width:44px;height:44px;border-radius:12px;background:linear-gradient(135deg,#047857,var(--g));display:flex;align-items:center;justify-content:center;font-size:1.4rem}
.logo h1{font-size:1.3rem;font-weight:700}.logo h1 span{color:var(--g)}
h2{font-size:1.6rem;font-weight:700;margin-bottom:.4rem}
.sub{font-size:.85rem;color:var(--m);margin-bottom:1.75rem}
.flash{padding:.75rem 1rem;border-radius:8px;font-size:.82rem;margin-bottom:1.25rem}
.flash.error{background:rgba(244,63,94,.1);color:#fb7185;border:1px solid rgba(244,63,94,.3)}
.grid{display:grid;grid-template-columns:1fr 1fr;gap:1rem}
.fg{display:flex;flex-direction:column;gap:.4rem}
.full{grid-column:1/-1}
.fg label{font-size:.78rem;font-weight:600;color:var(--m)}
.fg input,.fg select{background:var(--p2);border:1px solid var(--bd);color:var(--t);padding:.75rem 1rem;border-radius:10px;font-size:.88rem;font-family:inherit;transition:border-color .2s}
.fg input:focus,.fg select:focus{outline:none;border-color:var(--g)}
.fg select option{background:var(--p2)}
.hint{font-size:.72rem;color:var(--m);margin-top:.2rem}
.btn-full{margin-top:.5rem;padding:.85rem;background:var(--g);color:#0b1120;border:none;border-radius:10px;font-size:.95rem;font-weight:700;cursor:pointer;font-family:inherit;transition:all .2s;width:100%}
.btn-full:hover{background:#0ea56a;transform:translateY(-2px);box-shadow:0 8px 20px rgba(16,216,118,.3)}
.link-row{text-align:center;font-size:.82rem;color:var(--m);margin-top:1.25rem}
.link-row a{color:var(--g);text-decoration:none;font-weight:600}
@media(max-width:460px){.grid{grid-template-columns:1fr}}
</style>
</head>
<body>
<div class="glow glow1"></div>
<div class="glow glow2"></div>
<div class="card">
  <div class="logo">
    <div class="logo-icon">♻</div>
    <h1>Eco<span>Sense</span> Rwanda</h1>
  </div>
  <h2>Create your account</h2>
  <p class="sub">Join Rwanda's smart waste management network</p>
  <?php if($e=flash('error')): ?><div class="flash error"><?= $e ?></div><?php endif; ?>
  <form method="POST" action="/auth/register">
    <input type="hidden" name="_token" value="<?= csrf() ?>">
    <div class="grid">
      <div class="fg full">
        <label>Full Name</label>
        <input type="text" name="full_name" value="<?= e($old['full_name']??'') ?>" placeholder="MIZERO Anne Line" required>
      </div>
      <div class="fg">
        <label>Email Address</label>
        <input type="email" name="email" value="<?= e($old['email']??'') ?>" placeholder="you@ecosense.rw" required>
      </div>
      <div class="fg">
        <label>Username</label>
        <input type="text" name="username" value="<?= e($old['username']??'') ?>" placeholder="anne_line" required>
        <span class="hint">Minimum 3 characters</span>
      </div>
      <div class="fg">
        <label>Password</label>
        <input type="password" name="password" placeholder="••••••••" required>
        <span class="hint">Minimum 8 characters</span>
      </div>
      <div class="fg">
        <label>Confirm Password</label>
        <input type="password" name="confirm" placeholder="••••••••" required>
      </div>
    </div>
    <button type="submit" class="btn-full">Create Account →</button>
  </form>
  <div class="link-row">Already have an account? <a href="/auth/login">Sign in</a></div>
</div>
</body></html>