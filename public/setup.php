<?php
/**
 * EcoSense Rwanda — Automatic Database Setup
 * Navigate to: http://localhost/Y1C_Programs/ecosense/public/setup.php
 */

set_time_limit(300);
$output = [];
$errors = [];

// ──────────────────────────────────────────────────────────────
// Step 1: Load configuration
// ──────────────────────────────────────────────────────────────
try {
    require_once __DIR__ . '/../config/config.php';
    $output[] = "✅ Configuration loaded";
} catch (Exception $e) {
    $errors[] = "Configuration failed: " . $e->getMessage();
}

// ──────────────────────────────────────────────────────────────
// Step 2: Connect to MySQL
// ──────────────────────────────────────────────────────────────
try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';charset=' . DB_CHARSET,
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
    $output[] = "✅ MySQL connection successful";
} catch (PDOException $e) {
    $errors[] = "MySQL Connection Error: " . $e->getMessage();
    $error_details = $e->getMessage();
}

// ──────────────────────────────────────────────────────────────
// Step 3: Create Database
// ──────────────────────────────────────────────────────────────
if (!$errors) {
    try {
        $pdo->exec("CREATE DATABASE IF NOT EXISTS " . DB_NAME . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $output[] = "✅ Database '" . DB_NAME . "' created/verified";
    } catch (PDOException $e) {
        $errors[] = "Database creation error: " . $e->getMessage();
    }
}

// ──────────────────────────────────────────────────────────────
// Step 4: Select Database & Import Schema
// ──────────────────────────────────────────────────────────────
if (!$errors) {
    try {
        $pdo->exec("USE " . DB_NAME);
        $output[] = "✅ Database selected";
        
        // Read schema file
        $schemaFile = __DIR__ . '/../database/schema.sql';
        if (!file_exists($schemaFile)) {
            throw new Exception("Schema file not found: $schemaFile");
        }
        
        $schema = file_get_contents($schemaFile);
        
        // Split SQL statements properly
        $statements = array_filter(
            array_map('trim', explode(';', $schema)),
            fn($s) => !empty($s) && strpos($s, '--') !== 0
        );
        
        $count = 0;
        foreach ($statements as $statement) {
            if (trim($statement)) {
                $pdo->exec($statement);
                $count++;
            }
        }
        
        $output[] = "✅ Database schema imported (" . $count . " statements executed)";
    } catch (Exception $e) {
        $errors[] = "Schema import error: " . $e->getMessage();
    }
}

// ──────────────────────────────────────────────────────────────
// Step 5: Verify Tables
// ──────────────────────────────────────────────────────────────
if (!$errors) {
    try {
        $tables = $pdo->query("SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = '" . DB_NAME . "'")->fetchAll();
        $tableNames = array_column($tables, 'TABLE_NAME');
        $output[] = "✅ Tables created: " . implode(', ', $tableNames);
    } catch (Exception $e) {
        $errors[] = "Table verification error: " . $e->getMessage();
    }
}

// ──────────────────────────────────────────────────────────────
// HTML Response
// ──────────────────────────────────────────────────────────────
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EcoSense Rwanda — Setup</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Sora', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #0b1120 0%, #111827 100%);
            color: #e2e8f0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .container {
            background: #161f2e;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 40px;
            max-width: 600px;
            width: 100%;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }
        h1 {
            color: #10d876;
            margin-bottom: 10px;
            font-size: 28px;
        }
        .subtitle {
            color: #64748b;
            margin-bottom: 30px;
            font-size: 14px;
        }
        .status {
            margin: 20px 0;
        }
        .message {
            padding: 12px 16px;
            margin: 8px 0;
            border-radius: 8px;
            font-size: 14px;
            border-left: 4px solid;
            line-height: 1.5;
        }
        .message.success {
            background: rgba(16, 216, 118, 0.1);
            border-left-color: #10d876;
            color: #10d876;
        }
        .message.error {
            background: rgba(244, 63, 94, 0.1);
            border-left-color: #f43f5e;
            color: #f43f5e;
        }
        .actions {
            margin-top: 30px;
            display: flex;
            gap: 12px;
        }
        a, button {
            flex: 1;
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            text-align: center;
            font-size: 14px;
            font-weight: 500;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .btn-primary {
            background: #10d876;
            color: #0b1120;
        }
        .btn-primary:hover {
            background: #0b9e55;
            transform: translateY(-2px);
        }
        .btn-secondary {
            background: #1c2a3a;
            color: #e2e8f0;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .btn-secondary:hover {
            background: #252f3f;
        }
        .summary {
            background: rgba(16, 216, 118, 0.05);
            border: 1px solid rgba(16, 216, 118, 0.2);
            border-radius: 8px;
            padding: 16px;
            margin-top: 20px;
            font-size: 13px;
            color: #64748b;
        }
        .icon {
            font-size: 24px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="icon">🌱</div>
        <h1>EcoSense Rwanda</h1>
        <p class="subtitle">Database Setup & Configuration</p>
        
        <div class="status">
            <?php foreach ($output as $msg): ?>
                <div class="message success"><?= $msg ?></div>
            <?php endforeach; ?>
            
            <?php foreach ($errors as $msg): ?>
                <div class="message error"><?= $msg ?></div>
            <?php endforeach; ?>
        </div>
        
        <?php if (empty($errors)): ?>
            <div class="summary">
                <strong>✅ Setup Complete!</strong><br>
                Database has been successfully created and configured. You can now access the application.
            </div>
            <div class="actions">
                <a href="/Y1C_Programs/ecosense/" class="btn-primary">🚀 Open Application</a>
            </div>
        <?php else: ?>
            <div class="summary">
                <strong>⚠️ Setup Incomplete</strong><br>
                Please fix the errors above and try again.
            </div>
            <div class="actions">
                <button class="btn-secondary" onclick="location.reload()">🔄 Retry</button>
                <a href="verify.php" class="btn-secondary">📋 Run Verification</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
