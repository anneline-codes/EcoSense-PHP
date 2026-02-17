<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle ?? 'Dashboard') ?> · EcoSense Rwanda</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
/* ── Reset & tokens ───────────────────────────────────────── */
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
  --bg:          #0b1120;
  --bg2:         #111827;
  --sidebar-w:   260px;
  --panel:       #161f2e;
  --panel2:      #1c2a3a;
  --border:      rgba(255,255,255,.07);
  --green:       #10d876;
  --green-dim:   #0b9e55;
  --green-dark:  #055c31;
  --yellow:      #facc15;
  --red:         #f43f5e;
  --blue:        #38bdf8;
  --text:        #e2e8f0;
  --muted:       #64748b;
  --radius:      14px;
  --radius-sm:   8px;
  --shadow:      0 4px 24px rgba(0,0,0,.4);
  --transition:  .2s ease;
}
html{scroll-behavior:smooth}
body{
  font-family:'Sora',sans-serif;
  background:var(--bg);
  color:var(--text);
  min-height:100vh;
  display:flex;
}

/* ── Scrollbar ───────────────────────────────────────────── */
::-webkit-scrollbar{width:6px}
::-webkit-scrollbar-track{background:var(--bg2)}
::-webkit-scrollbar-thumb{background:var(--green-dark);border-radius:99px}

