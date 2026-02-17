<?php
require_once APP . '/models/UserModel.php';
require_once APP . '/models/BinModel.php';
require_once APP . '/models/Models.php';

// ============================================================
//  AuthController
// ============================================================
class AuthController {
    public function login(?string $p = null): void {
        requireGuest();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrf();
            $login = clean($_POST['login'] ?? '');
            $pass  = $_POST['password'] ?? '';
            if (!$login || !$pass) {
                flash('error', 'Please fill in all fields.');
                redirect('/auth/login');
            }
            $user = UserModel::findByCredentials($login);
            if (!$user || !password_verify($pass, $user['password'])) {
                flash('error', 'Invalid credentials. Please try again.');
                redirect('/auth/login');
            }
            // Set session
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['username']  = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['email']     = $user['email'];
            $_SESSION['role']      = $user['role'];
            UserModel::touchLogin($user['id']);
            redirect('/dashboard');
        }
        view('auth/login');
    }

    public function register(?string $p = null): void {
        requireGuest();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrf();
            $fn  = clean($_POST['full_name'] ?? '');
            $em  = clean($_POST['email']     ?? '');
            $un  = clean($_POST['username']  ?? '');
            $pw  = $_POST['password']         ?? '';
            $pw2 = $_POST['confirm']          ?? '';
            $errors = [];
            if (!$fn)                              $errors[] = 'Full name required.';
            if (!filter_var($em, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required.';
            if (strlen($un) < 3)                   $errors[] = 'Username must be ≥ 3 characters.';
            if (strlen($pw) < 8)                   $errors[] = 'Password must be ≥ 8 characters.';
            if ($pw !== $pw2)                       $errors[] = 'Passwords do not match.';
            if (UserModel::usernameExists($un))     $errors[] = 'Username already taken.';
            if (UserModel::emailExists($em))        $errors[] = 'Email already registered.';
            if ($errors) {
                flash('error', implode('<br>', $errors));
                flash('old', json_encode(['full_name'=>$fn,'email'=>$em,'username'=>$un]));
                redirect('/auth/register');
            }
            UserModel::register(['full_name'=>$fn,'email'=>$em,'username'=>$un,'password'=>$pw]);
            flash('success', 'Account created! Please sign in.');
            redirect('/auth/login');
        }
        $old = json_decode(flash('old') ?: '{}', true);
        view('auth/register', ['old' => $old]);
    }

    public function logout(?string $p = null): void {
        session_destroy();
        redirect('/auth/login');
    }
}

// ============================================================
//  DashboardController
// ============================================================
class DashboardController {
    public function index(?string $p = null): void {
        requireAuth();
        AlertModel::autoGenerate();   // generate alerts for full bins
        view('dashboard/index', [
            'user'         => currentUser(),
            'stats'        => BinModel::dashboardStats(),
            'alertSummary' => AlertModel::summary(),
            'criticalBins' => BinModel::critical(),
            'recentAlerts' => AlertModel::recent(5),
            'trend'        => BinModel::weeklyTrend(),
            'fillSummary'  => BinModel::getFillSummary(),
            'wasteTypes'   => BinModel::wasteByType(),
        ]);
    }
}

// ============================================================
//  BinsController
// ============================================================
class BinsController {
    public function index(?string $p = null): void {
        requireAuth();
        view('bins/index', [
            'user'  => currentUser(),
            'bins'  => BinModel::allWithLocation(),
            'locs'  => BinModel::getLocations(),
        ]);
    }

    public function view(?string $id = null): void {
        requireAuth();
        $bin = BinModel::findWithLocation((int)$id);
        if (!$bin) { flash('error','Bin not found.'); redirect('/bins'); }
        $alerts = AlertModel::where('bin_id', $id, '=');
        $readings = DB::query(
            "SELECT * FROM sensor_readings WHERE bin_id=? ORDER BY timestamp DESC LIMIT 20",
            [$id]
        );
        view('bins/view', ['user'=>currentUser(),'bin'=>$bin,'alerts'=>$alerts,'readings'=>$readings]);
    }

    public function create(?string $p = null): void {
        requireAuth();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrf();
            BinModel::create([
                'bin_id'            => clean($_POST['bin_id']),
                'location_id'       => (int)$_POST['location_id'],
                'bin_type'          => clean($_POST['bin_type']),
                'capacity'          => (int)$_POST['capacity'],
                'fill_level'        => 0,
                'status'            => 'active',
                'installation_date' => $_POST['installation_date'] ?? date('Y-m-d'),
                'created_at'        => date('Y-m-d H:i:s'),
            ]);
            flash('success', 'Smart bin added successfully.');
            redirect('/bins');
        }
        view('bins/create', ['user'=>currentUser(),'locs'=>BinModel::getLocations()]);
    }

    public function edit(?string $id = null): void {
        requireAuth();
        $bin = BinModel::find((int)$id);
        if (!$bin) { flash('error','Bin not found.'); redirect('/bins'); }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrf();
            BinModel::update((int)$id, [
                'fill_level' => (float)$_POST['fill_level'],
                'status'     => clean($_POST['status']),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            flash('success', 'Bin updated.');
            redirect('/bins/view/' . $id);
        }
        view('bins/edit', ['user'=>currentUser(),'bin'=>$bin,'locs'=>BinModel::getLocations()]);
    }

    public function delete(?string $id = null): void {
        requireAuth();
        BinModel::delete((int)$id);
        flash('success', 'Bin removed.');
        redirect('/bins');
    }
}

