-- ============================================================
--  EcoSense Rwanda — MySQL Schema v2.0
--  Run:  mysql -u root -p < database/schema.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS ecosense_rw
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_unicode_ci;

USE ecosense_rw;

-- ── users ────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS users (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name    VARCHAR(200) NOT NULL,
    email        VARCHAR(200) NOT NULL UNIQUE,
    username     VARCHAR(80)  NOT NULL UNIQUE,
    password     VARCHAR(255) NOT NULL,
    role         ENUM('admin','manager','operator','driver') NOT NULL DEFAULT 'operator',
    phone        VARCHAR(30),
    is_active    TINYINT(1) NOT NULL DEFAULT 1,
    last_login   DATETIME,
    created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ── locations ────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS locations (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(255) NOT NULL,
    district    VARCHAR(100),
    sector      VARCHAR(100),
    cell        VARCHAR(100),
    address     TEXT,
    latitude    DECIMAL(10,7),
    longitude   DECIMAL(10,7),
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ── bins ─────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS bins (
    id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    bin_id            VARCHAR(50)  NOT NULL UNIQUE,
    location_id       INT UNSIGNED,
    bin_type          ENUM('mixed','recyclable','organic','hazardous') NOT NULL DEFAULT 'mixed',
    capacity          SMALLINT UNSIGNED NOT NULL DEFAULT 240  COMMENT 'litres',
    fill_level        DECIMAL(5,2) NOT NULL DEFAULT 0.00      COMMENT '0-100 %',
    status            ENUM('active','maintenance','full','inactive') NOT NULL DEFAULT 'active',
    temperature       DECIMAL(5,2) COMMENT 'celsius',
    battery_level     TINYINT UNSIGNED COMMENT 'solar battery %',
    last_emptied      DATETIME,
    installation_date DATE,
    created_at        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (location_id) REFERENCES locations(id) ON DELETE SET NULL,
    INDEX idx_fill  (fill_level),
    INDEX idx_status(status)
) ENGINE=InnoDB;

-- Auto-set status=full when fill>=95
DELIMITER $$
CREATE TRIGGER IF NOT EXISTS trg_bin_fill
BEFORE UPDATE ON bins
FOR EACH ROW
BEGIN
    IF NEW.fill_level >= 95 AND NEW.status = 'active' THEN
        SET NEW.status = 'full';
    ELSEIF NEW.fill_level < 95 AND OLD.status = 'full' THEN
        SET NEW.status = 'active';
    END IF;
END$$
DELIMITER ;

-- ── waste_types ──────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS waste_types (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL,
    category    VARCHAR(60)  NOT NULL,
    recyclable  TINYINT(1)   NOT NULL DEFAULT 0,
    color       VARCHAR(7)   NOT NULL DEFAULT '#10d876'
) ENGINE=InnoDB;

INSERT IGNORE INTO waste_types (name, category, recyclable, color) VALUES
('PET Plastic',      'plastic',  1, '#3B82F6'),
('HDPE Plastic',     'plastic',  1, '#2563EB'),
('Paper/Cardboard',  'paper',    1, '#8B5CF6'),
('Aluminium Cans',   'metal',    1, '#6B7280'),
('Steel/Tin',        'metal',    1, '#4B5563'),
('Glass Bottles',    'glass',    1, '#10B981'),
('Food Waste',       'organic',  0, '#F59E0B'),
('Garden Waste',     'organic',  0, '#22C55E'),
('Mixed Waste',      'general',  0, '#EF4444'),
('Hazardous Waste',  'hazardous',0, '#DC2626');

-- ── collections ──────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS collections (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    bin_id        INT UNSIGNED,
    waste_type_id INT UNSIGNED,
    weight_kg     DECIMAL(10,2),
    collected_by  INT UNSIGNED,
    route_id      INT UNSIGNED,
    collected_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    notes         TEXT,
    FOREIGN KEY (bin_id)        REFERENCES bins(id)       ON DELETE SET NULL,
    FOREIGN KEY (waste_type_id) REFERENCES waste_types(id) ON DELETE SET NULL,
    FOREIGN KEY (collected_by)  REFERENCES users(id)      ON DELETE SET NULL,
    INDEX idx_date (collected_at),
    INDEX idx_bin  (bin_id)
) ENGINE=InnoDB;

-- ── collection_routes ────────────────────────────────────────
CREATE TABLE IF NOT EXISTS collection_routes (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(255) NOT NULL,
    zone        VARCHAR(100),
    driver_id   INT UNSIGNED,
    distance_km DECIMAL(8,2),
    status      ENUM('planned','active','completed','cancelled') NOT NULL DEFAULT 'planned',
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (driver_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ── route_bins ───────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS route_bins (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    route_id    INT UNSIGNED NOT NULL,
    bin_id      INT UNSIGNED NOT NULL,
    seq         SMALLINT UNSIGNED NOT NULL DEFAULT 1,
    collected   TINYINT(1) NOT NULL DEFAULT 0,
    FOREIGN KEY (route_id) REFERENCES collection_routes(id) ON DELETE CASCADE,
    FOREIGN KEY (bin_id)   REFERENCES bins(id)              ON DELETE CASCADE
) ENGINE=InnoDB;

-- ── alerts ───────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS alerts (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    bin_id       INT UNSIGNED,
    alert_type   VARCHAR(80) NOT NULL,
    severity     ENUM('info','warning','critical') NOT NULL DEFAULT 'info',
    message      TEXT NOT NULL,
    status       ENUM('active','acknowledged','resolved') NOT NULL DEFAULT 'active',
    acknowledged_by INT UNSIGNED,
    acknowledged_at DATETIME,
    resolved_by     INT UNSIGNED,
    resolved_at     DATETIME,
    created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (bin_id)          REFERENCES bins(id)  ON DELETE SET NULL,
    FOREIGN KEY (acknowledged_by) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (resolved_by)     REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_status   (status),
    INDEX idx_severity (severity)
) ENGINE=InnoDB;

-- ── sensor_readings ──────────────────────────────────────────
CREATE TABLE IF NOT EXISTS sensor_readings (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    bin_id      INT UNSIGNED NOT NULL,
    sensor_type ENUM('fill_level','temperature','weight','methane','odor') NOT NULL,
    value       DECIMAL(12,4) NOT NULL,
    unit        VARCHAR(20),
    timestamp   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (bin_id) REFERENCES bins(id) ON DELETE CASCADE,
    INDEX idx_bin_time (bin_id, timestamp DESC)
) ENGINE=InnoDB;

-- ── reports ──────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS reports (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    type         VARCHAR(60) NOT NULL,
    title        VARCHAR(255),
    start_date   DATE NOT NULL,
    end_date     DATE NOT NULL,
    status       ENUM('pending','completed','failed') NOT NULL DEFAULT 'completed',
    file_url     TEXT,
    generated_by INT UNSIGNED,
    created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (generated_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ── system_settings ──────────────────────────────────────────
CREATE TABLE IF NOT EXISTS system_settings (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    setting_key   VARCHAR(80) NOT NULL UNIQUE,
    setting_value TEXT,
    updated_by    INT UNSIGNED,
    updated_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT IGNORE INTO system_settings (setting_key, setting_value) VALUES
('alert_threshold',         '80'),
('ai_accuracy_target',      '85'),
('realtime_notifications',  'true'),
('auto_optimize_routes',    'true');

-- ============================================================
--  SAMPLE DATA
-- ============================================================

-- Locations
INSERT IGNORE INTO locations (id, name, district, sector, latitude, longitude) VALUES
(1, 'Kigali Convention Centre',  'Gasabo',     'Kacyiru',   -1.9536, 30.0932),
(2, 'Nyarutarama Golf Club',     'Gasabo',     'Remera',    -1.9450, 30.1230),
(3, 'Nyabugogo Bus Terminal',    'Nyarugenge', 'Nyarugenge',-1.9712, 30.0474),
(4, 'Kimironko Market',          'Gasabo',     'Kimironko', -1.9442, 30.1323),
(5, 'Kigali City Tower',         'Nyarugenge', 'Nyarugenge',-1.9514, 30.0604),
(6, 'Rwanda Coding Academy',     'Gasabo',     'Nyabihu',   -2.0194, 30.0815);

-- Admin user  (password: Admin@1234)
INSERT IGNORE INTO users (id, full_name, email, username, password, role) VALUES
(1, 'System Administrator', 'admin@ecosense.rw', 'admin',
 '$2y$12$Q9vJjQBtJVHsEoZJUK6vCOCr9DzCp8GFR1yCp6fRkS9tWNbJhWn3S', 'admin');

-- Bins
INSERT IGNORE INTO bins (bin_id, location_id, bin_type, capacity, fill_level, status, installation_date) VALUES
('SB-001', 1, 'mixed',      240, 30,  'active',      '2024-01-15'),
('SB-002', 2, 'recyclable', 240, 75,  'active',      '2024-01-15'),
('SB-003', 3, 'organic',    240, 91,  'active',      '2024-01-15'),
('SB-004', 4, 'mixed',      240, 95,  'full',        '2024-01-15'),
('SB-005', 5, 'recyclable', 240, 45,  'active',      '2024-01-20'),
('SB-006', 6, 'mixed',      240, 62,  'active',      '2024-01-20'),
('SB-007', 1, 'recyclable', 240, 18,  'active',      '2024-02-01'),
('SB-008', 2, 'organic',    240, 83,  'active',      '2024-02-01'),
('SB-009', 3, 'mixed',      480, 57,  'active',      '2024-02-10'),
('SB-010', 4, 'recyclable', 240,  5,  'maintenance', '2024-02-10');

-- Sample alerts
INSERT IGNORE INTO alerts (bin_id, alert_type, severity, message, status) VALUES
(4, 'fill_level_high',     'critical', 'Bin SB-004 at Kimironko Market is 95% full — immediate collection required.',  'active'),
(3, 'fill_level_high',     'critical', 'Bin SB-003 at Nyabugogo Bus Terminal is 91% full — collection needed.',        'active'),
(8, 'fill_level_high',     'warning',  'Bin SB-008 at Nyarutarama Golf Club is 83% full — schedule collection soon.',  'active'),
(2, 'fill_level_high',     'warning',  'Bin SB-002 at Nyarutarama Golf Club is 75% full.',                            'active'),
(10,'sensor_malfunction',  'info',     'Fill-level sensor on SB-010 not responding. Maintenance dispatched.',          'active');

-- Sample collections (last 7 days)
INSERT IGNORE INTO collections (bin_id, waste_type_id, weight_kg, collected_at) VALUES
(1,  9,  48.5,  DATE_SUB(NOW(), INTERVAL 1 DAY)),
(2,  1,  32.0,  DATE_SUB(NOW(), INTERVAL 1 DAY)),
(5,  3,  25.5,  DATE_SUB(NOW(), INTERVAL 1 DAY)),
(7,  1,  15.0,  DATE_SUB(NOW(), INTERVAL 2 DAY)),
(6,  9,  55.0,  DATE_SUB(NOW(), INTERVAL 2 DAY)),
(9,  7,  72.0,  DATE_SUB(NOW(), INTERVAL 3 DAY)),
(1,  9,  44.0,  DATE_SUB(NOW(), INTERVAL 3 DAY)),
(2,  6,  28.5,  DATE_SUB(NOW(), INTERVAL 4 DAY)),
(5,  3,  22.0,  DATE_SUB(NOW(), INTERVAL 4 DAY)),
(6,  9,  60.5,  DATE_SUB(NOW(), INTERVAL 5 DAY)),
(3,  7,  80.0,  DATE_SUB(NOW(), INTERVAL 5 DAY)),
(1,  9,  42.0,  DATE_SUB(NOW(), INTERVAL 6 DAY)),
(2,  4,  18.0,  DATE_SUB(NOW(), INTERVAL 6 DAY)),
(7,  1,  30.0,  DATE_SUB(NOW(), INTERVAL 7 DAY));

-- ============================================================
--  Helpful view
-- ============================================================
CREATE OR REPLACE VIEW v_bin_status AS
SELECT  b.*,
        l.name AS loc_name, l.district, l.sector, l.latitude, l.longitude,
        CASE
            WHEN b.fill_level >= 90 THEN 'critical'
            WHEN b.fill_level >= 75 THEN 'warning'
            ELSE 'normal'
        END AS urgency
FROM bins b
LEFT JOIN locations l ON b.location_id = l.id;