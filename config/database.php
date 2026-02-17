<?php
// ============================================================
//  EcoSense Rwanda — Database Layer
// ============================================================

class DB {
    private static ?PDO $pdo = null;

    public static function conn(): PDO {
        if (self::$pdo === null) {
            $dsn = sprintf(
                'mysql:host=%s;dbname=%s;charset=%s',
                DB_HOST, DB_NAME, DB_CHARSET
            );
            self::$pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
            ]);
        }
        return self::$pdo;
    }

    /** Run a SELECT and return all rows. */
    public static function query(string $sql, array $params = []): array {
        $st = self::conn()->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    /** Run a SELECT and return one row. */
    public static function first(string $sql, array $params = []): ?array {
        $rows = self::query($sql, $params);
        return $rows[0] ?? null;
    }

    /** Execute INSERT / UPDATE / DELETE; return affected rows. */
    public static function exec(string $sql, array $params = []): int {
        $st = self::conn()->prepare($sql);
        $st->execute($params);
        return $st->rowCount();
    }

    /** INSERT and return new ID. */
    public static function insert(string $sql, array $params = []): string {
        self::exec($sql, $params);
        return self::conn()->lastInsertId();
    }

    public static function beginTransaction(): void { self::conn()->beginTransaction(); }
    public static function commit(): void           { self::conn()->commit(); }
    public static function rollback(): void         { self::conn()->rollBack(); }
}

// ============================================================
//  Base Model — thin active-record helpers
// ============================================================
abstract class Model {
    protected static string $table  = '';
    protected static string $pk     = 'id';

    public static function all(string $order = 'id DESC'): array {
        return DB::query("SELECT * FROM " . static::$table . " ORDER BY $order");
    }

    public static function find(int|string $id): ?array {
        return DB::first(
            "SELECT * FROM " . static::$table . " WHERE " . static::$pk . " = ?",
            [$id]
        );
    }

    public static function where(string $col, mixed $val, string $op = '='): array {
        return DB::query(
            "SELECT * FROM " . static::$table . " WHERE $col $op ?",
            [$val]
        );
    }

    public static function create(array $data): string {
        $cols = implode(', ', array_keys($data));
        $ph   = implode(', ', array_fill(0, count($data), '?'));
        return DB::insert(
            "INSERT INTO " . static::$table . " ($cols) VALUES ($ph)",
            array_values($data)
        );
    }

    public static function update(int|string $id, array $data): int {
        $set = implode(', ', array_map(fn($k) => "$k = ?", array_keys($data)));
        return DB::exec(
            "UPDATE " . static::$table . " SET $set WHERE " . static::$pk . " = ?",
            [...array_values($data), $id]
        );
    }

    public static function delete(int|string $id): int {
        return DB::exec(
            "DELETE FROM " . static::$table . " WHERE " . static::$pk . " = ?",
            [$id]
        );
    }

    public static function count(string $where = '1', array $params = []): int {
        $row = DB::first(
            "SELECT COUNT(*) AS n FROM " . static::$table . " WHERE $where",
            $params
        );
        return (int)($row['n'] ?? 0);
    }
}