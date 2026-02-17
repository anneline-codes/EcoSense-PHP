<?php /* ---- app/views/auth/login.php ---- */
// Ensure config helpers are available
if (!function_exists('flash')) {
    require_once dirname(__DIR__) . '/../../config/config.php';
}
if (!str_ends_with(__FILE__, 'login.php')) { return; } ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Sign In · EcoSense Rwanda</title>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{--g:#10d876;--gd:#047857;--bg:#0b1120;--panel:#111827;--p2:#1c2a3a;--bd:rgba(255,255,255,.08);--t:#e2e8f0;--m:#64748b;--r:14px}
body{font-family:'Sora',sans-serif;background:var(--bg);color:var(--t);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:1.5rem;position:relative;overflow:hidden}
.glow{position:fixed;pointer-events:none;border-radius:50%;filter:blur(100px);opacity:.15}
.glow1{width:600px;height:600px;background:var(--gd);top:-200px;left:-200px}
.glow2{width:400px;height:400px;background:#0ea5e9;bottom:-150px;right:-100px}
.wrap{display:grid;grid-template-columns:1fr 1fr;max-width:920px;width:100%;background:var(--panel);border:1px solid var(--bd);border-radius:20px;overflow:hidden;position:relative;animation:up .5s ease}
@keyframes up{from{opacity:0;transform:translateY(24px)}to{opacity:1;transform:translateY(0)}}
.left{background:linear-gradient(145deg,#05421d,#0b6e3a,#0ea570);padding:3rem 2.5rem;display:flex;flex-direction:column;justify-content:space-between;position:relative;overflow:hidden}
.left::before{content:'';position:absolute;width:300px;height:300px;border:1px solid rgba(255,255,255,.1);border-radius:50%;top:-100px;right:-100px}
.left::after{content:'';position:absolute;width:200px;height:200px;border:1px solid rgba(255,255,255,.08);border-radius:50%;bottom:-80px;left:-60px}
.brand{position:relative;z-index:1}
.brand h1{font-size:2.2rem;font-weight:800;line-height:1.1;margin-bottom:.5rem}
.brand p{font-size:.875rem;opacity:.85;line-height:1.6}
.features{list-style:none;position:relative;z-index:1;margin-top:2rem}
.features li{display:flex;align-items:center;gap:.75rem;padding:.65rem 0;font-size:.85rem;opacity:0;animation:lft .5s ease forwards}
.features li:nth-child(1){animation-delay:.15s}.features li:nth-child(2){animation-delay:.25s}
.features li:nth-child(3){animation-delay:.35s}.features li:nth-child(4){animation-delay:.45s}
@keyframes lft{from{opacity:0;transform:translateX(-16px)}to{opacity:1;transform:none}}
.feat-dot{width:30px;height:30px;border-radius:8px;background:rgba(255,255,255,.18);display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:1rem}
.stats-row-sm{display:grid;grid-template-columns:repeat(3,1fr);gap:.75rem;margin-top:2.5rem;position:relative;z-index:1}
.mini-stat{background:rgba(0,0,0,.25);border-radius:10px;padding:.75rem;text-align:center;border:1px solid rgba(255,255,255,.1)}
.mini-stat strong{display:block;font-size:1.4rem;font-weight:700}
.mini-stat span{font-size:.65rem;opacity:.75}
.right{padding:3rem 2.5rem;display:flex;flex-direction:column;justify-content:center;gap:1.5rem}
.right h2{font-size:1.75rem;font-weight:700}
.right>p{font-size:.85rem;color:var(--m);margin-top:-.75rem}
.flash{padding:.8rem 1rem;border-radius:8px;font-size:.82rem;display:flex;gap:.5rem}
.flash.error{background:rgba(244,63,94,.1);color:#fb7185;border:1px solid rgba(244,63,94,.3)}
.flash.success{background:rgba(16,216,118,.1);color:#4ade80;border:1px solid rgba(16,216,118,.3)}
form{display:flex;flex-direction:column;gap:1.1rem}
.fg{display:flex;flex-direction:column;gap:.4rem}
.fg label{font-size:.78rem;font-weight:600;color:var(--m)}
.fg input{background:var(--p2);border:1px solid var(--bd);color:var(--t);padding:.75rem 1rem;border-radius:10px;font-size:.9rem;font-family:inherit;transition:border-color .2s}
.fg input:focus{outline:none;border-color:var(--g)}
.btn-full{padding:.85rem;background:var(--g);color:#0b1120;border:none;border-radius:10px;font-size:.95rem;font-weight:700;cursor:pointer;font-family:inherit;transition:all .2s}
.btn-full:hover{background:#0ea56a;transform:translateY(-2px);box-shadow:0 8px 20px rgba(16,216,118,.3)}
.link-row{text-align:center;font-size:.82rem;color:var(--m)}
.link-row a{color:var(--g);text-decoration:none;font-weight:600}
@media(max-width:720px){.wrap{grid-template-columns:1fr}.left{display:none}}
</style>
</head>
<body>
<div class="glow glow1"></div>
<div class="glow glow2"></div>
<div class="wrap">
  <div class="left">
    <div>
      <div class="brand">
        <h1>EcoSense<br>Rwanda</h1>
        <p>Smart Sensing for a Cleaner,<br>Greener World</p>
      </div>
      <ul class="features">
        <li><div class="feat-dot">🤖</div> AI-powered waste detection & classification</li>
        <li><div class="feat-dot">📡</div> Real-time IoT sensor monitoring</li>
        <li><div class="feat-dot">🗺️</div> Optimized collection route planning</li>
        <li><div class="feat-dot">♻️</div> Circular economy analytics</li>
      </ul>
    </div>
    <div class="stats-row-sm">
      <div class="mini-stat"><strong>30</strong><span>Active Bins</span></div>
      <div class="mini-stat"><strong>95%</strong><span>Uptime</span></div>
      <div class="mini-stat"><strong>4.2%</strong><span>Recycled</span></div>
    </div>
  </div>
  <div class="right">
    <div><h2>Welcome back</h2><p>Sign in to access your dashboard</p></div>
    <?php if($e=flash('error')): ?><div class="flash error">✕ <?= $e ?></div><?php endif; ?>
    <?php if($s=flash('success')): ?><div class="flash success">✓ <?= $s ?></div><?php endif; ?>
    <form method="POST" action="/auth/login">
      <input type="hidden" name="_token" value="<?= csrf() ?>">
      <div class="fg"><label>Username or Email</label><input type="text" name="login" placeholder="admin" required autofocus></div>
      <div class="fg"><label>Password</label><input type="password" name="password" placeholder="••••••••" required></div>
      <button type="submit" class="btn-full">Sign In →</button>
    </form>
    <div class="link-row">No account? <a href="/auth/register">Create one</a></div>
  </div>
</div>
</body></html>