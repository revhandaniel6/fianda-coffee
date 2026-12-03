<?php

declare(strict_types=1);

namespace Fianda;

final class Auth
{
    public static function startSession(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }

    public static function csrfToken(): string
    {
        self::startSession();
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(24));
        }
        return (string) $_SESSION['csrf_token'];
    }

    public static function verifyCsrf(?string $token): bool
    {
        self::startSession();
        if (empty($_SESSION['csrf_token']) || !is_string($token)) {
            return false;
        }
        return hash_equals((string) $_SESSION['csrf_token'], $token);
    }

    public static function currentStaff(): ?array
    {
        self::startSession();
        if (empty($_SESSION['staff_user']) || !is_array($_SESSION['staff_user'])) {
            return null;
        }
        return $_SESSION['staff_user'];
    }

    public static function login(string $username, string $password): ?array
    {
        self::startSession();
        $pdo = Database::connect();
        $stmt = $pdo->prepare('SELECT id, username, display_name, role, password_hash FROM staff_users WHERE username = ? LIMIT 1');
        $stmt->execute([trim($username)]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            return null;
        }

        session_regenerate_id(true);
        $staff = [
            'id' => (int) $user['id'],
            'username' => $user['username'],
            'display_name' => $user['display_name'],
            'role' => $user['role'],
        ];
        $_SESSION['staff_user'] = $staff;
        return $staff;
    }

    public static function logout(): void
    {
        self::startSession();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'] ?? '', (bool) $params['secure'], (bool) $params['httponly']);
        }
        session_destroy();
    }

    public static function requireStaffJson(): array
    {
        $staff = self::currentStaff();
        if ($staff === null) {
            Helpers::jsonResponse(['error' => 'Sesi kasir belum aktif. Silakan masuk terlebih dahulu.'], 401);
        }
        return $staff;
    }
}
