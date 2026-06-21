<?php

namespace App;

/**
 * Session-backed authentication plus the password policy enforcement.
 */
class Auth
{
    public static function start(string $sessionName): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_name($sessionName);
            session_start();
        }
    }

    public static function attempt(string $login, string $password): bool
    {
        $stmt = Database::pdo()->prepare(
            'SELECT u.*, r.slug AS role_slug, r.name AS role_name
             FROM users u JOIN roles r ON r.id = u.role_id
             WHERE (u.username = ? OR u.email = ?) AND u.status = "active"'
        );
        $stmt->execute([$login, $login]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            return false;
        }

        Database::pdo()->prepare('UPDATE users SET last_login_at = datetime("now") WHERE id = ?')
            ->execute([$user['id']]);

        self::login($user);
        return true;
    }

    public static function login(array $user): void
    {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id'          => (int) $user['id'],
            'username'    => $user['username'],
            'email'      => $user['email'],
            'employee_id' => $user['employee_id'] !== null ? (int) $user['employee_id'] : null,
            'role_id'     => (int) $user['role_id'],
            'role_slug'   => $user['role_slug'],
            'role_name'   => $user['role_name'],
            'must_change_password' => (int) $user['must_change_password'],
        ];
        $_SESSION['permissions'] = Rbac::permissionsForRole((int) $user['role_id']);
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }

    public static function check(): bool
    {
        return isset($_SESSION['user']);
    }

    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function can(string $permission): bool
    {
        return in_array($permission, $_SESSION['permissions'] ?? [], true);
    }

    public static function refreshPermissions(): void
    {
        if (self::check()) {
            $_SESSION['permissions'] = Rbac::permissionsForRole((int) $_SESSION['user']['role_id']);
        }
    }

    /**
     * Validate a password against the configured policy.
     * Returns an array of human-readable error messages (empty = valid).
     */
    public static function validatePassword(string $password, array $policy): array
    {
        $errors = [];
        if (strlen($password) < $policy['min_length']) {
            $errors[] = "Password must be at least {$policy['min_length']} characters.";
        }
        if (!empty($policy['require_upper']) && !preg_match('/[A-Z]/', $password)) {
            $errors[] = 'Password must contain an uppercase letter.';
        }
        if (!empty($policy['require_lower']) && !preg_match('/[a-z]/', $password)) {
            $errors[] = 'Password must contain a lowercase letter.';
        }
        if (!empty($policy['require_digit']) && !preg_match('/[0-9]/', $password)) {
            $errors[] = 'Password must contain a number.';
        }
        if (!empty($policy['require_symbol']) && !preg_match('/[^A-Za-z0-9]/', $password)) {
            $errors[] = 'Password must contain a special character.';
        }
        return $errors;
    }

    public static function hash(string $password): string
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }
}
