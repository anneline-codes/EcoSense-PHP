<?php
class BinModel extends Model {
    protected static string $table = 'bins';

    public static function allWithLocation(): array {
        return DB::query(
            "SELECT b.*, l.name AS loc_name, l.latitude, l.longitude, l.district, l.sector
             FROM bins b
             LEFT JOIN locations l ON b.location_id = l.id
             ORDER BY b.fill_level DESC"
        );
    }

    public static function findWithLocation(int $id): ?array {
        return DB::first(
            "SELECT b.*, l.name AS loc_name, l.latitude, l.longitude, l.district, l.sector, l.address
             FROM bins b
             LEFT JOIN locations l ON b.location_id = l.id
             WHERE b.id = ?",
            [$id]
        );
    }

    public static function critical(): array {
        return DB::query(
            "SELECT b.*, l.name AS loc_name
             FROM bins b LEFT JOIN locations l ON b.location_id = l.id
             WHERE b.fill_level >= 80
             ORDER BY b.fill_level DESC"
        );
    }

    public static function dashboardStats(): array {
        $row = DB::first(
            "SELECT
                COUNT(*) AS total,
                SUM(status = 'active') AS active,
                SUM(status = 'maintenance') AS maintenance,
                ROUND(AVG(fill_level),1) AS avg_fill,
                SUM(fill_level >= 80) AS needs_collection
             FROM bins"
        );

        $today = DB::first(
            "SELECT COALESCE(SUM(weight_kg),0) AS kg
             FROM collections
             WHERE DATE(collected_at) = CURDATE()"
        );

        $row['today_kg'] = $today['kg'] ?? 0;
        return $row;
    }

    public static function weeklyTrend(): array {
        return DB::query(
            "SELECT DATE(collected_at) AS day,
                    COALESCE(SUM(weight_kg),0) AS kg,
                    COUNT(*) AS pickups
             FROM collections
             WHERE collected_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
             GROUP BY DATE(collected_at)
             ORDER BY day ASC"
        );
    }

    public static function wasteByType(): array {
        return DB::query(
            "SELECT wt.name, wt.color, COALESCE(SUM(c.weight_kg),0) AS total_kg
             FROM waste_types wt
             LEFT JOIN collections c ON c.waste_type_id = wt.id
               AND c.collected_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
             GROUP BY wt.id, wt.name, wt.color
             ORDER BY total_kg DESC"
        );
    }

    public static function getLocations(): array {
        return DB::query("SELECT * FROM locations ORDER BY name");
    }

    public static function getFillSummary(): array {
        $r = DB::first(
            "SELECT
                SUM(fill_level < 50)  AS low,
                SUM(fill_level >= 50 AND fill_level < 80) AS medium,
                SUM(fill_level >= 80) AS high
             FROM bins WHERE status = 'active'"
        );
        return $r ?? ['low'=>0,'medium'=>0,'high'=>0];
    }
}