// ============================================================
//  AlertsController
// ============================================================
class AlertsController {
    public function index(?string $p = null): void {
        requireAuth();
        AlertModel::autoGenerate();
        view('alerts/index', [
            'user'    => currentUser(),
            'alerts'  => AlertModel::active(),
            'summary' => AlertModel::summary(),
        ]);
    }

    public function resolve(?string $id = null): void {
        requireAuth();
        AlertModel::resolve((int)$id, currentUser()['id']);
        flash('success', 'Alert resolved.');
        redirect('/alerts');
    }
}

// ============================================================
//  RoutesController
// ============================================================
class RoutesController {
    public function index(?string $p = null): void {
        requireAuth();
        view('routes/index', [
            'user'   => currentUser(),
            'routes' => RouteModel::allWithCounts(),
            'bins'   => BinModel::allWithLocation(),
            'drivers'=> UserModel::getAllStaff(),
        ]);
    }

    public function create(?string $p = null): void {
        requireAuth();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrf();
            $binIds = $_POST['bins'] ?? [];
            if (empty($binIds)) { flash('error','Select at least one bin.'); redirect('/routes'); }
            RouteModel::createWithBins($_POST, $binIds);
            flash('success', 'Route created successfully.');
            redirect('/routes');
        }
        redirect('/routes');
    }

    public function view(?string $id = null): void {
        requireAuth();
        $route = RouteModel::findFull((int)$id);
        if (!$route) { flash('error','Route not found.'); redirect('/routes'); }
        view('routes/view', ['user'=>currentUser(),'route'=>$route]);
    }
}

// ============================================================
//  RecyclingController
// ============================================================
class RecyclingController {
    public function index(?string $p = null): void {
        requireAuth();
        view('recycling/index', [
            'user'      => currentUser(),
            'breakdown' => RecyclingModel::monthlyBreakdown(),
            'rate'      => RecyclingModel::recyclingRate(),
            'compost'   => RecyclingModel::compostAvailable(),
            'trend'     => BinModel::weeklyTrend(),
        ]);
    }
}

// ============================================================
//  ReportsController
// ============================================================
class ReportsController {
    public function index(?string $p = null): void {
        requireAuth();
        view('reports/index', [
            'user'    => currentUser(),
            'reports' => ReportModel::allWithUser(),
        ]);
    }

    public function generate(?string $p = null): void {
        requireAuth();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('/reports'); }
        verifyCsrf();
        ReportModel::create([
            'type'       => clean($_POST['type']),
            'title'      => clean($_POST['title'] ?? ucfirst($_POST['type']).' Report'),
            'start_date' => $_POST['start_date'],
            'end_date'   => $_POST['end_date'],
            'user_id'    => currentUser()['id'],
        ]);
        flash('success', 'Report generated successfully.');
        redirect('/reports');
    }
}

// ============================================================
//  SettingsController
// ============================================================
class SettingsController {
    public function index(?string $p = null): void {
        requireAuth();
        $settings = [];
        $rows = DB::query("SELECT setting_key, setting_value FROM system_settings");
        foreach ($rows as $row) $settings[$row['setting_key']] = $row['setting_value'];
        view('settings/index', ['user'=>currentUser(),'settings'=>$settings]);
    }

    public function save(?string $p = null): void {
        requireAuth();
        verifyCsrf();
        $keys = ['alert_threshold','ai_accuracy_target','realtime_notifications','auto_optimize_routes'];
        foreach ($keys as $k) {
            $val = $_POST[$k] ?? '';
            DB::exec(
                "UPDATE system_settings SET setting_value=?, updated_by=? WHERE setting_key=?",
                [$val, currentUser()['id'], $k]
            );
        }
        // Profile update
        if (!empty($_POST['full_name'])) {
            $uid = currentUser()['id'];
            UserModel::update($uid, ['full_name' => clean($_POST['full_name'])]);
            $_SESSION['full_name'] = clean($_POST['full_name']);
        }
        if (!empty($_POST['new_password']) && strlen($_POST['new_password']) >= 8) {
            $uid = currentUser()['id'];
            UserModel::update($uid, ['password' => password_hash($_POST['new_password'], PASSWORD_BCRYPT, ['cost'=>BCRYPT_COST])]);
        }
        flash('success', 'Settings saved.');
        redirect('/settings');
    }
}