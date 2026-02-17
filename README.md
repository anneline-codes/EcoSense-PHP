# EcoSense Rwanda — PHP Web Application

Smart Waste Management System · Rwanda Coding Academy

---

## Folder Structure

```
ecosense-rwanda-php/
│
├── public/                     ← Web root (point Apache here)
│   ├── index.php               ← Front controller & router
│   └── .htaccess               ← URL rewriting
│
├── app/
│   ├── controllers/
│   │   └── Controllers.php     ← All controllers (Auth, Dashboard, Bins,
│   │                               Alerts, Routes, Recycling, Reports, Settings)
│   ├── models/
│   │   ├── UserModel.php       ← User authentication & management
│   │   ├── BinModel.php        ← Bin queries, stats, fill trends
│   │   └── Models.php          ← Alert, Route, Recycling, Report models
│   └── views/
│       ├── layout.php          ← Master layout (sidebar + topbar)
│       ├── auth/
│       │   ├── login.php
│       │   └── register.php
│       ├── dashboard/
│       │   └── index.php
│       ├── bins/
│       │   ├── index.php
│       │   ├── view.php
│       │   ├── create.php
│       │   └── edit.php
│       ├── alerts/
│       │   └── index.php
│       ├── routes/
│       │   ├── index.php
│       │   └── view.php
│       ├── recycling/
│       │   └── index.php
│       ├── reports/
│       │   └── index.php
│       └── settings/
│           └── index.php
│
├── config/
│   ├── config.php              ← App constants + helper functions
│   └── database.php            ← PDO singleton + base Model class
│
├── database/
│   └── schema.sql              ← Complete MySQL schema + sample data
│
└── uploads/                    ← File uploads (create & chmod 755)
```

---

## Requirements

| Component | Minimum |
|-----------|---------|
| PHP       | 7.4+    |
| MySQL     | 5.7+    |
| Apache    | 2.4+ with `mod_rewrite` |

---

## Setup (XAMPP — 5 minutes)

### 1 · Install XAMPP
Download from https://www.apachefriends.org and start **Apache** + **MySQL**.

### 2 · Place project
Copy this folder to:
- Windows → `C:\xampp\htdocs\ecosense-rwanda-php`
- Mac/Linux → `/var/www/html/ecosense-rwanda-php`

### 3 · Create the database
Open **http://localhost/phpmyadmin**, click *New*, name it `ecosense_rw`,
then **Import → Choose File** → select `database/schema.sql` → **Go**.

Or from terminal:
```bash
mysql -u root -p < database/schema.sql
```

### 4 · Configure credentials
Open `config/config.php` and update the four database constants:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');   // ← your MySQL user
define('DB_PASS', '');       // ← your MySQL password (blank for XAMPP default)
define('DB_NAME', 'ecosense_rw');
```

Also change the secret key (any 30+ character random string):
```php
define('SECRET', 'change-this-to-something-random-and-long');
```

### 5 · Enable mod_rewrite (Linux only)
```bash
sudo a2enmod rewrite
sudo systemctl restart apache2
```
On XAMPP for Windows, mod_rewrite is already enabled.

### 6 · Create uploads folder
```bash
mkdir uploads && chmod 755 uploads
```

### 7 · Open the app
```
http://localhost/ecosense-rwanda-php/public/
```

**Default login:**
| Field    | Value      |
|----------|------------|
| Username | `admin`    |
| Password | `Admin@1234` |

> ⚠ Change the password immediately after first login.

---

## URL Routing

| URL                       | Controller → Action        |
|---------------------------|----------------------------|
| `/`                       | DashboardController→index  |
| `/dashboard`              | DashboardController→index  |
| `/auth/login`             | AuthController→login       |
| `/auth/register`          | AuthController→register    |
| `/auth/logout`            | AuthController→logout      |
| `/bins`                   | BinsController→index       |
| `/bins/view/{id}`         | BinsController→view        |
| `/bins/create`            | BinsController→create      |
| `/bins/edit/{id}`         | BinsController→edit        |
| `/bins/delete/{id}`       | BinsController→delete      |
| `/alerts`                 | AlertsController→index     |
| `/alerts/resolve/{id}`    | AlertsController→resolve   |
| `/routes`                 | RoutesController→index     |
| `/routes/create`          | RoutesController→create    |
| `/routes/view/{id}`       | RoutesController→view      |
| `/recycling`              | RecyclingController→index  |
| `/reports`                | ReportsController→index    |
| `/reports/generate`       | ReportsController→generate |
| `/settings`               | SettingsController→index   |
| `/settings/save`          | SettingsController→save    |

---

## Key Design Decisions

### Security
- **Bcrypt** passwords with cost factor 12
- **PDO prepared statements** — zero SQL injection risk
- **CSRF tokens** on every POST form
- **Session hardening** — httponly, samesite=Strict, configurable TTL
- Output escaped via `e()` — zero XSS risk
- Auth guard on every protected page

### Architecture
- **Front controller** — single entry point (`public/index.php`)
- **MVC** — Models, Views, Controllers fully separated
- **Base Model** — CRUD helpers so child models stay lean
- **DB singleton** — one PDO connection per request
- **Combined files** — all controllers in one file, all models in two files for simplicity (no autoloader complexity)

### Frontend (embedded PHP views)
- Pure PHP templates — no Blade, no Twig
- No build step — open the folder and it works
- CSS custom properties for theming
- Responsive grid layout (sidebar collapses on mobile)
- SVG icons (no icon library dependency)
- Live search via `data-search` attribute pattern

---

## Production Checklist

- [ ] Change `DB_PASS` and `SECRET` in `config/config.php`
- [ ] Change `APP_ENV` to `'production'`
- [ ] Change default admin password
- [ ] Point Apache `DocumentRoot` to `public/`
- [ ] Set up SSL (Let's Encrypt / Certbot)
- [ ] Schedule daily database backup
- [ ] Set `error_reporting(0)` (handled automatically when `APP_ENV='production'`)

---

## Troubleshooting

| Problem | Fix |
|---------|-----|
| 404 on all pages | Enable `mod_rewrite` and set `AllowOverride All` in Apache config |
| "Database connection failed" | Check DB_HOST / DB_USER / DB_PASS in `config/config.php` |
| Blank white page | Set `APP_ENV='development'` — PHP errors will display |
| Login fails | Run `schema.sql` again — the admin user insert may have been skipped |
| CSS broken | Make sure you're opening `http://…/public/` not the root folder |

---

## Team

| Name | Role |
|------|------|
| MIZERO Anne Line | Project Manager |
| HITIMANA TETA Divine | Hardware Engineer |
| NIBEZA MUGISHA Bruce | Software / AI Developer |
| IGIRANEZA JOSEPH | IoT & Network Specialist |
| MBARUSHIMANA SIMBI Belise | Data Analyst / UI Designer |

**Supervisor:** HABYARIMANA  
**Institution:** Rwanda Coding Academy