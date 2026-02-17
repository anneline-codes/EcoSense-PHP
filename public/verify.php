<?php
/**
 * EcoSense Rwanda — System Verification Script
 * Run this to verify all configurations are correct
 */

// Suppress warnings for display
error_reporting(E_ALL);
ini_set('display_errors', 1);

$results = [
    'passed' => [],
    'warnings' => [],
    'errors' => [],
];

echo "════════════════════════════════════════════════════════════════\n";
echo "  EcoSense Rwanda — System Verification\n";
echo "════════════════════════════════════════════════════════════════\n\n";

// ── PHP Version ──────────────────────────────────────────────────
$phpVersion = phpversion();
$versionOK = version_compare($phpVersion, '7.4.0', '>=');
if ($versionOK) {
    $results['passed'][] = "PHP Version: $phpVersion ✅";
} else {
    $results['errors'][] = "PHP Version: $phpVersion (requires 7.4+) ❌";
}

// ── Required Extensions ──────────────────────────────────────────
$extensions = ['pdo', 'pdo_mysql', 'session', 'json', 'filter', 'hash'];
foreach ($extensions as $ext) {
    if (extension_loaded($ext)) {
        $results['passed'][] = "Extension '$ext' loaded ✅";
    } else {
        $results['errors'][] = "Extension '$ext' not loaded ❌";
    }
}

// ── File/Directory Checks ────────────────────────────────────────
$paths = [
    '../config/config.php' => 'Config file',
    '../config/database.php' => 'Database config',
    '../app/controllers/Controllers.php' => 'Controllers',
    '../app/models/UserModel.php' => 'UserModel',
    '../app/models/BinModel.php' => 'BinModel',
    '../app/models/Models.php' => 'Models',
    '../app/views/layout.php' => 'Layout template',
    '../database/schema.sql' => 'Database schema',
    '../uploads' => 'Uploads directory',
    '.htaccess' => 'URL rewriting',
];

foreach ($paths as $path => $name) {
    $fullPath = __DIR__ . '/' . $path;
    if (file_exists($fullPath)) {
        if (is_dir($fullPath)) {
            $writable = is_writable($fullPath) ? ' (writable)' : ' (read-only)';
            $results['passed'][] = "$name exists$writable ✅";
        } else {
            $results['passed'][] = "$name exists ✅";
        }
    } else {
        $results['errors'][] = "$name MISSING ❌ ($path)";
    }
}

// ── Configuration Check ──────────────────────────────────────────
$configFile = __DIR__ . '/../config/config.php';
if (file_exists($configFile)) {
    require_once $configFile;
    
    $configChecks = [
        ['DB_HOST', 'Database host'],
        ['DB_USER', 'Database user'],
        ['DB_NAME', 'Database name'],
        ['APP_NAME', 'Application name'],
        ['APP_URL', 'Application URL'],
    ];
    
    foreach ($configChecks as $check) {
        $const = $check[0];
        $name = $check[1];
        if (defined($const)) {
            $value = constant($const);
            $results['passed'][] = "$name configured: $value ✅";
        } else {
            $results['errors'][] = "$name NOT DEFINED ❌";
        }
    }
}

// ── Database Connection Test ────────────────────────────────────
if (file_exists($configFile)) {
    try {
        require_once __DIR__ . '/../config/database.php';
        $conn = DB::conn();
        $results['passed'][] = "Database connection successful ✅";
        
        // Check tables
        $tables = DB::query("
            SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES 
            WHERE TABLE_SCHEMA = ?
        ", [DB_NAME]);
        
        $expectedTables = ['users', 'bins', 'locations', 'collections', 'alerts'];
        foreach ($expectedTables as $table) {
            $found = array_filter($tables, fn($t) => $t['TABLE_NAME'] === $table);
            if ($found) {
                $results['passed'][] = "Table '$table' exists ✅";
            } else {
                $results['warnings'][] = "Table '$table' not found ⚠️";
            }
        }
    } catch (Exception $e) {
        $results['errors'][] = "Database connection failed: " . $e->getMessage() . " ❌";
    }
}

// ── Session & Cookies ────────────────────────────────────────────
if (ini_get('session.save_path')) {
    $results['passed'][] = "Session path configured ✅";
} else {
    $results['warnings'][] = "Session path may not be set ⚠️";
}

// ── mod_rewrite Check ────────────────────────────────────────────
if (function_exists('apache_get_modules') && in_array('mod_rewrite', apache_get_modules())) {
    $results['passed'][] = "Apache mod_rewrite enabled ✅";
} elseif (function_exists('apache_get_modules')) {
    $results['errors'][] = "Apache mod_rewrite NOT enabled ❌";
} else {
    $results['warnings'][] = "Could not verify mod_rewrite (may still work) ⚠️";
}

// ── Display Results ──────────────────────────────────────────────
echo "\n✅ PASSED (" . count($results['passed']) . ")\n";
echo str_repeat("─", 60) . "\n";
foreach ($results['passed'] as $msg) {
    echo "  $msg\n";
}

if ($results['warnings']) {
    echo "\n⚠️  WARNINGS (" . count($results['warnings']) . ")\n";
    echo str_repeat("─", 60) . "\n";
    foreach ($results['warnings'] as $msg) {
        echo "  $msg\n";
    }
}

if ($results['errors']) {
    echo "\n❌ ERRORS (" . count($results['errors']) . ")\n";
    echo str_repeat("─", 60) . "\n";
    foreach ($results['errors'] as $msg) {
        echo "  $msg\n";
    }
}

echo "\n" . str_repeat("═", 60) . "\n";
if (empty($results['errors'])) {
    echo "  STATUS: ✅ ALL SYSTEMS GO!\n";
} elseif (count($results['errors']) <= 2) {
    echo "  STATUS: ⚠️  NEEDS ATTENTION\n";
} else {
    echo "  STATUS: ❌ CRITICAL ISSUES\n";
}
echo str_repeat("═", 60) . "\n";

echo "\n📖 Next steps:\n";
echo "   1. Review any errors above\n";
echo "   2. Read SETUP_GUIDE.md for complete setup instructions\n";
echo "   3. Import database/schema.sql into MySQL\n";
echo "   4. Configure config/config.php with your credentials\n";
echo "   5. Navigate to http://localhost/Y1C_Programs/ecosense/\n";
echo "\n";
?>
