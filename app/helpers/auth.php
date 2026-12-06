<?php
declare(strict_types=1);

/**
 * Authentication, Session Security, Role & Permission Helpers
 */

function init_secure_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $sessionName = (string) app_config('session.name', 'OSAMS_SESSION');
    $lifetime = (int) app_config('session.lifetime', 7200);
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.cookie_httponly', '1');

    session_name($sessionName);
    session_set_cookie_params([
        'lifetime' => $lifetime,
        'path'     => '/',
        'domain'   => '',
        'secure'   => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();

    // Session idle timeout enforcement
    $now = time();
    if (isset($_SESSION['_last_activity']) && ($now - (int) $_SESSION['_last_activity']) > $lifetime) {
        session_unset();
        session_destroy();
        session_start();
    }
    $_SESSION['_last_activity'] = $now;
}

function login_user_session(array $user): void
{
    session_regenerate_id(true);
    $_SESSION['auth_user_id'] = (int) $user['user_id'];
    $_SESSION['_last_activity'] = time();
}

function logout_user_session(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            (bool) $params['secure'],
            (bool) $params['httponly']
        );
    }
    session_destroy();
}

/**
 * Loads fresh authenticated user record from DB (cached per request) and verifies active status.
 */
function current_user(bool $refresh = false): ?array
{
    static $cachedUser = false;

    if ($refresh) {
        $cachedUser = false;
    }
    if ($cachedUser !== false) {
        return $cachedUser;
    }

    $userId = $_SESSION['auth_user_id'] ?? null;
    if ($userId === null) {
        $cachedUser = null;
        return null;
    }

    $userModel = new \App\Models\User();
    $user = $userModel->findByIdSafe((int) $userId);

    if ($user === null || $user['status'] !== 'active') {
        // Account was suspended, rejected, or deleted mid-session
        unset($_SESSION['auth_user_id']);
        $cachedUser = null;
        return null;
    }

    $cachedUser = $user;
    return $cachedUser;
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

function is_admin(): bool
{
    $u = current_user();
    return $u !== null && $u['role'] === 'admin';
}

function is_staff(): bool
{
    $u = current_user();
    return $u !== null && $u['role'] === 'staff';
}

function is_alumni(): bool
{
    $u = current_user();
    return $u !== null && $u['role'] === 'alumni';
}

function has_permission(string $permissionKey): bool
{
    $user = current_user();
    if ($user === null) {
        return false;
    }
    if ($user['role'] === 'admin') {
        return true;
    }
    if ($user['role'] !== 'staff') {
        return false;
    }

    static $permCache = [];
    $uid = (int) $user['user_id'];
    if (!isset($permCache[$uid])) {
        $permModel = new \App\Models\UserPermission();
        $permCache[$uid] = $permModel->getUserPermissionKeys($uid);
    }

    return in_array($permissionKey, $permCache[$uid], true);
}

function home_dashboard_for_user(?array $user = null): string
{
    $u = $user ?? current_user();
    if ($u === null) {
        return '/login';
    }
    return $u['role'] === 'admin' ? '/admin/dashboard' : '/portal/dashboard';
}
