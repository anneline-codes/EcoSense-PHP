<?php
// ============================================================
//  AlertModel
// ============================================================
class AlertModel extends Model {
    protected static string $table = 'alerts';

    public static function active(): array {
        return DB::query(
            "SELECT a.*, b.bin_id AS bin_code, l.name AS loc_name
             FROM alerts a
             LEFT JOIN bins     b ON a.bin_id      = b.id
             LEFT JOIN locations l ON b.location_id = l.id
             WHERE a.status = 'active'
             ORDER BY FIELD(a.severity,'critical','warning','info'), a.created_at DESC"
        );
    }

    public static function recent(int $n = 6): array {
        return DB::query(
            "SELECT a.*, b.bin_id AS bin_code, l.name AS loc_name
             FROM alerts a
             LEFT JOIN bins     b ON a.bin_id      = b.id
             LEFT JOIN locations l ON b.location_id = l.id
             ORDER BY a.created_at DESC
             LIMIT ?",
            [$n]
        );
    }

    public static function summary(): array {
        return DB::first(
            "SELECT
                SUM(status='active') AS total_active,
                SUM(status='active' AND severity='critical') AS critical,
                SUM(status='active' AND severity='warning')  AS warning,
                SUM(status='active' AND severity='info')     AS info
             FROM alerts"
        ) ?? ['total_active'=>0,'critical'=>0,'warning'=>0,'info'=>0];
    }

    public static function resolve(int $id, int $userId): void {
        static::update($id, [
            'status'      => 'resolved',
            'resolved_by' => $userId,
            'resolved_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public static function autoGenerate(): void {
        // Auto-create critical alerts for bins that have none yet
        $bins = DB::query(
            "SELECT b.id, b.bin_id, b.fill_level, l.name AS loc_name
             FROM bins b
             LEFT JOIN locations l ON b.location_id = l.id
             WHERE b.fill_level >= 80
               AND b.status = 'active'
               AND NOT EXISTS (
                   SELECT 1 FROM alerts
                   WHERE bin_id = b.id
                     AND status = 'active'
                     AND alert_type = 'fill_level_high'
               )"
        );
        foreach ($bins as $bin) {
            $sev = $bin['fill_level'] >= 90 ? 'critical' : 'warning';
            static::create([
                'bin_id'     => $bin['id'],
                'alert_type' => 'fill_level_high',
                'severity'   => $sev,
                'message'    => "Bin {$bin['bin_id']} at {$bin['loc_name']} is {$bin['fill_level']}% full — collection required.",
                'status'     => 'active',
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        }
    }
}

// ============================================================
//  RouteModel
// ============================================================
class RouteModel extends Model {
    protected static string $table = 'collection_routes';

    public static function allWithCounts(): array {
        return DB::query(
            "SELECT r.*,
                    u.full_name AS driver_name,
                    COUNT(rb.id)                        AS total_bins,
                    SUM(rb.collected = 1)               AS done_bins
             FROM collection_routes r
             LEFT JOIN users u  ON r.driver_id = u.id
             LEFT JOIN route_bins rb ON rb.route_id = r.id
             GROUP BY r.id
             ORDER BY r.created_at DESC"
        );
    }

    public static function findFull(int $id): ?array {
        $route = static::find($id);
        if (!$route) return null;
        $route['bins'] = DB::query(
            "SELECT rb.*, b.bin_id AS bin_code, b.fill_level, l.name AS loc_name
             FROM route_bins rb
             JOIN bins b ON rb.bin_id = b.id
             LEFT JOIN locations l ON b.location_id = l.id
             WHERE rb.route_id = ?
             ORDER BY rb.seq",
            [$id]
        );
        return $route;
    }

    public static function createWithBins(array $data, array $binIds): string {
        DB::beginTransaction();
        try {
            $routeId = static::create([
                'name'       => clean($data['name']),
                'zone'       => clean($data['zone'] ?? ''),
                'driver_id'  => $data['driver_id'] ?? null,
                'distance_km'=> $data['distance_km'] ?? 0,
                'status'     => 'planned',
                'created_at' => date('Y-m-d H:i:s'),
            ]);
            foreach ($binIds as $i => $binId) {
                DB::exec(
                    "INSERT INTO route_bins (route_id, bin_id, seq, collected) VALUES (?,?,?,0)",
                    [$routeId, $binId, $i + 1]
                );
            }
            DB::commit();
            return $routeId;
        } catch (Exception $e) {
            DB::rollback();
            throw $e;
        }
    }
}

// ============================================================
//  RecyclingModel
// ============================================================
class RecyclingModel extends Model {
    protected static string $table = 'collections';

    public static function monthlyBreakdown(): array {
        return DB::query(
            "SELECT wt.name, wt.color,
                    SUM(c.weight_kg) AS kg,
                    ROUND(SUM(c.weight_kg)*100 / (SELECT SUM(weight_kg) FROM collections WHERE MONTH(collected_at)=MONTH(NOW()) AND YEAR(collected_at)=YEAR(NOW())),1) AS pct
             FROM collections c
             JOIN waste_types wt ON c.waste_type_id = wt.id
             WHERE MONTH(c.collected_at) = MONTH(NOW())
               AND YEAR(c.collected_at)  = YEAR(NOW())
             GROUP BY wt.id, wt.name, wt.color
             ORDER BY kg DESC"
        );
    }

    public static function recyclingRate(): float {
        $row = DB::first(
            "SELECT
                SUM(c.weight_kg) AS total,
                SUM(CASE WHEN wt.recyclable=1 THEN c.weight_kg ELSE 0 END) AS recycled
             FROM collections c
             JOIN waste_types wt ON c.waste_type_id = wt.id
             WHERE c.collected_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)"
        );
        if (!$row || !$row['total']) return 0.0;
        return round($row['recycled'] / $row['total'] * 100, 2);
    }

    public static function compostAvailable(): float {
        $row = DB::first(
            "SELECT COALESCE(SUM(c.weight_kg),0) AS kg
             FROM collections c
             JOIN waste_types wt ON c.waste_type_id = wt.id
             WHERE wt.category = 'organic'
               AND c.collected_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)"
        );
        return round(($row['kg'] ?? 0) * 0.6, 2);   // ~60% conversion
    }
}

// ============================================================
//  ReportModel
// ============================================================
class ReportModel extends Model {
    protected static string $table = 'reports';

    public static function allWithUser(): array {
        return DB::query(
            "SELECT r.*, u.full_name AS generated_by_name
             FROM reports r
             LEFT JOIN users u ON r.generated_by = u.id
             ORDER BY r.created_at DESC
             LIMIT 50"
        );
    }

    public static function create(array $d): string {
        return static::create([
            'type'         => $d['type'],
            'title'        => $d['title'],
            'start_date'   => $d['start_date'],
            'end_date'     => $d['end_date'],
            'status'       => 'completed',
            'generated_by' => $d['user_id'],
            'created_at'   => date('Y-m-d H:i:s'),
        ]);
    }
}