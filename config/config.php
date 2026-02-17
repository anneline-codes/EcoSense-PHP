<?php
// ============================================================
//  EcoSense Rwanda — Application Configuration
// ============================================================
define('ROOT',        __DIR__ . '/..');
define('APP',         ROOT   . '/app');
define('VIEWS',       APP    . '/views');
define('UPLOADS',     ROOT   . '/uploads');

// ── App ──────────────────────────────────────────────────────
define('APP_NAME',    'EcoSense Rwanda');
define('APP_VERSION', '2.0.0');
define('APP_URL',     'http://localhost');
define('APP_ENV',     'development');   // change to 'production' on deploy

// ── Database ─────────────────────────────────────────────────
define('DB_HOST',     'localhost');
define('DB_USER',     'root');          // ← change
define('DB_PASS',     '');              // ← change
define('DB_NAME',     'ecosense_rw');
define('DB_CHARSET',  'utf8mb4');

// ── Security ─────────────────────────────────────────────────
define('SECRET',      'Ec0S3nse!Rwanda_Ch@ngeMe2025#');  // ← change
define('BCRYPT_COST', 12);

// ── Session ──────────────────────────────────────────────────
define('SESSION_TTL', 7200);   // 2 hours
define('SESSION_NAME','ecosense_sess');

// ── Pagination ───────────────────────────────────────────────
define('PER_PAGE', 20);

// ── Timezone & Locale ────────────────────────────────────────
date_default_timezone_set('Africa/Kigali');
setlocale(LC_ALL, 'en_US.UTF-8');

// ── Error handling ───────────────────────────────────────────
if (APP_ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// ============================================================
//  Session bootstrap
// ============================================================
if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_set_cookie_params([
        'lifetime' => SESSION_TTL,
        'path'     => '/',
        'secure'   => false,          // set true in production (HTTPS)
        'httponly' => true,
        'samesite' => 'Strict',
    ]);
    session_start();
}

// ============================================================
//  Global Helpers
// ============================================================

/** Render a view template. */
function view(string $tpl, array $data = []): void {
    extract($data, EXTR_SKIP);
    $file = VIEWS . '/' . $tpl . '.php';
    if (!file_exists($file)) die("View not found: $tpl");
    require $file;
}

/** HTTP redirect and stop. */
function redirect(string $url): never {
    header("Location: $url");
    exit;
}

/** Safely echo HTML-escaped output. */
function e(mixed $s): string {
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Check authentication. */
function auth(): bool {
    return !empty($_SESSION['user_id']);
}

/** Guard: redirect unauthenticated users. */
function requireAuth(): void {
    if (!auth()) redirect('/auth/login');
}

/** Guard: redirect authenticated users away from guest pages. */
function requireGuest(): void {
    if (auth()) redirect('/dashboard');
}

/** Get current user array from session. */
function currentUser(): ?array {
    if (!auth()) return null;
    return [
        'id'        => $_SESSION['user_id'],
        'username'  => $_SESSION['username']  ?? '',
        'full_name' => $_SESSION['full_name'] ?? '',
        'email'     => $_SESSION['email']     ?? '',
        'role'      => $_SESSION['role']      ?? 'operator',
        'avatar'    => $_SESSION['avatar']    ?? '',
    ];
}

/** Store/retrieve one-time flash message. */
function flash(string $key, ?string $msg = null): string {
    if ($msg !== null) {
        $_SESSION['_flash'][$key] = $msg;
        return '';
    }
    $val = $_SESSION['_flash'][$key] ?? '';
    unset($_SESSION['_flash'][$key]);
    return $val;
}

/** Generate / return CSRF token. */
function csrf(): string {
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}

/** Verify submitted CSRF token. */
function verifyCsrf(): void {
    $token = $_POST['_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    if (!hash_equals(csrf(), $token)) {
        http_response_code(419);
        die('CSRF token mismatch.');
    }
}

/** Return "2 hours ago"-style string. */
function timeAgo(?string $date): string {
    if (!$date) return 'Never';
    $diff = time() - strtotime($date);
    return match(true) {
        $diff < 60      => 'just now',
        $diff < 3600    => floor($diff / 60)   . ' min ago',
        $diff < 86400   => floor($diff / 3600) . ' hr ago',
        $diff < 604800  => floor($diff / 86400). ' day ago',
        default         => date('d M Y', strtotime($date)),
    };
}

/** Determine fill-level CSS class. */
function fillClass(float $pct): string {
    return match(true) {
        $pct >= 90 => 'fill-critical',
        $pct >= 75 => 'fill-warning',
        default    => 'fill-ok',
    };
}

/** Determine severity badge class. */
function severityClass(string $s): string {
    return match($s) {
        'critical' => 'badge-danger',
        'warning'  => 'badge-warn',
        default    => 'badge-info',
    };
}

/** Sanitize and validate string input. */
function clean(string $s): string {
    return trim(strip_tags($s));
}

/** Paginate an array. */
function paginate(array $items, int $page, int $perPage = PER_PAGE): array {
    $total  = count($items);
    $pages  = max(1, (int)ceil($total / $perPage));
    $offset = ($page - 1) * $perPage;
    return [
        'items'      => array_slice($items, $offset, $perPage),
        'total'      => $total,
        'pages'      => $pages,
        'page'       => $page,
        'per_page'   => $perPage,
    ];
}