/* ── Sidebar ─────────────────────────────────────────────── */
.sidebar{
  position:fixed;top:0;left:0;bottom:0;
  width:var(--sidebar-w);
  background:var(--panel);
  border-right:1px solid var(--border);
  display:flex;flex-direction:column;
  z-index:200;
  transition:transform var(--transition);
}
.sidebar-brand{
  padding:1.5rem 1.25rem 1rem;
  border-bottom:1px solid var(--border);
}
.brand-logo{
  display:flex;align-items:center;gap:.6rem;
  text-decoration:none;
}
.brand-icon{
  width:38px;height:38px;border-radius:10px;
  background:linear-gradient(135deg,var(--green-dark),var(--green));
  display:flex;align-items:center;justify-content:center;
  font-size:1.2rem;flex-shrink:0;
}
.brand-text{
  font-size:1.1rem;font-weight:700;color:var(--text);
  line-height:1.2;
}
.brand-text span{color:var(--green);display:block;font-size:.7rem;font-weight:500;letter-spacing:.08em;text-transform:uppercase}
.nav{flex:1;padding:1rem 0;overflow-y:auto}
.nav-section{
  padding:.25rem 1.25rem .1rem;
  font-size:.65rem;font-weight:600;
  color:var(--muted);text-transform:uppercase;letter-spacing:.12em;
  margin-top:.75rem;
}
.nav-link{
  display:flex;align-items:center;gap:.75rem;
  padding:.7rem 1.25rem;
  color:var(--muted);text-decoration:none;
  border-left:3px solid transparent;
  transition:all var(--transition);
  font-size:.875rem;font-weight:500;
  position:relative;
}
.nav-link:hover{color:var(--text);background:rgba(16,216,118,.06);border-left-color:rgba(16,216,118,.3)}
.nav-link.active{color:var(--green);background:rgba(16,216,118,.1);border-left-color:var(--green)}
.nav-link .icon{width:18px;height:18px;flex-shrink:0;opacity:.7}
.nav-link.active .icon{opacity:1}
.nav-badge{
  margin-left:auto;min-width:20px;height:20px;border-radius:99px;
  background:var(--red);color:#fff;font-size:.65rem;
  display:inline-flex;align-items:center;justify-content:center;padding:0 5px;
}
.sidebar-footer{
  padding:1rem 1.25rem;
  border-top:1px solid var(--border);
}
.user-card{
  display:flex;align-items:center;gap:.75rem;
  padding:.75rem;border-radius:var(--radius-sm);
  background:var(--panel2);cursor:default;
}
.user-avatar{
  width:36px;height:36px;border-radius:50%;flex-shrink:0;
  background:linear-gradient(135deg,var(--green-dark),var(--green));
  display:flex;align-items:center;justify-content:center;
  font-weight:700;font-size:.9rem;color:#fff;
}
.user-meta{flex:1;min-width:0}
.user-meta strong{display:block;font-size:.8rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.user-meta span{font-size:.7rem;color:var(--muted)}
.user-logout{color:var(--muted);text-decoration:none;font-size:.7rem;transition:color var(--transition)}
.user-logout:hover{color:var(--red)}

/* ── Topbar ──────────────────────────────────────────────── */
.topbar{
  position:fixed;top:0;left:var(--sidebar-w);right:0;height:64px;
  background:rgba(11,17,32,.85);
  backdrop-filter:blur(16px);
  border-bottom:1px solid var(--border);
  display:flex;align-items:center;gap:1rem;
  padding:0 2rem;z-index:100;
}
.topbar-title{font-size:1.15rem;font-weight:600;flex:1}
.topbar-title small{display:block;font-size:.72rem;color:var(--muted);font-weight:400}
.search-wrap{position:relative}
.search-wrap input{
  background:var(--panel2);border:1px solid var(--border);
  color:var(--text);padding:.5rem .75rem .5rem 2.2rem;
  border-radius:var(--radius-sm);font-size:.85rem;font-family:inherit;
  width:220px;transition:border-color var(--transition);
}
.search-wrap input:focus{outline:none;border-color:var(--green)}
.search-wrap svg{position:absolute;left:.65rem;top:50%;transform:translateY(-50%);width:14px;height:14px;color:var(--muted)}
.topbar-btn{
  width:38px;height:38px;border-radius:var(--radius-sm);
  border:1px solid var(--border);background:var(--panel2);
  display:flex;align-items:center;justify-content:center;
  cursor:pointer;text-decoration:none;color:var(--muted);
  transition:all var(--transition);position:relative;
}
.topbar-btn:hover{border-color:var(--green);color:var(--green)}
.alert-dot{
  position:absolute;top:6px;right:6px;
  width:8px;height:8px;border-radius:50%;
  background:var(--red);border:2px solid var(--bg);
}
#burger{display:none;background:none;border:none}

/* ── Main ────────────────────────────────────────────────── */
.main{
  margin-left:var(--sidebar-w);
  padding-top:64px;
  flex:1;min-height:100vh;
}
.page{padding:2rem}

/* ── Flash ───────────────────────────────────────────────── */
.flash{
  padding:.9rem 1.25rem;border-radius:var(--radius-sm);
  margin-bottom:1.5rem;font-size:.875rem;
  display:flex;align-items:flex-start;gap:.6rem;
  animation:slideDown .3s ease;
}
@keyframes slideDown{from{opacity:0;transform:translateY(-12px)}to{opacity:1;transform:translateY(0)}}
.flash.success{background:rgba(16,216,118,.1);border:1px solid rgba(16,216,118,.3);color:#4ade80}
.flash.error  {background:rgba(244,63,94,.1); border:1px solid rgba(244,63,94,.3); color:#fb7185}
.flash.info   {background:rgba(56,189,248,.1);border:1px solid rgba(56,189,248,.3);color:#7dd3fc}
.flash.warning{background:rgba(250,204,21,.1);border:1px solid rgba(250,204,21,.3);color:#fde047}

/* ── Cards ───────────────────────────────────────────────── */
.card{
  background:var(--panel);border:1px solid var(--border);
  border-radius:var(--radius);padding:1.5rem;
}
.card-head{
  display:flex;align-items:center;justify-content:space-between;
  margin-bottom:1.5rem;
  padding-bottom:1rem;border-bottom:1px solid var(--border);
}
.card-title{font-size:1rem;font-weight:600}
.card-head .actions{display:flex;gap:.5rem;align-items:center}

/* ── Stats row ───────────────────────────────────────────── */
.stats-row{
  display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));
  gap:1.25rem;margin-bottom:1.75rem;
}
.stat{
  background:var(--panel);border:1px solid var(--border);
  border-radius:var(--radius);padding:1.25rem;
  display:flex;align-items:center;gap:1rem;
  transition:transform var(--transition),border-color var(--transition);
}
.stat:hover{transform:translateY(-3px);border-color:rgba(255,255,255,.15)}
.stat-icon{
  width:52px;height:52px;border-radius:12px;
  display:flex;align-items:center;justify-content:center;font-size:1.5rem;flex-shrink:0;
}
.si-green{background:rgba(16,216,118,.15)}
.si-yellow{background:rgba(250,204,21,.15)}
.si-red{background:rgba(244,63,94,.15)}
.si-blue{background:rgba(56,189,248,.15)}
.stat-body h3{font-size:1.9rem;font-weight:700;line-height:1}
.stat-body p{font-size:.78rem;color:var(--muted);margin-top:.2rem}
.stat-trend{font-size:.72rem;margin-top:.35rem;display:flex;align-items:center;gap:.2rem}
.trend-up{color:var(--green)}.trend-dn{color:var(--red)}.trend-flat{color:var(--muted)}

/* ── Table ───────────────────────────────────────────────── */
.tbl-wrap{overflow-x:auto}
table{width:100%;border-collapse:collapse;font-size:.85rem}
thead th{
  padding:.75rem 1rem;text-align:left;
  font-size:.72rem;font-weight:600;letter-spacing:.06em;
  text-transform:uppercase;color:var(--muted);
  background:var(--panel2);border-bottom:1px solid var(--border);
}
thead th:first-child{border-radius:var(--radius-sm) 0 0 0}
thead th:last-child {border-radius:0 var(--radius-sm) 0 0}
tbody td{
  padding:.75rem 1rem;
  border-bottom:1px solid var(--border);
  vertical-align:middle;
}
tbody tr:last-child td{border-bottom:none}
tbody tr:hover{background:rgba(255,255,255,.025)}

/* ── Badges ──────────────────────────────────────────────── */
.badge{
  display:inline-block;padding:.28rem .7rem;
  border-radius:99px;font-size:.68rem;font-weight:600;
  text-transform:uppercase;letter-spacing:.05em;
}
.badge-success{background:rgba(16,216,118,.15);color:#4ade80;border:1px solid rgba(16,216,118,.3)}
.badge-warn   {background:rgba(250,204,21,.15); color:#fde047;border:1px solid rgba(250,204,21,.3)}
.badge-danger {background:rgba(244,63,94,.15);  color:#fb7185;border:1px solid rgba(244,63,94,.3)}
.badge-info   {background:rgba(56,189,248,.15); color:#7dd3fc;border:1px solid rgba(56,189,248,.3)}
.badge-muted  {background:rgba(100,116,139,.15);color:var(--muted);border:1px solid rgba(100,116,139,.3)}

/* ── Fill bar ────────────────────────────────────────────── */
.fill-wrap{display:flex;align-items:center;gap:.6rem;min-width:140px}
.fill-bar{flex:1;height:7px;background:var(--panel2);border-radius:99px;overflow:hidden}
.fill-inner{height:100%;border-radius:99px;transition:width .6s ease}
.fill-ok      .fill-inner{background:var(--green)}
.fill-warning .fill-inner{background:var(--yellow)}
.fill-critical .fill-inner{background:var(--red);animation:pulse-bar 1.4s infinite}
@keyframes pulse-bar{0%,100%{opacity:1}50%{opacity:.5}}
.fill-pct{font-size:.78rem;font-weight:600;min-width:32px;text-align:right;font-family:'JetBrains Mono',monospace}

/* ── Buttons ─────────────────────────────────────────────── */
.btn{
  display:inline-flex;align-items:center;gap:.45rem;
  padding:.55rem 1.1rem;border-radius:var(--radius-sm);
  font-size:.82rem;font-weight:600;cursor:pointer;
  border:1px solid transparent;text-decoration:none;
  transition:all var(--transition);font-family:inherit;
}
.btn-primary{background:var(--green);color:#0b1120;border-color:var(--green)}
.btn-primary:hover{background:var(--green-dim);border-color:var(--green-dim)}
.btn-outline{background:transparent;color:var(--text);border-color:var(--border)}
.btn-outline:hover{border-color:var(--green);color:var(--green)}
.btn-danger{background:rgba(244,63,94,.15);color:var(--red);border-color:rgba(244,63,94,.3)}
.btn-danger:hover{background:var(--red);color:#fff}
.btn-sm{padding:.35rem .75rem;font-size:.76rem}
.btn:disabled{opacity:.4;cursor:not-allowed;pointer-events:none}

/* ── Forms ───────────────────────────────────────────────── */
.form-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:1.25rem}
.form-group{display:flex;flex-direction:column;gap:.45rem}
.form-group label{font-size:.8rem;font-weight:600;color:var(--muted)}
.form-control{
  background:var(--panel2);border:1px solid var(--border);
  color:var(--text);padding:.7rem .9rem;border-radius:var(--radius-sm);
  font-size:.88rem;font-family:inherit;transition:border-color var(--transition);
}
.form-control:focus{outline:none;border-color:var(--green)}
.form-control::placeholder{color:var(--muted)}
select.form-control option{background:var(--panel2)}
textarea.form-control{resize:vertical;min-height:90px}

/* ── Alert rows ──────────────────────────────────────────── */
.alert-card{
  display:flex;gap:1rem;padding:1rem 1.25rem;
  border-radius:var(--radius-sm);margin-bottom:.75rem;
  background:var(--panel2);border-left:4px solid;
  transition:transform var(--transition);
}
.alert-card:hover{transform:translateX(4px)}
.alert-card.critical{border-color:var(--red)}
.alert-card.warning {border-color:var(--yellow)}
.alert-card.info    {border-color:var(--blue)}
.alert-meta{flex:1}
.alert-meta strong{display:block;font-size:.875rem;margin-bottom:.2rem}
.alert-meta p{font-size:.8rem;color:var(--muted);line-height:1.5}
.alert-time{font-size:.72rem;color:var(--muted);white-space:nowrap}

/* ── Chart placeholder ───────────────────────────────────── */
.chart-area{
  height:220px;border-radius:var(--radius-sm);
  background:var(--panel2);position:relative;overflow:hidden;
  display:flex;align-items:flex-end;gap:4px;padding:1rem .75rem .5rem;
}
.chart-bar-wrap{flex:1;display:flex;flex-direction:column;align-items:center;gap:.3rem}
.chart-bar{
  width:100%;border-radius:4px 4px 0 0;
  background:linear-gradient(to top,var(--green-dark),var(--green));
  min-height:4px;transition:height .8s cubic-bezier(.4,0,.2,1);
}
.chart-label{font-size:.62rem;color:var(--muted);text-align:center}

/* ── Map placeholder ─────────────────────────────────────── */
.map-ph{
  height:320px;border-radius:var(--radius-sm);
  background:var(--panel2);border:1px solid var(--border);
  display:flex;flex-direction:column;align-items:center;justify-content:center;
  color:var(--muted);gap:.75rem;
}
.map-ph svg{width:60px;height:60px;opacity:.25}
.map-ph p{font-size:.82rem;text-align:center;max-width:240px;line-height:1.6}

/* ── Progress ring ───────────────────────────────────────── */
.ring-wrap{display:flex;flex-direction:column;align-items:center;gap:.5rem}
.ring{transform:rotate(-90deg)}
.ring-track{fill:none;stroke:var(--panel2)}
.ring-fill{fill:none;stroke-linecap:round;transition:stroke-dashoffset .8s ease}
.ring-label{font-size:1.5rem;font-weight:700;font-family:'JetBrains Mono',monospace}
.ring-sub{font-size:.72rem;color:var(--muted)}

/* ── Responsive ──────────────────────────────────────────── */
@media(max-width:900px){
  .sidebar{transform:translateX(-100%)}
  .sidebar.open{transform:none}
  .main{margin-left:0}
  .topbar{left:0}
  #burger{display:flex}
  .search-wrap input{width:160px}
}
@media(max-width:540px){
  .page{padding:1rem}
  .stats-row{grid-template-columns:1fr 1fr}
  .topbar{padding:0 1rem}
}

/* ── Utility ─────────────────────────────────────────────── */
.grid2{display:grid;grid-template-columns:1fr 1fr;gap:1.25rem}
.grid3{display:grid;grid-template-columns:repeat(3,1fr);gap:1.25rem}
.flex{display:flex}.items-center{align-items:center}.gap-2{gap:.5rem}.gap-3{gap:.75rem}
.ml-auto{margin-left:auto}.mt-1{margin-top:.5rem}.mt-2{margin-top:1rem}.mt-3{margin-top:1.5rem}
.text-muted{color:var(--muted)}.text-green{color:var(--green)}.text-red{color:var(--red)}.text-yellow{color:var(--yellow)}
.font-mono{font-family:'JetBrains Mono',monospace}
.text-sm{font-size:.82rem}.text-xs{font-size:.72rem}
.fw-600{font-weight:600}.fw-700{font-weight:700}
.w-full{width:100%}
@media(max-width:900px){.grid2,.grid3{grid-template-columns:1fr}}
</style>
</head>
<body>

<!-- ── Sidebar ───────────────────────────────────────────── -->
<aside class="sidebar" id="sidebar">
  <div class="sidebar-brand">
    <a href="/dashboard" class="brand-logo">
      <div class="brand-icon">♻</div>
      <div class="brand-text">EcoSense<span>Rwanda</span></div>
    </a>
  </div>

  <nav class="nav">
    <div class="nav-section">Main</div>
    <a href="/dashboard" class="nav-link <?= str_contains($_SERVER['REQUEST_URI'],'/dashboard')||$_SERVER['REQUEST_URI']==='/'?'active':'' ?>">
      <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18M3 17h18"/></svg>
      Dashboard
    </a>
    <a href="/bins" class="nav-link <?= str_contains($_SERVER['REQUEST_URI'],'/bins')?'active':'' ?>">
      <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
      Smart Bins
    </a>
    <a href="/routes" class="nav-link <?= str_contains($_SERVER['REQUEST_URI'],'/routes')?'active':'' ?>">
      <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
      Routes
    </a>
    <div class="nav-section">Analytics</div>
    <a href="/recycling" class="nav-link <?= str_contains($_SERVER['REQUEST_URI'],'/recycling')?'active':'' ?>">
      <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
      Recycling
    </a>
    <a href="/reports" class="nav-link <?= str_contains($_SERVER['REQUEST_URI'],'/reports')?'active':'' ?>">
      <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
      Reports
    </a>
    <div class="nav-section">System</div>
    <a href="/alerts" class="nav-link <?= str_contains($_SERVER['REQUEST_URI'],'/alerts')?'active':'' ?>">
      <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
      Alerts
      <?php $as = AlertModel::summary(); if($as['critical']>0): ?>
      <span class="nav-badge"><?= $as['critical'] ?></span>
      <?php endif; ?>
    </a>
    <a href="/settings" class="nav-link <?= str_contains($_SERVER['REQUEST_URI'],'/settings')?'active':'' ?>">
      <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><circle cx="12" cy="12" r="3"/></svg>
      Settings
    </a>
  </nav>

  <div class="sidebar-footer">
    <?php $u = currentUser(); ?>
    <div class="user-card">
      <div class="user-avatar"><?= strtoupper(substr($u['full_name'],0,1)) ?></div>
      <div class="user-meta">
        <strong><?= e($u['full_name']) ?></strong>
        <span><?= e(ucfirst($u['role'])) ?></span>
      </div>
      <a href="/auth/logout" class="user-logout" title="Logout">
        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
      </a>
    </div>
  </div>
</aside>

<!-- ── Topbar ─────────────────────────────────────────────── -->
<header class="topbar">
  <button class="topbar-btn" id="burger" onclick="document.getElementById('sidebar').classList.toggle('open')">
    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
  </button>
  <div class="topbar-title">
    <?= e($pageTitle ?? 'Dashboard') ?>
    <small><?= date('l, F j, Y') ?></small>
  </div>
  <div class="search-wrap">
    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/></svg>
    <input type="text" placeholder="Search bins, routes…" oninput="liveSearch(this.value)">
  </div>
  <a href="/alerts" class="topbar-btn" title="Alerts">
    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
    <?php if(($as??AlertModel::summary())['critical']>0): ?><span class="alert-dot"></span><?php endif; ?>
  </a>
</header>

<!-- ── Page ───────────────────────────────────────────────── -->
<main class="main">
  <div class="page">
    <?php if($m=flash('success')): ?><div class="flash success">✓ <?= $m ?></div><?php endif; ?>
    <?php if($m=flash('error')):   ?><div class="flash error">✕ <?= $m ?></div><?php endif; ?>
    <?php if($m=flash('info')):    ?><div class="flash info">ℹ <?= $m ?></div><?php endif; ?>
    <?php if($m=flash('warning')): ?><div class="flash warning">⚠ <?= $m ?></div><?php endif; ?>
    <?= $pageContent ?? '' ?>
  </div>
</main>

<script>
function liveSearch(q){
  q = q.toLowerCase().trim();
  document.querySelectorAll('[data-search]').forEach(row => {
    row.style.display = (!q || row.dataset.search.toLowerCase().includes(q)) ? '' : 'none';
  });
}
// Auto-dismiss flashes
setTimeout(()=>document.querySelectorAll('.flash').forEach(el=>{
  el.style.transition='opacity .5s';el.style.opacity='0';
  setTimeout(()=>el.remove(),500);
}), 5000);
</script>
</body>
</html>