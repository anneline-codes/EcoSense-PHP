<?php
class UserModel extends Model {
    protected static string $table = 'users';

    public static function findByCredentials(string $login): ?array {
        return DB::first(
            "SELECT * FROM users WHERE (username = ? OR email = ?) AND is_active = 1",
            [$login, $login]
        );
    }

    public static function register(array $d): string {
        return static::create([
            'full_name'  => clean($d['full_name']),
            'email'      => strtolower(clean($d['email'])),
            'username'   => strtolower(clean($d['username'])),
            'password'   => password_hash($d['password'], PASSWORD_BCRYPT, ['cost' => BCRYPT_COST]),
            'role'       => $d['role'] ?? 'operator',
            'is_active'  => 1,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public static function usernameExists(string $u): bool {
        return (bool) DB::first("SELECT id FROM users WHERE username = ?", [$u]);
    }

    public static function emailExists(string $e): bool {
        return (bool) DB::first("SELECT id FROM users WHERE email = ?", [strtolower($e)]);
    }

    public static function touchLogin(int $id): void {
        static::update($id, ['last_login' => date('Y-m-d H:i:s')]);
    }

    public static function getAllStaff(): array {
        return DB::query(
            "SELECT id, full_name, username, email, role, is_active, created_at, last_login
             FROM users ORDER BY full_name"
        );
    }
}