<?php

declare(strict_types=1);

namespace App;

use App\Models\Admin;

class Auth
{
    private const SESSION_KEY = 'admin_id';

    public static function attempt(string $username, string $password): bool
    {
        $admin = Admin::findByUsernameOrEmail($username);

        if (!$admin || !password_verify($password, $admin['password_hash'])) {
            return false;
        }

        session_regenerate_id(true);
        Session::set(self::SESSION_KEY, (int) $admin['id']);
        Session::set('admin_username', $admin['username']);

        return true;
    }

    public static function check(): bool
    {
        return Session::has(self::SESSION_KEY);
    }

    public static function id(): ?int
    {
        $id = Session::get(self::SESSION_KEY);
        return $id !== null ? (int) $id : null;
    }

    public static function user(): ?array
    {
        $id = self::id();
        return $id ? Admin::findById($id) : null;
    }

    public static function logout(): void
    {
        Session::remove(self::SESSION_KEY);
        Session::remove('admin_username');
        session_regenerate_id(true);
    }

    public static function requireAuth(): void
    {
        if (!self::check()) {
            flash('error', 'Please log in to continue.');
            redirect(baseUrl() . '/admin/login');
        }
    }
}
