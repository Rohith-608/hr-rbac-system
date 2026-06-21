<?php

use App\Auth;

/**
 * Small view/controller helpers shared across the app.
 */

function config(string $key, $default = null)
{
    static $config;
    if ($config === null) {
        $config = require __DIR__ . '/../config/config.php';
    }
    return $config[$key] ?? $default;
}

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function url(string $path = '', array $params = []): string
{
    $base = config('base_path');
    $query = $path !== '' ? ['route' => $path] : [];
    $query = array_merge($query, $params);
    $qs = $query ? '?' . http_build_query($query) : '';
    return ($base === '' ? '' : $base) . '/index.php' . $qs;
}

function asset(string $path): string
{
    $base = config('base_path');
    return ($base === '' ? '' : $base) . '/assets/' . ltrim($path, '/');
}

function redirect(string $route, array $params = []): void
{
    header('Location: ' . url($route, $params));
    exit;
}

function old(string $key, $default = '')
{
    return $_SESSION['_old'][$key] ?? $default;
}

function flash(string $type, ?string $message = null)
{
    if ($message === null) {
        $msg = $_SESSION['_flash'][$type] ?? null;
        unset($_SESSION['_flash'][$type]);
        return $msg;
    }
    $_SESSION['_flash'][$type] = $message;
    return null;
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $token = $_POST['_csrf'] ?? '';
    if (!hash_equals($_SESSION['_csrf'] ?? '', $token)) {
        http_response_code(419);
        exit('Invalid or expired form token. Please go back and try again.');
    }
}

function require_login(): void
{
    if (!Auth::check()) {
        redirect('login');
    }
}

function require_permission(string $permission): void
{
    require_login();
    if (!Auth::can($permission)) {
        http_response_code(403);
        render('errors/403', ['title' => 'Access denied']);
        exit;
    }
}

function render(string $view, array $data = []): void
{
    extract($data);
    $viewFile = __DIR__ . '/../views/' . $view . '.php';
    ob_start();
    require $viewFile;
    $content = ob_get_clean();
    require __DIR__ . '/../views/layout.php';
}

/**
 * Navigation built dynamically from the current user's permissions.
 */
function nav_items(): array
{
    $items = [
        ['route' => 'dashboard',   'label' => 'Dashboard',   'icon' => 'speedometer2', 'perm' => null],
        ['route' => 'employees',   'label' => 'Employees',    'icon' => 'people',       'perm' => 'employee.view'],
        ['route' => 'attendance',  'label' => 'Attendance',   'icon' => 'clock',        'perm' => 'attendance.manage'],
        ['route' => 'leave',       'label' => 'Leave',        'icon' => 'calendar-check','perm' => 'leave.apply'],
        ['route' => 'leave/manage','label' => 'Approve Leave','icon' => 'check2-square', 'perm' => 'leave.approve'],
        ['route' => 'timesheet',   'label' => 'Timesheet',    'icon' => 'journal-text',  'perm' => 'timesheet.entry'],
        ['route' => 'payroll',     'label' => 'Payroll',      'icon' => 'cash-stack',    'perm' => 'payroll.view'],
        ['route' => 'payroll/generate','label' => 'Run Payroll','icon' => 'calculator',  'perm' => 'payroll.generate'],
        ['route' => 'team',        'label' => 'My Team',      'icon' => 'diagram-3',     'perm' => 'team.view'],
        ['route' => 'permissions', 'label' => 'Roles & Permissions','icon' => 'shield-lock','perm' => 'permission.manage'],
    ];

    return array_values(array_filter($items, function ($item) {
        return $item['perm'] === null || Auth::can($item['perm']);
    }));
}
